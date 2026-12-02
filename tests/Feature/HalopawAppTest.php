<?php

namespace Tests\Feature;

use App\Models\ClinicService;
use App\Models\Consultation;
use App\Models\Pet;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalopawAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_load_successfully(): void
    {
        $this->get(route('home'))->assertStatus(200)->assertSee('HALOPAW');
        $this->get(route('services'))->assertStatus(200);
        $this->get(route('doctors'))->assertStatus(200);
        $this->get(route('about'))->assertStatus(200);
        $this->get(route('shop.index'))->assertStatus(200);
    }

    public function test_role_dashboards_work_and_quick_login_is_disabled(): void
    {
        $this->get('/quick-login/customer')->assertStatus(404);

        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $owner = User::where('role', 'super_admin')->firstOrFail();

        $this->actingAs($customer)->get(route('customer.dashboard'))->assertStatus(200);
        $this->actingAs($doctor)->get(route('doctor.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($owner)->get(route('superadmin.dashboard'))->assertStatus(200);
    }

    public function test_role_middleware_blocks_unauthorized_dashboard(): void
    {
        $customer = User::where('role', 'customer')->first();
        $this->actingAs($customer)
            ->get(route('superadmin.dashboard'))
            ->assertRedirect(route('customer.dashboard'));
    }

    public function test_customer_can_crud_pets_and_book_clinic_grooming_hotel_homecare(): void
    {
        $customer = User::where('role', 'customer')->first();
        $doctor = User::where('role', 'doctor')->first();

        // Create Pet with uploaded photo
        $photo = \Illuminate\Http\UploadedFile::fake()->image('kimi.jpg', 300, 300);
        $this->actingAs($customer)->post(route('customer.pets.store'), [
            'name' => 'Kimi',
            'species' => 'Kucing',
            'breed' => 'British Shorthair',
            'gender' => 'Betina',
            'age_years' => 1,
            'age_months' => 3,
            'weight_kg' => 3.5,
            'photo' => $photo,
        ])->assertRedirect(route('customer.pets'));

        $pet = Pet::where('name', 'Kimi')->firstOrFail();
        $this->assertNotNull($pet->photo);
        $this->assertFileExists(public_path($pet->photo));

        // Book Clinic (Vaksinasi / Steril / Scaling / Pemeriksaan)
        $clinicSvc = ClinicService::where('category', 'vaksinasi')->firstOrFail();
        $aptDate = now()->addDays(2);
        while (! ($doctor->doctorProfile?->isAvailableOnDate($aptDate) ?? true)) {
            $aptDate = $aptDate->copy()->addDay();
        }
        $this->actingAs($customer)->post(route('customer.appointments.store'), [
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'service_id' => $clinicSvc->id,
            'appointment_date' => $aptDate->toDateString(),
            'appointment_time' => '11:00',
            'complaint' => 'Vaksinasi tahunan',
        ])->assertRedirect(route('customer.appointments'));

        // Book Grooming
        $groomingSvc = ClinicService::where('category', 'grooming')->firstOrFail();
        $this->actingAs($customer)->post(route('customer.grooming.store'), [
            'pet_id' => $pet->id,
            'service_id' => $groomingSvc->id,
            'booking_date' => now()->addDays(3)->toDateString(),
            'booking_time' => '13:00',
        ])->assertRedirect(route('customer.grooming'));

        // Book Pet Hotel
        $this->actingAs($customer)->post(route('customer.hotel.store'), [
            'pet_id' => $pet->id,
            'room_type' => 'Deluxe Room',
            'check_in_date' => now()->addDays(4)->toDateString(),
            'check_out_date' => now()->addDays(6)->toDateString(),
        ])->assertRedirect(route('customer.hotel'));

        $this->assertDatabaseHas('pet_hotels', ['pet_id' => $pet->id, 'nights' => 2, 'total_fee' => 250000]);

        // Book Homecare with Set Location coordinates
        $homecareSvc = ClinicService::where('category', 'homecare')->firstOrFail();
        $this->actingAs($customer)->post(route('customer.homecares.store'), [
            'pet_id' => $pet->id,
            'service_id' => $homecareSvc->id,
            'visit_date' => now()->addDays(5)->toDateString(),
            'visit_time' => '15:30',
            'address' => 'Jl. Kemang Selatan No. 10',
            'latitude' => -6.271234,
            'longitude' => 106.815678,
            'phone' => '08123456789',
        ])->assertRedirect(route('customer.homecares'));
        $this->assertDatabaseHas('homecares', ['pet_id' => $pet->id, 'latitude' => -6.271234, 'longitude' => 106.815678]);
    }

    public function test_shop_cart_checkout_and_notifications_work(): void
    {
        $customer = User::where('role', 'customer')->first();
        $product = Product::where('is_active', true)->where('stock', '>', 2)->firstOrFail();

        $this->actingAs($customer)->post(route('shop.cart.add', $product->id), ['quantity' => 1]);
        $this->actingAs($customer)->get(route('shop.cart'))->assertStatus(200)->assertSee($product->name);

        $this->actingAs($customer)->post(route('shop.checkout.process'), [
            'shipping_name' => $customer->name,
            'shipping_phone' => '08155000777',
            'shipping_city' => 'Jakarta Selatan',
            'shipping_address' => 'Jl. Melawai V No. 18',
            'shipping_latitude' => -6.244555,
            'shipping_longitude' => 106.800111,
            'payment_method' => 'QRIS',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', ['user_id' => $customer->id, 'shipping_latitude' => -6.244555, 'shipping_longitude' => 106.800111]);

        $this->assertDatabaseHas('orders', ['user_id' => $customer->id, 'shipping_name' => $customer->name]);
        $this->actingAs($customer)->get(route('shop.index', ['urutkan' => 'termurah']))->assertStatus(200);
        $this->actingAs($customer)->get(route('notifications.index'))->assertStatus(200);
    }

    public function test_consultation_chat_and_doctor_medical_record(): void
    {
        $customer = User::where('role', 'customer')->first();
        $doctor = User::where('role', 'doctor')->first();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($customer)->post(route('customer.consultations.store'), [
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'topic' => 'Bulu rontok',
            'initial_message' => 'Halo dok, bulu rontok sejak kemarin.',
        ])->assertRedirect();

        $consult = Consultation::where('topic', 'Bulu rontok')->firstOrFail();

        $this->actingAs($customer)
            ->getJson(route('customer.consultations.messages', $consult->id))
            ->assertStatus(200)
            ->assertJsonPath('status', 'active');

        $this->actingAs($doctor)->post(route('doctor.consultations.finish', $consult->id), [
            'diagnosis_summary' => 'Alergi ringan pakan.',
            'prescription_notes' => 'Berikan vitamin omega-3.',
        ])->assertRedirect(route('doctor.consultations'));

        $this->assertDatabaseHas('medical_records', [
            'pet_id' => $pet->id,
            'record_type' => 'Konsultasi',
            'diagnosis' => 'Alergi ringan pakan.',
        ]);
    }

    public function test_new_features_invoice_vaccine_card_promo_reviews_hotel_update_and_csv(): void
    {
        $customer = User::where('role', 'customer')->first();
        $admin = User::where('role', 'admin')->first();
        $owner = User::where('role', 'super_admin')->first();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();
        $product = Product::firstOrFail();
        $order = \App\Models\Order::create([
            'order_number' => 'ORD-TEST-001',
            'user_id' => $customer->id,
            'subtotal' => $product->price,
            'shipping_fee' => 15000,
            'discount_amount' => 0,
            'total_amount' => $product->price + 15000,
            'shipping_name' => $customer->name,
            'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'shipping_city' => $customer->city,
            'payment_method' => 'Transfer Bank',
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);
        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'subtotal' => $product->price,
        ]);
        $hotel = \App\Models\PetHotel::create([
            'booking_code' => 'HTL-TEST-001',
            'user_id' => $customer->id,
            'pet_id' => $pet->id,
            'room_type' => 'Deluxe Room',
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(7)->toDateString(),
            'nights' => 2,
            'price_per_night' => 125000,
            'total_fee' => 250000,
            'status' => 'confirmed',
        ]);

        // 1. Vaccine Card & Order Invoice
        $this->actingAs($customer)->get(route('customer.pets.vaccine-card', $pet->id))->assertStatus(200)->assertSee('KARTU VAKSINASI');
        $this->actingAs($customer)->get(route('shop.orders.invoice', $order->id))->assertStatus(200)->assertSee('INVOICE PET SHOP');

        // 2. Promo Check JSON
        $this->actingAs($customer)->postJson(route('shop.promo.check'), [
            'code' => 'PAWSEHAT10',
            'subtotal' => 200000,
        ])->assertStatus(200)->assertJsonPath('valid', true)->assertJsonPath('discount_amount', 20000);

        // 3. Review Submission
        $this->actingAs($customer)->post(route('reviews.store'), [
            'reviewable_type' => 'product',
            'reviewable_id' => $product->id,
            'rating' => 5,
            'comment' => 'Kualitas sangat baik!',
        ])->assertSessionHas('success');

        // 4. Pet Hotel Daily Update
        $this->actingAs($admin)->post(route('admin.hotels.update', $hotel->id), [
            'mood' => 'Aktif & Ceria',
            'appetite' => 'Lahap',
            'notes' => 'Milo bermain bola di kamar.',
        ])->assertSessionHas('success');

        // 5. Owner Reports Filter & CSV Export
        $this->actingAs($owner)->get(route('superadmin.reports', ['periode' => 'bulan_ini']))->assertStatus(200);
        $this->actingAs($owner)->get(route('superadmin.reports.csv', ['periode' => 'bulan_ini']))->assertStatus(200);
    }

    public function test_slot_conflict_payment_receipt_audit_logs_low_stock_and_password_update(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $owner = User::where('role', 'super_admin')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();
        $service = ClinicService::where('category', 'vaksinasi')->firstOrFail();

        $date = now()->addDays(7)->toDateString();

        // 1. First booking succeeds, second booking at exact same doctor/date/time is blocked
        $date = now()->next(\Carbon\Carbon::WEDNESDAY)->toDateString();
        $this->actingAs($customer)->post(route('customer.appointments.store'), [
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'appointment_date' => $date,
            'appointment_time' => '10:00',
        ])->assertRedirect(route('customer.appointments'));

        $this->actingAs($customer)->getJson(route('customer.appointments.slots', [
            'doctor_id' => $doctor->id,
            'date' => $date,
        ]))->assertStatus(200)->assertJsonFragment(['10:00']);

        $this->actingAs($customer)->post(route('customer.appointments.store'), [
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'appointment_date' => $date,
            'appointment_time' => '10:00',
        ])->assertSessionHas('error');

        // 2. Service payment & receipt + admin verification
        $appointment = \App\Models\Appointment::where('user_id', $customer->id)->whereDate('appointment_date', $date)->latest('id')->firstOrFail();
        $this->actingAs($customer)->post(route('customer.booking.pay', ['appointment', $appointment->id]), [
            'payment_method' => 'QRIS',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'payment_status' => 'waiting_verification',
            'payment_method' => 'QRIS',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.booking.receipt', ['appointment', $appointment->id]))
            ->assertStatus(200)
            ->assertSee('BUKTI BOOKING LAYANAN')
            ->assertSee($appointment->booking_code);

        $this->actingAs($admin)->patch(route('admin.appointments.status', $appointment->id), [
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        // 3. Admin dashboard low stock & popular services
        Product::where('is_active', true)->firstOrFail()->update(['stock' => 5]);
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Peringatan Stok Menipis')
            ->assertSee('Layanan Klinik Terpopuler');

        // 4. Owner Audit Trail Logs
        $this->actingAs($owner)->get(route('superadmin.logs'))
            ->assertStatus(200)
            ->assertSee('Riwayat Audit Trail');

        // 5. Password Update
        $this->actingAs($customer)->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHas('success');

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpassword123', $customer->fresh()->password));
    }

    public function test_forgot_password_profile_reschedule_queue_reminders_cancel_order_wishlist_and_filters(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $owner = User::where('role', 'super_admin')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();

        // 1. Forgot & Reset Password
        $this->get(route('password.request'))->assertStatus(200);
        $this->post(route('password.email'), ['email' => $customer->email])
            ->assertSessionHas('reset_link');

        $resetUrl = session('reset_link');
        $parsed = parse_url($resetUrl);
        parse_str($parsed['query'] ?? '', $query);
        $token = basename($parsed['path']);

        $this->get($resetUrl)->assertStatus(200);
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $customer->email,
            'password' => 'resetpass123',
            'password_confirmation' => 'resetpass123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('resetpass123', $customer->fresh()->password));

        // 2. Admin / Owner Shared Profile
        $this->actingAs($admin)->get(route('profile.edit'))->assertStatus(200);
        $this->actingAs($admin)->put(route('profile.update'), [
            'name' => 'Miku Martineau Updated',
            'phone' => '08122000999',
        ])->assertSessionHas('success');
        $this->assertSame('Miku Martineau Updated', $admin->fresh()->name);

        // 3. Reschedule Appointment & Daily Queue
        $apt = \App\Models\Appointment::create([
            'booking_code' => 'APT-TEST-001',
            'user_id' => $customer->id,
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'service_type' => 'Vaksinasi',
            'appointment_date' => now()->addDays(2)->toDateString(),
            'appointment_time' => '10:00',
            'total_fee' => 185000,
            'status' => 'confirmed',
        ]);
        $today = now()->toDateString();
        $this->actingAs($customer)->post(route('customer.booking.reschedule', ['appointment', $apt->id]), [
            'new_date' => $today,
            'new_time' => '14:30',
        ])->assertSessionHas('success');
        $this->assertSame('14:30', $apt->fresh()->appointment_time);

        $this->actingAs($admin)->get(route('admin.queue'))->assertStatus(200)->assertSee($apt->booking_code);
        $this->actingAs($doctor)->get(route('doctor.queue'))->assertStatus(200);

        // 4. Upcoming Medical Reminders on Customer & Admin Dashboard
        \App\Models\MedicalRecord::create([
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'record_type' => 'Vaksinasi',
            'title' => 'Vaksin Booster Test',
            'diagnosis' => 'Sehat',
            'treatment' => 'Booster',
            'visit_date' => now()->toDateString(),
            'next_visit_date' => now()->addDays(5)->toDateString(),
        ]);
        $this->actingAs($customer)->get(route('customer.dashboard'))->assertStatus(200)->assertSee('Vaksin Booster Test');
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200)->assertSee('Vaksin Booster Test');

        // 5. Pet Shop Cancel Order (Restores Stock) & Wishlist Toggle
        $product = Product::where('is_active', true)->where('stock', '>=', 5)->firstOrFail();
        $initialStock = $product->stock;

        $this->actingAs($customer)->post(route('shop.cart.add', $product->id), ['quantity' => 2]);
        $this->actingAs($customer)->post(route('shop.checkout.process'), [
            'shipping_name' => $customer->name,
            'shipping_phone' => '08155000777',
            'shipping_city' => 'Depok',
            'shipping_address' => 'Jl. Margonda No. 1',
            'payment_method' => 'Transfer Bank BCA',
        ]);

        $order = \App\Models\Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertSame($initialStock - 2, $product->fresh()->stock);

        $this->actingAs($customer)->post(route('shop.orders.cancel', $order->id))->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($initialStock, $product->fresh()->stock);

        $this->actingAs($customer)->post(route('shop.wishlist.toggle', $product->id))->assertSessionHas('success');
        $this->actingAs($customer)->get(route('shop.wishlist'))->assertStatus(200)->assertSee($product->name);
        $this->actingAs($customer)->post(route('shop.wishlist.toggle', $product->id))->assertSessionHas('success');

        // 6. Admin Booking Filter & Owner Log Search
        $this->actingAs($admin)->get(route('admin.appointments', ['q' => $apt->booking_code]))->assertStatus(200)->assertSee($apt->booking_code);
        $this->actingAs($owner)->get(route('superadmin.logs', ['q' => 'Ubah Jadwal']))->assertStatus(200);
    }

    public function test_payment_gateway_dp_webhook_auto_expire_and_admin_payment_center(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();
        $hotel = \App\Models\PetHotel::create([
            'booking_code' => 'HTL-PAY-001',
            'user_id' => $customer->id,
            'pet_id' => $pet->id,
            'room_type' => 'Deluxe Room',
            'check_in_date' => now()->addDays(6)->toDateString(),
            'check_out_date' => now()->addDays(8)->toDateString(),
            'nights' => 2,
            'price_per_night' => 125000,
            'total_fee' => 250000,
            'status' => 'pending',
        ]);

        // 1. Payment Instruction page & Instant full payment simulation
        $this->actingAs($customer)->get(route('payment.show', ['hotel', $hotel->id]))
            ->assertStatus(200)
            ->assertSee($hotel->booking_code)
            ->assertSee('70001085693957894')
            ->assertSee('60737085693957894');

        $this->actingAs($customer)->post(route('payment.simulate', ['hotel', $hotel->id]), [
            'payment_channel' => 'QRIS',
        ])->assertSessionHas('success');

        $hotel->refresh();
        $this->assertSame('paid', $hotel->payment_status);
        $this->assertFalse($hotel->is_dp);
        $this->assertSame((int) $hotel->total_fee, (int) $hotel->paid_amount);

        // 2. Admin Payment Center: Approve & Refund
        $this->actingAs($admin)->get(route('admin.payments'))->assertStatus(200)->assertSee($hotel->booking_code);
        $this->actingAs($admin)->post(route('admin.payments.refund', ['hotel', $hotel->id]))->assertSessionHas('success');
        $hotel->refresh();
        $this->assertSame('refunded', $hotel->payment_status);
        $this->assertSame('refunded', $hotel->refund_status);

        // 3. Midtrans Webhook Signature Verification
        config(['services.midtrans.server_key' => 'test-midtrans-key']);
        $grooming = \App\Models\GroomingBooking::create([
            'booking_code' => 'GRM-PAY-001',
            'user_id' => $customer->id,
            'pet_id' => $pet->id,
            'package_name' => 'Full Grooming & Styling',
            'booking_date' => now()->addDays(4)->toDateString(),
            'booking_time' => '13:00',
            'total_fee' => 145000,
            'status' => 'pending',
        ]);
        $gross = (string) $grooming->total_fee . '.00';
        $sig = hash('sha512', $grooming->booking_code . '200' . $gross . 'test-midtrans-key');

        $this->postJson(route('payment.webhook.midtrans'), [
            'order_id' => $grooming->booking_code,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ])->assertStatus(200)->assertJsonPath('ok', true);

        $this->assertSame('paid', $grooming->fresh()->payment_status);

        // 4. Auto-Expire Overdue Order & Restore Stock
        $product = Product::where('is_active', true)->where('stock', '>=', 4)->firstOrFail();
        $stockBefore = $product->stock;

        $this->actingAs($customer)->post(route('shop.cart.add', $product->id), ['quantity' => 2]);
        $this->actingAs($customer)->post(route('shop.checkout.process'), [
            'shipping_name' => $customer->name,
            'shipping_phone' => '08155000777',
            'shipping_city' => 'Depok',
            'shipping_address' => 'Jl. Margonda No. 1',
            'payment_method' => 'BCA VA',
        ]);

        $order = \App\Models\Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertSame($stockBefore - 2, $product->fresh()->stock);

        $order->update(['payment_due_at' => now()->subMinutes(5)]);
        $this->artisan('halopaw:expire-payments')->assertExitCode(0);

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($stockBefore, $product->fresh()->stock);
    }

    public function test_consultation_payment_capacity_guards_doctor_review_owner_chart_and_payment_csv(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $owner = User::where('role', 'super_admin')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();

        // 1. Consultation Payment Flow (pay before chat)
        $resp = $this->actingAs($customer)->post(route('customer.consultations.store'), [
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'topic' => 'Cek Pembayaran Konsultasi',
            'initial_message' => 'Halo dok, ingin konsultasi.',
        ]);
        $consult = \App\Models\Consultation::where('topic', 'Cek Pembayaran Konsultasi')->firstOrFail();
        $resp->assertRedirect(route('payment.show', ['consultation', $consult->id]));

        // Unpaid consultation cannot open chat room yet
        $this->actingAs($customer)->get(route('customer.consultations.chat', $consult->id))
            ->assertRedirect(route('payment.show', ['consultation', $consult->id]));

        // After payment, redirects to chat room and opens cleanly
        $this->actingAs($customer)->post(route('payment.simulate', ['consultation', $consult->id]), [
            'payment_channel' => 'BCA VA',
        ])->assertRedirect(route('customer.consultations.chat', $consult->id));
        $this->assertSame('paid', $consult->fresh()->payment_status);
        $this->actingAs($customer)->get(route('customer.consultations.chat', $consult->id))->assertStatus(200);

        // Customer ends chat after getting solution
        $this->actingAs($customer)->post(route('customer.consultations.finish', $consult->id))->assertSessionHas('success');
        $this->assertSame('completed', $consult->fresh()->status);

        // 2. Doctor Review Submission
        $this->actingAs($customer)->post(route('reviews.store'), [
            'reviewable_type' => 'doctor',
            'reviewable_id' => $doctor->id,
            'rating' => 5,
            'comment' => 'Dokter sangat ramah dan teliti!',
        ])->assertSessionHas('success');

        // 3. Pet Hotel Deluxe Room Capacity Guard (max 3 overlapping)
        $inDate = now()->addDays(20)->toDateString();
        $outDate = now()->addDays(22)->toDateString();
        for ($i = 0; $i < 3; $i++) {
            $this->actingAs($customer)->post(route('customer.hotel.store'), [
                'pet_id' => $pet->id,
                'room_type' => 'Deluxe Room',
                'check_in_date' => $inDate,
                'check_out_date' => $outDate,
            ])->assertRedirect(route('customer.hotel'));
        }
        $this->actingAs($customer)->post(route('customer.hotel.store'), [
            'pet_id' => $pet->id,
            'room_type' => 'Deluxe Room',
            'check_in_date' => $inDate,
            'check_out_date' => $outDate,
        ])->assertSessionHas('error');

        $this->actingAs($customer)->getJson(route('customer.hotel.availability', [
            'check_in' => $inDate,
            'check_out' => $outDate,
        ]))->assertStatus(200)
           ->assertJsonPath('rooms.Standard Room.capacity', 5)
           ->assertJsonPath('rooms.Deluxe Room.capacity', 3)
           ->assertJsonPath('rooms.Deluxe Room.is_full', true);

        // 4. Grooming Slot Capacity Guard (max 2 per date/time across different customers)
        $gDate = now()->addDays(25)->toDateString();
        $gService = ClinicService::where('category', 'grooming')->firstOrFail();
        $groomingCustomers = User::where('role', 'customer')->has('pets')->take(3)->get();
        while ($groomingCustomers->count() < 3) {
            $idx = $groomingCustomers->count() + 1;
            $extraUser = User::forceCreate([
                'name' => 'Test Customer ' . $idx,
                'email' => "groomcust{$idx}@example.com",
                'password' => bcrypt('password'),
                'role' => 'customer',
                'is_active' => true,
                'phone' => '08123456789' . $idx,
            ]);
            Pet::create([
                'user_id' => $extraUser->id,
                'name' => 'Pet ' . $idx,
                'species' => 'Kucing',
            ]);
            $groomingCustomers->push($extraUser);
        }
        for ($i = 0; $i < 2; $i++) {
            $c = $groomingCustomers[$i];
            $cPet = Pet::where('user_id', $c->id)->firstOrFail();
            $this->actingAs($c)->post(route('customer.grooming.store'), [
                'pet_id' => $cPet->id,
                'service_id' => $gService->id,
                'booking_date' => $gDate,
                'booking_time' => '10:00',
            ])->assertRedirect(route('customer.grooming'));
        }
        $c3 = $groomingCustomers[2];
        $c3Pet = Pet::where('user_id', $c3->id)->firstOrFail();
        $this->actingAs($c3)->post(route('customer.grooming.store'), [
            'pet_id' => $c3Pet->id,
            'service_id' => $gService->id,
            'booking_date' => $gDate,
            'booking_time' => '10:00',
        ])->assertSessionHas('error');

        // 5. Owner Chart & Payment Center CSV Export
        $this->actingAs($owner)->get(route('superadmin.dashboard'))
            ->assertStatus(200)
            ->assertSee('ownerRevenueChart');

        $this->actingAs($admin)->get(route('admin.payments.csv'))->assertStatus(200);

        // 6. Schedule-based Doctor Availability Filtering (Sunday excludes drh. Aero 'Senin - Sabtu')
        $sunday = now()->next(\Carbon\Carbon::SUNDAY)->toDateString();
        $this->actingAs($customer)->getJson(route('customer.doctors.available', ['date' => $sunday]))
            ->assertStatus(200)
            ->assertJsonPath('day_name', 'Minggu')
            ->assertJsonMissing(['name' => 'drh. Aero']);

        // Available on Wednesday for drh. Aero
        $wednesday = now()->next(\Carbon\Carbon::WEDNESDAY)->toDateString();
        $this->actingAs($customer)->getJson(route('customer.doctors.available', ['date' => $wednesday, 'category' => 'pemeriksaan']))
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'drh. Aero']);

        // 7. Admin Orders Search, Auto-Generated Tracking Number (J&T / JNE) & Customer View
        $shopOrder = \App\Models\Order::first() ?? \App\Models\Order::create([
            'order_number' => 'ORD-ADMIN-001',
            'user_id' => $customer->id,
            'subtotal' => 150000,
            'shipping_fee' => 15000,
            'discount_amount' => 0,
            'total_amount' => 165000,
            'shipping_name' => $customer->name,
            'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'shipping_city' => $customer->city,
            'payment_method' => 'Transfer Bank',
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);
        $this->actingAs($admin)->patch(route('admin.orders.status', $shopOrder->id), [
            'payment_status' => 'paid',
            'status' => 'shipped',
            'courier' => 'J&T',
        ])->assertSessionHas('success');

        $expectedResi = 'JNT-' . now()->format('Ymd') . '-' . str_pad((string) $shopOrder->id, 4, '0', STR_PAD_LEFT);
        $this->assertSame($expectedResi, $shopOrder->fresh()->tracking_number);

        $this->actingAs($admin)->get(route('admin.orders', ['q' => $expectedResi]))
            ->assertStatus(200)
            ->assertSee($shopOrder->order_number);

        $this->actingAs($shopOrder->user)->get(route('shop.orders.show', $shopOrder->id))
            ->assertStatus(200)
            ->assertSee($expectedResi);

        // 8. Doctor Notification Filtering (only chat, homecare, and clinic appointments)
        \App\Models\AppNotification::send($doctor->id, 'Pesanan Toko Baru', 'Tidak boleh masuk ke dokter', 'order', '/admin/pesanan');
        \App\Models\AppNotification::send($doctor->id, 'Janji Temu Klinik Baru', 'Pemeriksaan baru terjadwal', 'booking', '/dokter/janji-temu');

        $this->actingAs($doctor)->get(route('notifications.index'))
            ->assertStatus(200)
            ->assertDontSee('Pesanan Toko Baru')
            ->assertSee('Janji Temu Klinik Baru');

        // 9. Owner cannot access Admin-only Pesanan Pet Shop or Pusat Pembayaran
        $this->actingAs($owner)->get(route('admin.orders'))->assertRedirect(route('superadmin.dashboard'));
        $this->actingAs($owner)->get(route('admin.payments'))->assertRedirect(route('superadmin.dashboard'));
    }

    public function test_distance_pricing_prescription_product_doctor_search_owner_analytics_and_history(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $owner = User::where('role', 'super_admin')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();
        $product = Product::where('is_active', true)->firstOrFail();

        // 1. Distance-based shipping pricing endpoint
        $this->actingAs($customer)->getJson(route('pricing.distance', [
            'mode' => 'shop',
            'lat' => -6.391840,
            'lng' => 106.828210,
        ]))->assertStatus(200)->assertJsonPath('fee', 10000);

        // 2. Doctor stores Medical Record with linked Pet Shop product + search patients
        $this->actingAs($doctor)->post(route('doctor.patients.record.store', $pet->id), [
            'record_type' => 'Pemeriksaan',
            'title' => 'Pemeriksaan Kulit & Vitamin',
            'diagnosis' => 'Bulu agak kering',
            'treatment' => 'Suplemen Omega 3',
            'prescription' => 'Berikan 1x sehari',
            'prescription_product_id' => $product->id,
            'visit_date' => now()->toDateString(),
        ])->assertRedirect(route('doctor.patients'));

        $this->actingAs($doctor)->get(route('doctor.patients', ['q' => $pet->name]))
            ->assertStatus(200)
            ->assertSee($pet->name);

        $this->actingAs($customer)->get(route('customer.medical.history'))
            ->assertStatus(200)
            ->assertSee('Beli Obat Resep: ' . $product->name);

        // 3. Owner Reports Analytics (Doctor Performance & Top Products)
        $this->actingAs($owner)->get(route('superadmin.reports'))
            ->assertStatus(200)
            ->assertSee('Performa Dokter Hewan')
            ->assertSee('Top 5 Produk Pet Shop Terlaris');

        // 4. Interactive Customer History
        \App\Models\Appointment::create([
            'booking_code' => 'APT-HIST-001',
            'user_id' => $customer->id,
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'service_type' => 'Pemeriksaan Kesehatan Umum',
            'appointment_date' => now()->addDays(3)->toDateString(),
            'appointment_time' => '11:00',
            'total_fee' => 100000,
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);
        \App\Models\Order::create([
            'order_number' => 'ORD-HIST-001',
            'user_id' => $customer->id,
            'subtotal' => $product->price,
            'shipping_fee' => 15000,
            'discount_amount' => 0,
            'total_amount' => $product->price + 15000,
            'shipping_name' => $customer->name,
            'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'shipping_city' => $customer->city,
            'payment_method' => 'Transfer Bank',
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);
        $this->actingAs($customer)->get(route('customer.history'))
            ->assertStatus(200)
            ->assertSee('Bukti')
            ->assertSee('Detail');
    }

    public function test_hardening_guards_expiry_promo_radius_soft_delete_and_role_isolation(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();
        $product = Product::where('is_active', true)->where('stock', '>=', 5)->firstOrFail();

        // 1. Non-customer (doctor) is blocked from customer shopping/checkout routes
        $this->actingAs($doctor)->get(route('shop.checkout'))->assertRedirect(route('doctor.dashboard'));

        // 2. Invalid promo code returns validation error instead of silently succeeding
        $this->actingAs($customer)->post(route('shop.cart.add', $product->id), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('shop.checkout.process'), [
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_city' => 'Depok',
            'shipping_address' => 'Jl. Margonda No. 1',
            'payment_method' => 'QRIS',
            'promo_code' => 'KODETIDAKADA',
        ])->assertSessionHasErrors('promo_code');

        // 3. Overdue unpaid order expiration cancels order & restores stock
        $stockBefore = $product->fresh()->stock;
        $this->actingAs($customer)->post(route('shop.checkout.process'), [
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_city' => 'Depok',
            'shipping_address' => 'Jl. Margonda No. 1',
            'payment_method' => 'QRIS',
        ])->assertRedirect();

        $order = \App\Models\Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertSame($stockBefore - 1, $product->fresh()->stock);

        $order->update(['payment_due_at' => now()->subMinute()]);
        $expiredCount = \App\Models\Order::expireOverdueOrders();
        $this->assertGreaterThanOrEqual(1, $expiredCount);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($stockBefore, $product->fresh()->stock);

        // 4. Payment initiate blocked on cancelled order
        $this->actingAs($customer)->post(route('payment.initiate', ['order', $order->id]), [
            'payment_channel' => 'QRIS',
        ])->assertSessionHas('error');

        // 5. Homecare rejects coordinates beyond max radius (25 km)
        $homecareService = ClinicService::where('category', 'homecare')->where('is_active', true)->firstOrFail();
        $this->actingAs($customer)->post(route('customer.homecares.store'), [
            'pet_id' => $pet->id,
            'service_id' => $homecareService->id,
            'visit_date' => now()->addDays(2)->toDateString(),
            'visit_time' => '10:00',
            'address' => 'Bandung',
            'latitude' => -6.917464,
            'longitude' => 107.619123,
            'phone' => '081234567890',
        ])->assertSessionHas('error');

        // 6. Pet with active booking cannot be deleted; idle pet is soft-deleted
        $idlePet = Pet::create([
            'user_id' => $customer->id,
            'name' => 'TempPet',
            'species' => 'Kucing',
            'gender' => 'Betina',
            'age_years' => 1,
            'age_months' => 0,
        ]);
        $this->actingAs($customer)->delete(route('customer.pets.destroy', $idlePet->id))
            ->assertRedirect(route('customer.pets'));
        $this->assertSoftDeleted('pets', ['id' => $idlePet->id]);
    }

    public function test_reminders_grooming_report_order_received_and_owner_low_stock(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $owner = User::where('role', 'super_admin')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();

        // 1. Automated medical/vaccine reminder dispatch (deduplicated)
        $record = \App\Models\MedicalRecord::create([
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'record_type' => 'Vaksinasi',
            'title' => 'Vaksin Rabies Tahunan',
            'diagnosis' => 'Sehat',
            'treatment' => 'Vaksin Rabies',
            'visit_date' => now()->subYear()->toDateString(),
            'next_visit_date' => now()->addDays(3)->toDateString(),
        ]);

        $this->assertGreaterThanOrEqual(1, \App\Models\MedicalRecord::sendUpcomingReminders());
        $this->assertNotNull($record->fresh()->reminder_sent_at);
        $this->assertSame(0, \App\Models\MedicalRecord::whereKey($record->id)->whereNull('reminder_sent_at')->count());

        $this->actingAs($customer)->get(route('customer.dashboard'))
            ->assertStatus(200)
            ->assertSee('Booking Sekarang');

        // 2. Grooming checklist & notes report
        $grooming = \App\Models\GroomingBooking::create([
            'booking_code' => 'GRM-TEST-901',
            'user_id' => $customer->id,
            'pet_id' => $pet->id,
            'package_name' => 'Full Grooming',
            'booking_date' => now()->toDateString(),
            'booking_time' => '10:00',
            'total_fee' => 120000,
            'status' => 'in_progress',
        ]);

        $this->actingAs($admin)->post(route('admin.groomings.report', $grooming->id), [
            'checklist' => ['Bebas Kutu', 'Kulit Sehat'],
            'groomer_notes' => 'Bulu bersih dan wangi.',
        ])->assertRedirect();

        $this->actingAs($customer)->get(route('customer.grooming'))
            ->assertStatus(200)
            ->assertSee('Bebas Kutu')
            ->assertSee('Bulu bersih dan wangi.');

        // 3. Order timeline & confirm received
        $shippedOrder = \App\Models\Order::create([
            'order_number' => 'ORD-TEST-RCV1',
            'user_id' => $customer->id,
            'subtotal' => 50000,
            'shipping_fee' => 10000,
            'discount_amount' => 0,
            'total_amount' => 60000,
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Margonda',
            'shipping_city' => 'Depok',
            'payment_method' => 'QRIS',
            'payment_status' => 'paid',
            'status' => 'shipped',
        ]);

        $this->actingAs($customer)->get(route('shop.orders.show', $shippedOrder->id))
            ->assertStatus(200)
            ->assertSee('Pesanan Diterima');

        $this->actingAs($customer)->post(route('shop.orders.receive', $shippedOrder->id))
            ->assertRedirect();
        $this->assertSame('completed', $shippedOrder->fresh()->status);

        // 4. Owner Dashboard Low Stock Alert (<= 5)
        $lowProduct = Product::where('is_active', true)->firstOrFail();
        $origStock = $lowProduct->stock;
        $lowProduct->update(['stock' => 3]);

        $this->actingAs($owner)->get(route('superadmin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Stok Menipis')
            ->assertSee($lowProduct->name);

        $lowProduct->update(['stock' => $origStock]);
    }

    public function test_medicine_products_seeder_and_prescription_guard(): void
    {
        $this->seed(\Database\Seeders\MedicineProductsSeeder::class);

        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();

        $otcMed = Product::where('sku', 'HPW-MED-001')->firstOrFail();
        $rxMed = Product::where('sku', 'HPW-MED-002')->firstOrFail();

        $this->assertFileExists(public_path($otcMed->image));
        $this->assertFileExists(public_path($rxMed->image));

        $this->actingAs($customer)->get(route('shop.show', $otcMed->slug))
            ->assertStatus(200)
            ->assertSee($otcMed->target_species)
            ->assertSee($otcMed->dosage_info);

        // OTC medicine can be added directly
        $this->actingAs($customer)->post(route('shop.cart.add', $otcMed->id), ['quantity' => 1])
            ->assertSessionHas('success');

        // Prescription-required medicine is blocked without MedicalRecord prescription
        $this->actingAs($customer)->get(route('shop.show', $rxMed->slug))
            ->assertStatus(200)
            ->assertSee('Konsultasi Dokter untuk Resep');

        $this->actingAs($customer)->post(route('shop.cart.add', $rxMed->id), ['quantity' => 1])
            ->assertSessionHas('error');

        // Additional shop products & species filter
        $this->seed(\Database\Seeders\AdditionalShopProductsSeeder::class);
        $this->actingAs($customer)->get(route('shop.index', ['hewan' => 'Kelinci']))
            ->assertStatus(200)
            ->assertSee('Oxbow Essentials Adult Rabbit Food 2.25kg');

        // After doctor prescribes it, customer can add it to cart
        \App\Models\MedicalRecord::create([
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'record_type' => 'Pemeriksaan',
            'title' => 'Pengobatan Kutu',
            'diagnosis' => 'Infestasi kutu ringan',
            'treatment' => 'Spot-On',
            'prescription_product_id' => $rxMed->id,
            'visit_date' => now()->toDateString(),
        ]);

        $this->actingAs($customer)->post(route('shop.cart.add', $rxMed->id), ['quantity' => 1])
            ->assertSessionHas('success');
    }

    public function test_articles_weight_chart_digital_prescription_and_owner_monthly_trend(): void
    {
        $this->seed(\Database\Seeders\ArticleSeeder::class);

        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $owner = User::where('role', 'super_admin')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();

        // 1. Pet Health Library (public & detail)
        $article = \App\Models\Article::published()->firstOrFail();
        $this->get(route('articles.index'))->assertStatus(200)->assertSee($article->title);
        $this->get(route('articles.show', $article->slug))->assertStatus(200)->assertSee($article->summary);

        // 2. Weight log via doctor medical record + Pet Detail chart + Digital Prescription
        $this->actingAs($doctor)->post(route('doctor.patients.record.store', $pet->id), [
            'record_type' => 'Pemeriksaan',
            'title' => 'Kontrol Berat & Nutrisi',
            'diagnosis' => 'Stabil',
            'treatment' => 'Timbang berat badan',
            'prescription' => 'Lanjutkan vitamin 1x sehari',
            'weight_kg' => 4.8,
            'visit_date' => now()->toDateString(),
        ])->assertRedirect(route('doctor.patients'));

        $this->assertDatabaseHas('pet_weight_logs', ['pet_id' => $pet->id, 'weight_kg' => 4.8]);

        $this->actingAs($customer)->get(route('customer.pets.show', $pet->id))
            ->assertStatus(200)
            ->assertSee('Grafik Berat Badan');

        $record = \App\Models\MedicalRecord::where('pet_id', $pet->id)->latest('id')->firstOrFail();
        $this->actingAs($customer)->get(route('customer.medical.prescription', $record->id))
            ->assertStatus(200)
            ->assertSee('RESEP DIGITAL')
            ->assertSee($record->prescription);

        // 3. Owner Reports Monthly Trend & Print PDF button
        $this->actingAs($owner)->get(route('superadmin.reports'))
            ->assertStatus(200)
            ->assertSee('Tren Pendapatan 6 Bulan Terakhir')
            ->assertSee('Cetak / PDF');
    }

    public function test_user_cannot_book_different_services_at_same_date_and_time(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->with('doctorProfile')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();
        $groomingSvc = ClinicService::where('category', 'grooming')->firstOrFail();
        $vaksinSvc = ClinicService::where('category', 'vaksinasi')->firstOrFail();
        $homecareSvc = ClinicService::where('category', 'homecare')->firstOrFail();

        $date = now()->addDays(10);
        while (! ($doctor->doctorProfile?->isAvailableOnDate($date) ?? true)) {
            $date = $date->copy()->addDay();
        }
        $dateStr = $date->toDateString();

        // 1. Book Grooming at 11:00
        $this->actingAs($customer)->post(route('customer.grooming.store'), [
            'pet_id' => $pet->id,
            'service_id' => $groomingSvc->id,
            'booking_date' => $dateStr,
            'booking_time' => '11:00',
        ])->assertRedirect(route('customer.grooming'));

        // 2. Same user cannot book Vaksinasi/Klinik at the same date & 11:00
        $this->actingAs($customer)->post(route('customer.appointments.store'), [
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'service_id' => $vaksinSvc->id,
            'appointment_date' => $dateStr,
            'appointment_time' => '11:00',
        ])->assertSessionHas('error');

        // 3. Same user cannot book Homecare at the same date & 11:00
        $this->actingAs($customer)->post(route('customer.homecares.store'), [
            'pet_id' => $pet->id,
            'service_id' => $homecareSvc->id,
            'visit_date' => $dateStr,
            'visit_time' => '11:00',
            'address' => 'Jl. Margonda No. 1',
            'phone' => '081234567890',
        ])->assertSessionHas('error');

        // 4. Same user CAN book Vaksinasi at a different hour (13:00)
        $this->actingAs($customer)->post(route('customer.appointments.store'), [
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'service_id' => $vaksinSvc->id,
            'appointment_date' => $dateStr,
            'appointment_time' => '13:00',
        ])->assertRedirect(route('customer.appointments'));

        // 5. Same user cannot reschedule Grooming to 13:00 (occupied by Vaksinasi)
        $grooming = \App\Models\GroomingBooking::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->actingAs($customer)->post(route('customer.booking.reschedule', ['grooming', $grooming->id]), [
            'new_date' => $dateStr,
            'new_time' => '13:00',
        ])->assertSessionHas('error');
    }

    public function test_indonesian_phone_validation_across_features(): void
    {
        $invalidPhones = [
            '1234567890',      // tidak diawali 08
            '08123',           // terlalu pendek (<10 digit)
            '081234567890123', // terlalu panjang (>14 digit)
            '0812abc67890',    // mengandung huruf
            '+6281234567890',  // bukan format 08
            '081111111111',    // angka berulang asal-asalan
            '080000000000',    // angka 0 semua setelah 08
        ];

        $customer = User::where('role', 'customer')->firstOrFail();
        $doctor = User::where('role', 'doctor')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $superadmin = User::where('role', 'super_admin')->firstOrFail();
        $pet = Pet::where('user_id', $customer->id)->firstOrFail();
        $homecareSvc = ClinicService::where('category', 'homecare')->firstOrFail();

        // 1. Register
        foreach ($invalidPhones as $index => $badPhone) {
            $this->post(route('register.post'), [
                'name' => 'Test User ' . $index,
                'email' => "badphone{$index}@example.com",
                'phone' => $badPhone,
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])->assertSessionHasErrors('phone');
        }

        // 2. Customer Profile
        $this->actingAs($customer)->put(route('customer.profile.update'), [
            'name' => $customer->name,
            'phone' => '082222222222',
            'address' => 'Jl. Mawar No. 1',
        ])->assertSessionHasErrors('phone');

        // 3. General Profile (Admin/Owner)
        $this->actingAs($admin)->put(route('profile.update'), [
            'name' => $admin->name,
            'phone' => '+6281234567890',
        ])->assertSessionHasErrors('phone');

        // 4. Doctor Profile
        $this->actingAs($doctor)->put(route('doctor.profile.update'), [
            'name' => $doctor->name,
            'phone' => '0812abc67890',
        ])->assertSessionHasErrors('phone');

        // 5. Homecare
        $this->actingAs($customer)->post(route('customer.homecares.store'), [
            'pet_id' => $pet->id,
            'service_id' => $homecareSvc->id,
            'visit_date' => now()->addDays(12)->toDateString(),
            'visit_time' => '10:00',
            'address' => 'Jl. Melati No. 5',
            'phone' => '08123',
        ])->assertSessionHasErrors('phone');

        // 6. Checkout
        \App\Models\CartItem::create([
            'user_id' => $customer->id,
            'product_id' => Product::firstOrFail()->id,
            'quantity' => 1,
        ]);
        $this->actingAs($customer)->post(route('shop.checkout.process'), [
            'shipping_name' => $customer->name,
            'shipping_phone' => '081111111111',
            'shipping_address' => 'Jl. Kenanga No. 8',
            'payment_method' => 'transfer',
        ])->assertSessionHasErrors('shipping_phone');

        // 7. SuperAdmin Kelola Pengguna
        $this->actingAs($superadmin)->post(route('superadmin.users.store'), [
            'name' => 'Staff Test',
            'email' => 'staffbadphone@example.com',
            'phone' => '1234567890',
            'role' => 'admin',
            'password' => 'password123',
        ])->assertSessionHasErrors('phone');

        // 8. SuperAdmin Clinic Settings
        $this->actingAs($superadmin)->put(route('superadmin.settings.update'), [
            'clinic_name' => 'HaloPaw Clinic',
            'clinic_phone' => '089999999999',
            'clinic_address' => 'Jl. Klinik No. 1',
            'clinic_hours' => '08:00 - 20:00',
            'clinic_lat' => '-6.2',
            'clinic_lng' => '106.8',
            'homecare_base_fee' => '50000',
            'homecare_per_km_fee' => '5000',
            'homecare_max_radius_km' => '15',
            'whatsapp_number' => '6281234567890',
        ])->assertSessionHasErrors('clinic_phone');

        // 9. Valid Indonesian phone numbers pass validation
        $this->post(route('register.post'), [
            'name' => 'Valid User',
            'email' => 'validphone@example.com',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionDoesntHaveErrors('phone');

        $this->actingAs($customer)->put(route('customer.profile.update'), [
            'name' => $customer->name,
            'phone' => '08111000222',
            'address' => 'Jl. Mawar No. 1',
        ])->assertSessionDoesntHaveErrors('phone');
    }
}
