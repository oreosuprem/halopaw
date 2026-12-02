<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\ClinicService;
use App\Models\GroomingBooking;
use App\Models\Homecare;
use App\Models\MedicalRecord;
use App\Models\Order;
use App\Models\PetHotel;
use App\Models\PetHotelUpdate;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    use HandlesUploads;

    public function dashboard()
    {
        $stats = [
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'pending_groomings' => GroomingBooking::where('status', 'pending')->count(),
            'pending_hotels' => PetHotel::whereIn('status', ['pending', 'checked_in'])->count(),
            'pending_homecares' => Homecare::where('status', 'pending')->count(),
            'pending_orders' => Order::whereIn('status', ['pending', 'processing'])->count(),
            'total_products' => Product::count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $recentAppointments = Appointment::with(['user', 'pet', 'doctor'])->latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<=', 20)->orderBy('stock')->take(5)->get();
        $popularServices = Appointment::selectRaw('service_type, count(*) as total')
            ->groupBy('service_type')
            ->orderByDesc('total')
            ->get();
        $upcomingReminders = MedicalRecord::whereNotNull('next_visit_date')
            ->whereBetween('next_visit_date', [now()->toDateString(), now()->addDays(14)->toDateString()])
            ->with(['pet.owner', 'doctor'])
            ->orderBy('next_visit_date')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentAppointments', 'lowStockProducts', 'popularServices', 'upcomingReminders'));
    }

    public function queue()
    {
        $appointments = Appointment::whereDate('appointment_date', now()->toDateString())
            ->where('status', '!=', 'cancelled')
            ->with(['user', 'pet', 'doctor'])
            ->orderBy('appointment_time')
            ->get();

        $isAdmin = true;
        return view('clinic.queue', compact('appointments', 'isAdmin'));
    }

    // --- APPOINTMENTS ---
    public function appointments(Request $request)
    {
        $query = Appointment::with(['user', 'pet', 'doctor', 'service'])->latest();
        $this->applyBookingFilters($query, $request);
        $appointments = $query->get();
        return view('admin.appointments.index', compact('appointments'));
    }

    public function appointmentUpdateStatus(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,in_progress,completed,cancelled'],
            'payment_status' => ['nullable', 'in:unpaid,waiting_verification,paid'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $appointment->update([
            'status' => $data['status'],
            'payment_status' => $data['payment_status'] ?? $appointment->payment_status,
            'admin_notes' => $data['admin_notes'] ?? $appointment->admin_notes,
        ]);

        ActivityLog::record('Update Janji Temu', 'Admin mengubah status ' . $appointment->booking_code . ' ke ' . strtoupper($data['status']));

        AppNotification::send(
            $appointment->user_id,
            'Status Janji Temu ' . $appointment->booking_code,
            'Status booking ' . $appointment->service_type . ' untuk ' . $appointment->pet->name . ' diubah menjadi ' . strtoupper($data['status']),
            'booking',
            '/pelanggan/janji-temu'
        );

        return back()->with('success', 'Status janji temu berhasil diperbarui.');
    }

    // --- GROOMING ---
    public function groomings(Request $request)
    {
        $query = GroomingBooking::with(['user', 'pet'])->latest();
        $this->applyBookingFilters($query, $request);
        $groomings = $query->get();
        return view('admin.groomings.index', compact('groomings'));
    }

    public function groomingUpdateStatus(Request $request, GroomingBooking $grooming)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,in_progress,completed,cancelled'],
            'payment_status' => ['nullable', 'in:unpaid,waiting_verification,paid'],
        ]);
        $grooming->update([
            'status' => $data['status'],
            'payment_status' => $data['payment_status'] ?? $grooming->payment_status,
        ]);

        ActivityLog::record('Update Grooming', 'Admin mengubah status ' . $grooming->booking_code . ' ke ' . strtoupper($data['status']));

        AppNotification::send(
            $grooming->user_id,
            'Status Grooming ' . $grooming->booking_code,
            'Status grooming ' . $grooming->pet->name . ' diperbarui menjadi ' . strtoupper($data['status']),
            'booking',
            '/pelanggan/grooming'
        );

        return back()->with('success', 'Status booking grooming berhasil diperbarui.');
    }

    public function groomingUpdateReport(Request $request, GroomingBooking $grooming)
    {
        $data = $request->validate([
            'checklist' => ['nullable', 'array'],
            'checklist.*' => ['string', 'max:80'],
            'groomer_notes' => ['nullable', 'string', 'max:1000'],
            'before_photo' => ['nullable', 'image', 'max:4096'],
            'after_photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $updates = [
            'grooming_checklist' => array_values($data['checklist'] ?? []),
            'groomer_notes' => $data['groomer_notes'] ?? $grooming->groomer_notes,
        ];

        if ($request->hasFile('before_photo')) {
            $this->removeUpload($grooming->before_photo);
            $updates['before_photo'] = $this->saveUpload($request->file('before_photo'), 'grooming-reports');
        }
        if ($request->hasFile('after_photo')) {
            $this->removeUpload($grooming->after_photo);
            $updates['after_photo'] = $this->saveUpload($request->file('after_photo'), 'grooming-reports');
        }

        $grooming->update($updates);

        ActivityLog::record('Laporan Grooming', 'Admin mengisi laporan kondisi & foto grooming ' . $grooming->booking_code);

        AppNotification::send(
            $grooming->user_id,
            'Laporan Grooming Siap: ' . $grooming->pet->name,
            'Hasil pemeriksaan kondisi bulu/kulit dan foto grooming ' . $grooming->pet->name . ' sudah tersedia.',
            'booking',
            '/pelanggan/grooming'
        );

        return back()->with('success', 'Laporan kondisi & foto grooming berhasil disimpan.');
    }

    // --- PET HOTEL ---
    public function petHotels(Request $request)
    {
        $query = PetHotel::with(['user', 'pet', 'updates'])->latest();
        $this->applyBookingFilters($query, $request);
        $hotels = $query->get();
        return view('admin.hotels.index', compact('hotels'));
    }

    public function petHotelUpdateStatus(Request $request, PetHotel $petHotel)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,checked_in,checked_out,cancelled'],
            'payment_status' => ['nullable', 'in:unpaid,waiting_verification,paid'],
        ]);
        $petHotel->update([
            'status' => $data['status'],
            'payment_status' => $data['payment_status'] ?? $petHotel->payment_status,
        ]);

        ActivityLog::record('Update Pet Hotel', 'Admin mengubah status ' . $petHotel->booking_code . ' ke ' . strtoupper($data['status']));

        AppNotification::send(
            $petHotel->user_id,
            'Status Pet Hotel ' . $petHotel->booking_code,
            'Status penitipan ' . $petHotel->pet->name . ' (' . $petHotel->room_type . ') menjadi ' . strtoupper($data['status']),
            'booking',
            '/pelanggan/pet-hotel'
        );

        return back()->with('success', 'Status reservasi Pet Hotel berhasil diperbarui.');
    }

    public function petHotelAddUpdate(Request $request, PetHotel $petHotel)
    {
        $data = $request->validate([
            'mood' => ['required', 'string', 'max:80'],
            'appetite' => ['required', 'string', 'max:80'],
            'notes' => ['required', 'string', 'max:800'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $this->saveUpload($request->file('photo'), 'hotel-updates')
            : null;

        PetHotelUpdate::create([
            'pet_hotel_id' => $petHotel->id,
            'staff_id' => auth()->id(),
            'mood' => $data['mood'],
            'appetite' => $data['appetite'],
            'notes' => $data['notes'],
            'photo' => $photoPath,
        ]);

        AppNotification::send(
            $petHotel->user_id,
            'Laporan Harian Pet Hotel: ' . $petHotel->pet->name,
            'Update baru (' . $data['mood'] . ', Makan: ' . $data['appetite'] . '): ' . Str::limit($data['notes'], 80),
            'booking',
            '/pelanggan/pet-hotel'
        );

        return back()->with('success', 'Laporan harian untuk ' . $petHotel->pet->name . ' berhasil dikirim.');
    }

    // --- HOMECARES ---
    public function homecares(Request $request)
    {
        $query = Homecare::with(['user', 'pet', 'doctor'])->latest();
        $this->applyBookingFilters($query, $request);
        $homecares = $query->get();
        $doctors = User::where('role', 'doctor')->where('is_active', true)->get();
        return view('admin.homecares.index', compact('homecares', 'doctors'));
    }

    private function applyBookingFilters($query, Request $request): void
    {
        if ($request->filled('q')) {
            $term = trim($request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('booking_code', 'like', "%{$term}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%"))
                  ->orWhereHas('pet', fn ($p) => $p->where('name', 'like', "%{$term}%"));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }
    }

    public function homecareUpdateStatus(Request $request, Homecare $homecare)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,on_the_way,completed,cancelled'],
            'payment_status' => ['nullable', 'in:unpaid,waiting_verification,paid'],
            'doctor_id' => ['nullable', 'exists:users,id'],
        ]);
        $homecare->update([
            'status' => $data['status'],
            'payment_status' => $data['payment_status'] ?? $homecare->payment_status,
            'doctor_id' => $data['doctor_id'] ?? $homecare->doctor_id,
        ]);

        ActivityLog::record('Update Homecare', 'Admin mengubah status ' . $homecare->booking_code . ' ke ' . strtoupper($data['status']));

        AppNotification::send(
            $homecare->user_id,
            'Status Homecare ' . $homecare->booking_code,
            'Status layanan homecare untuk ' . $homecare->pet->name . ' menjadi ' . strtoupper($data['status']),
            'booking',
            '/pelanggan/homecare'
        );

        return back()->with('success', 'Status layanan homecare berhasil diperbarui.');
    }

    // --- ORDERS ---
    public function orders(Request $request)
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($request->filled('q')) {
            $term = trim($request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', "%{$term}%")
                  ->orWhere('tracking_number', 'like', "%{$term}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%"));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        $orders = $query->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function orderUpdateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'payment_status' => ['required', 'in:unpaid,waiting_verification,paid,rejected,refunded'],
            'status' => ['required', 'in:pending,processing,shipped,completed,cancelled'],
            'courier' => ['nullable', 'in:J&T,JNE'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
        ]);

        if (! empty($data['courier'])) {
            $prefix = $data['courier'] === 'J&T' ? 'JNT' : 'JNE';
            $currentTracking = (string) ($data['tracking_number'] ?? '');
            if ($currentTracking === '' || ! str_starts_with($currentTracking, $prefix . '-')) {
                $data['tracking_number'] = $prefix . '-' . now()->format('Ymd') . '-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);
            }
        } else {
            $data['tracking_number'] = null;
        }

        $order->update($data);

        ActivityLog::record('Update Pesanan Toko', 'Admin memperbarui ' . $order->order_number . ' (' . strtoupper($data['status']) . ', ' . strtoupper($data['payment_status']) . ').');

        $trackingNote = ! empty($data['tracking_number'])
            ? ' Resi ' . ($data['courier'] ? $data['courier'] . ': ' : '') . $data['tracking_number'] . '.'
            : '';

        AppNotification::send(
            $order->user_id,
            'Update Pesanan ' . $order->order_number,
            'Status pesanan Anda: ' . strtoupper($data['status']) . ' (Pembayaran: ' . strtoupper(str_replace('_', ' ', $data['payment_status'])) . ').' . $trackingNote,
            'order',
            '/toko/pesanan/' . $order->id
        );

        return back()->with('success', 'Status & resi pesanan ' . $order->order_number . ' diperbarui.');
    }

    // --- PRODUCTS CRUD ---
    public function products()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function productsCreate()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function productsStore(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:60', 'unique:products,sku'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0'],
            'weight_grams' => ['required', 'integer', 'min:1'],
            'target_species' => ['nullable', 'string', 'max:80'],
            'dosage_info' => ['nullable', 'string', 'max:255'],
            'requires_prescription' => ['nullable', 'boolean'],
            'expired_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:3072'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['requires_prescription'] = $request->boolean('requires_prescription');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image'] = $this->saveUpload($request->file('image'), 'products');
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function productsEdit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function productsUpdate(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:60', 'unique:products,sku,' . $product->id],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0'],
            'weight_grams' => ['required', 'integer', 'min:1'],
            'target_species' => ['nullable', 'string', 'max:80'],
            'dosage_info' => ['nullable', 'string', 'max:255'],
            'requires_prescription' => ['nullable', 'boolean'],
            'expired_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:3072'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['requires_prescription'] = $request->boolean('requires_prescription');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->removeUpload($product->image);
            $data['image'] = $this->saveUpload($request->file('image'), 'products');
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function productsDestroy(Product $product)
    {
        $this->removeUpload($product->image);
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus.');
    }

    // --- CLINIC SERVICES CRUD ---
    public function services()
    {
        $services = ClinicService::orderBy('category')->get();
        return view('admin.services.index', compact('services'));
    }

    public function servicesStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:pemeriksaan,grooming,vaksinasi,steril,scaling,homecare,pet_hotel'],
            'price' => ['required', 'integer', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:10'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['is_active'] = true;

        ClinicService::create($data);

        return back()->with('success', 'Layanan klinik berhasil ditambahkan.');
    }

    public function servicesDestroy(ClinicService $service)
    {
        $service->delete();
        return back()->with('success', 'Layanan klinik dihapus.');
    }

    // --- PROMOTIONS CRUD ---
    public function promotions()
    {
        $promotions = Promotion::latest()->get();
        return view('admin.promotions.index', compact('promotions'));
    }

    public function promotionsStore(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:40', 'unique:promotions,code'],
            'description' => ['nullable', 'string', 'max:500'],
            'discount_percent' => ['required', 'integer', 'min:0', 'max:90'],
            'discount_amount' => ['required', 'integer', 'min:0'],
            'min_purchase' => ['required', 'integer', 'min:0'],
            'valid_until' => ['nullable', 'date'],
            'badge_text' => ['required', 'string', 'max:30'],
        ]);

        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = true;

        Promotion::create($data);

        return back()->with('success', 'Promo baru berhasil diterbitkan.');
    }

    public function promotionsToggle(Promotion $promotion)
    {
        $promotion->update(['is_active' => ! $promotion->is_active]);
        return back()->with('success', 'Status promo diperbarui.');
    }

    public function promotionsDestroy(Promotion $promotion)
    {
        $promotion->delete();
        return back()->with('success', 'Promo dihapus.');
    }

    // --- ARTICLES CRUD ---
    public function articles()
    {
        $articles = \App\Models\Article::with(['author', 'relatedProduct'])->latest('published_at')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('admin.articles.index', compact('articles', 'products'));
    }

    public function articlesStore(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:60'],
            'target_species' => ['nullable', 'string', 'max:60'],
            'summary' => ['required', 'string', 'max:320'],
            'content' => ['required', 'string', 'max:5000'],
            'related_product_id' => ['nullable', 'exists:products,id'],
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(4));
        $data['author_id'] = auth()->id();
        $data['is_published'] = true;
        $data['published_at'] = now();

        \App\Models\Article::create($data);

        return back()->with('success', 'Artikel edukasi baru berhasil diterbitkan.');
    }

    public function articlesDestroy(\App\Models\Article $article)
    {
        $article->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
