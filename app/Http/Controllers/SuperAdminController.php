<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\ClinicSetting;
use App\Models\Consultation;
use App\Models\GroomingBooking;
use App\Models\Homecare;
use App\Models\Order;
use App\Models\Pet;
use App\Models\PetHotel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    use HandlesUploads;

    public function dashboard()
    {
        $shopRevenue = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $clinicRevenue = Appointment::where('status', '!=', 'cancelled')->sum('total_fee');
        $groomingRevenue = GroomingBooking::where('status', '!=', 'cancelled')->sum('total_fee');
        $hotelRevenue = PetHotel::where('status', '!=', 'cancelled')->sum('total_fee');
        $homecareRevenue = Homecare::where('status', '!=', 'cancelled')->sum('total_fee');

        $stats = [
            'total_users' => User::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_doctors' => User::where('role', 'doctor')->count(),
            'total_pets' => Pet::count(),
            'total_revenue' => $shopRevenue + $clinicRevenue + $groomingRevenue + $hotelRevenue + $homecareRevenue,
            'total_consultations' => Consultation::count(),
        ];

        $recentUsers = User::latest()->take(6)->get();
        $lowStockProducts = \App\Models\Product::where('stock', '<=', 5)->orderBy('stock')->take(5)->get();
        $chartData = [
            'labels' => ['Pet Shop', 'Klinik Medis', 'Grooming', 'Pet Hotel', 'Homecare'],
            'values' => [(int) $shopRevenue, (int) $clinicRevenue, (int) $groomingRevenue, (int) $hotelRevenue, (int) $homecareRevenue],
        ];

        return view('superadmin.dashboard', compact('stats', 'recentUsers', 'lowStockProducts', 'chartData'));
    }

    public function users()
    {
        $users = User::with('doctorProfile')->latest()->get();
        $roleOrder = ['super_admin' => 1, 'admin' => 2, 'doctor' => 3];
        $staffUsers = $users->whereIn('role', ['super_admin', 'admin', 'doctor'])
            ->sortBy(fn ($u) => ($roleOrder[$u->role] ?? 9) . '-' . $u->name)
            ->values();
        $customers = $users->where('role', 'customer')->values();

        return view('superadmin.users.index', compact('users', 'staffUsers', 'customers'));
    }

    public function usersCreate()
    {
        return view('superadmin.users.create');
    }

    public function usersStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'in:customer,doctor,admin,super_admin'],
            'phone' => ['nullable', 'string', new \App\Rules\IndonesianPhone()],
            'city' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'sip_number' => ['nullable', 'string', 'max:80'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'phone' => $data['phone'],
            'city' => $data['city'],
            'address' => $data['address'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        if ($data['role'] === 'doctor') {
            $user->doctorProfile()->create([
                'specialization' => $data['specialization'] ?: 'Dokter Hewan Umum',
                'sip_number' => $data['sip_number'] ?: 'SIP-DRH/' . now()->year . '/' . rand(1000, 9999),
                'experience_years' => 3,
                'consultation_fee' => 50000,
                'is_available' => true,
            ]);
        }

        return redirect()->route('superadmin.users')->with('success', 'Pengguna baru berhasil dibuat.');
    }

    public function usersEdit(User $user)
    {
        $user->load('doctorProfile');
        return view('superadmin.users.edit', compact('user'));
    }

    public function usersUpdate(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:customer,doctor,admin,super_admin'],
            'phone' => ['nullable', 'string', new \App\Rules\IndonesianPhone()],
            'city' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'string', 'min:6'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $updatePayload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'phone' => $data['phone'],
            'city' => $data['city'],
            'address' => $data['address'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($data['password'])) {
            $updatePayload['password'] = Hash::make($data['password']);
        }

        $user->update($updatePayload);

        return redirect()->route('superadmin.users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function usersDestroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        ActivityLog::record('Hapus Pengguna', 'Owner menghapus akun ' . $user->name . ' (' . $user->email . ').');
        return redirect()->route('superadmin.users')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function activityLogs(Request $request)
    {
        $query = ActivityLog::with('user')->latest();
        if ($request->filled('q')) {
            $term = trim($request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('action', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%"));
            });
        }
        $logs = $query->paginate(25)->withQueryString();
        return view('superadmin.logs', compact('logs'));
    }

    public function reports(Request $request)
    {
        $periode = $request->query('periode', 'semua');
        [$revenues, $orders] = $this->buildReportData($periode);
        $totalRevenue = array_sum($revenues);

        $doctorIds = User::where('role', 'doctor')->pluck('id');
        $avgRatings = \App\Models\Review::where('reviewable_type', 'doctor')
            ->whereIn('reviewable_id', $doctorIds)
            ->selectRaw('reviewable_id, AVG(rating) as avg_rating')
            ->groupBy('reviewable_id')
            ->pluck('avg_rating', 'reviewable_id');

        $doctorPerformance = User::where('role', 'doctor')
            ->withCount(['doctorAppointments', 'doctorHomecares', 'doctorConsultations'])
            ->get()
            ->map(function ($doc) use ($avgRatings) {
                $doc->avg_rating = round((float) ($avgRatings[$doc->id] ?? 0), 1);
                return $doc;
            });

        $topProducts = \App\Models\OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->selectRaw('product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $monthlyLabels = [];
        $monthlyValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $mStart = now()->subMonths($i)->startOfMonth();
            $mEnd = now()->subMonths($i)->endOfMonth();
            $monthlyLabels[] = $mStart->format('M Y');
            $monthlyValues[] = (int) (
                Order::where('status', '!=', 'cancelled')->whereBetween('created_at', [$mStart, $mEnd])->sum('total_amount')
                + Appointment::where('status', '!=', 'cancelled')->whereBetween('created_at', [$mStart, $mEnd])->sum('total_fee')
                + GroomingBooking::where('status', '!=', 'cancelled')->whereBetween('created_at', [$mStart, $mEnd])->sum('total_fee')
                + PetHotel::where('status', '!=', 'cancelled')->whereBetween('created_at', [$mStart, $mEnd])->sum('total_fee')
                + Homecare::where('status', '!=', 'cancelled')->whereBetween('created_at', [$mStart, $mEnd])->sum('total_fee')
                + Consultation::where('status', '!=', 'cancelled')->whereBetween('created_at', [$mStart, $mEnd])->sum('fee')
            );
        }
        $monthlyTrend = ['labels' => $monthlyLabels, 'values' => $monthlyValues];

        return view('superadmin.reports', compact('revenues', 'totalRevenue', 'orders', 'periode', 'doctorPerformance', 'topProducts', 'monthlyTrend'));
    }

    public function exportReportsCsv(Request $request)
    {
        $periode = $request->query('periode', 'semua');
        [$revenues, $orders] = $this->buildReportData($periode);
        $totalRevenue = array_sum($revenues);

        $filename = 'laporan-keuangan-halopaw-' . $periode . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($revenues, $totalRevenue, $orders, $periode) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['HALOPAW - Laporan Keuangan & Omset', 'Periode: ' . $periode]);
            fputcsv($out, []);
            fputcsv($out, ['Unit Layanan', 'Pendapatan (Rp)']);
            foreach ($revenues as $unit => $amount) {
                fputcsv($out, [$unit, $amount]);
            }
            fputcsv($out, ['TOTAL OMSET', $totalRevenue]);
            fputcsv($out, []);
            fputcsv($out, ['No. Pesanan Pet Shop', 'Pelanggan', 'Total (Rp)', 'Status', 'Tanggal']);
            foreach ($orders as $o) {
                fputcsv($out, [$o->order_number, $o->user?->name, $o->total_amount, $o->status, $o->created_at->format('Y-m-d H:i')]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildReportData(string $periode): array
    {
        $startDate = match ($periode) {
            'hari_ini' => now()->startOfDay(),
            '7_hari' => now()->subDays(7)->startOfDay(),
            'bulan_ini' => now()->startOfMonth(),
            default => null,
        };

        $filter = fn ($q) => $startDate ? $q->where('created_at', '>=', $startDate) : $q;

        $revenues = [
            'Pet Shop' => $filter(Order::where('status', '!=', 'cancelled'))->sum('total_amount'),
            'Klinik & Tindakan Medis' => $filter(Appointment::where('status', '!=', 'cancelled'))->sum('total_fee'),
            'Grooming' => $filter(GroomingBooking::where('status', '!=', 'cancelled'))->sum('total_fee'),
            'Pet Hotel' => $filter(PetHotel::where('status', '!=', 'cancelled'))->sum('total_fee'),
            'Homecare' => $filter(Homecare::where('status', '!=', 'cancelled'))->sum('total_fee'),
            'Konsultasi Chat' => $filter(Consultation::query())->sum('fee'),
        ];

        $orders = $filter(Order::with('user'))->latest()->take(25)->get();

        return [$revenues, $orders];
    }

    public function settings()
    {
        $settings = [
            'clinic_name' => ClinicSetting::getValue('clinic_name', 'HALOPAW Veterinary Care & Pet Shop'),
            'clinic_tagline' => ClinicSetting::getValue('clinic_tagline', 'Healthy Pets, Happy Paws'),
            'clinic_phone' => ClinicSetting::getValue('clinic_phone', '085693957894'),
            'clinic_email' => ClinicSetting::getValue('clinic_email', 'help@halopaw.com'),
            'clinic_address' => ClinicSetting::getValue('clinic_address', 'Jl. Margonda No. 262, Kemiri Muka, Kec. Beji, Kota Depok, Jawa Barat 16432'),
            'clinic_hours' => ClinicSetting::getValue('clinic_hours', 'Setiap Hari: 08:00 - 20:00 WIB'),
            'shipping_flat_fee' => ClinicSetting::getValue('shipping_flat_fee', '15000'),
            'bank_account' => ClinicSetting::getValue('bank_account', 'BCA 1234-5678-90 a.n. HALOPAW'),
            'qris_image' => ClinicSetting::getValue('qris_image', 'images/qris-halopaw.jpg'),
        ];

        return view('superadmin.settings', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $data = $request->validate([
            'clinic_name' => ['required', 'string', 'max:150'],
            'clinic_tagline' => ['required', 'string', 'max:150'],
            'clinic_phone' => ['required', 'string', new \App\Rules\IndonesianPhone()],
            'clinic_email' => ['required', 'email', 'max:120'],
            'clinic_address' => ['required', 'string', 'max:300'],
            'clinic_hours' => ['required', 'string', 'max:120'],
            'shipping_flat_fee' => ['required', 'integer', 'min:0'],
            'bank_account' => ['nullable', 'string', 'max:150'],
            'qris_image' => ['nullable', 'image', 'max:4096'],
        ]);

        foreach ($data as $key => $val) {
            if ($key === 'qris_image') {
                continue;
            }
            ClinicSetting::setValue($key, (string) ($val ?? ''));
        }

        if ($request->hasFile('qris_image')) {
            $path = $this->saveUpload($request->file('qris_image'), 'qris');
            ClinicSetting::setValue('qris_image', $path);
        }

        ActivityLog::record('Update Pengaturan Klinik', 'Owner memperbarui pengaturan klinik dan kanal pembayaran.');

        return back()->with('success', 'Pengaturan sistem HALOPAW berhasil disimpan.');
    }
}
