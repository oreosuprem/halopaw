<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\ClinicSetting;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Wishlist;
use App\Services\DistancePricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();
        $query = Product::where('is_active', true)->with('category');

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        if ($request->filled('hewan')) {
            $species = trim((string) $request->hewan);
            $query->where('target_species', 'like', "%{$species}%");
        }

        if ($request->filled('cari')) {
            $term = $request->cari;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        match ($request->query('urutkan')) {
            'termurah' => $query->orderBy('price', 'asc'),
            'termahal' => $query->orderBy('price', 'desc'),
            'terbaru' => $query->orderByDesc('created_at'),
            default => $query->orderByDesc('is_featured')->orderBy('name'),
        };

        $products = $query->paginate(12)->withQueryString();
        $wishlistedIds = Auth::check()
            ? Auth::user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('shop.index', compact('categories', 'products', 'wishlistedIds'));
    }

    public function show(Product $product)
    {
        $product->load('category');
        $reviews = $product->reviews()->get();
        $avgRating = $reviews->avg('rating');
        $related = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();
        $isWishlisted = Auth::check()
            ? Auth::user()->wishlists()->where('product_id', $product->id)->exists()
            : false;
        $hasPrescription = ! $product->requires_prescription || (Auth::check() && \App\Models\MedicalRecord::where('prescription_product_id', $product->id)
            ->whereHas('pet', fn ($q) => $q->where('user_id', Auth::id()))
            ->exists());

        return view('shop.show', compact('product', 'related', 'reviews', 'avgRating', 'isWishlisted', 'hasPrescription'));
    }

    public function cart()
    {
        $items = Auth::user()->cartItems()->with('product.category')->get();
        $subtotal = $items->sum('subtotal');
        $shippingFee = (int) ClinicSetting::getValue('shipping_flat_fee', '15000');

        return view('shop.cart', compact('items', 'subtotal', 'shippingFee'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->input('quantity', 1));

        if (! $product->is_active || $product->stock < $qty) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        if ($product->requires_prescription) {
            $hasPrescription = \App\Models\MedicalRecord::where('prescription_product_id', $product->id)
                ->whereHas('pet', fn ($q) => $q->where('user_id', Auth::id()))
                ->exists();

            if (! $hasPrescription) {
                return back()->with(
                    'error',
                    $product->name . ' memerlukan resep dokter hewan. Silakan konsultasi dokter atau gunakan tombol Beli Obat Resep pada Rekam Medis hewan Anda.'
                );
            }
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $newQty = min($product->stock, $cartItem->quantity + $qty);
            $cartItem->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $qty,
            ]);
        }

        return back()->with('success', $product->name . ' ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $qty = max(1, (int) $request->input('quantity', 1));
        if ($qty > $cartItem->product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (' . $cartItem->product->stock . ').');
        }

        $cartItem->update(['quantity' => $qty]);
        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function removeFromCart(CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout()
    {
        $user = Auth::user();
        $items = $user->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $subtotal = $items->sum('subtotal');
        $shippingFee = (int) ClinicSetting::getValue('shipping_flat_fee', '15000');
        $promos = Promotion::where('is_active', true)->get();

        return view('shop.checkout', compact('user', 'items', 'subtotal', 'shippingFee', 'promos'));
    }

    public function processCheckout(Request $request)
    {
        $user = Auth::user();
        $items = $user->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:120'],
            'shipping_phone' => ['required', 'string', new \App\Rules\IndonesianPhone()],
            'shipping_city' => ['required', 'string', 'max:80'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'shipping_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'payment_method' => ['required', 'string', 'max:80'],
            'promo_code' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $subtotal = $items->sum('subtotal');
        $lat = isset($data['shipping_latitude']) ? (float) $data['shipping_latitude'] : null;
        $lng = isset($data['shipping_longitude']) ? (float) $data['shipping_longitude'] : null;
        $shippingInfo = app(DistancePricingService::class)->shippingFeeForDistance($lat, $lng);
        $shippingFee = $shippingInfo['fee'];
        $distanceKm = $shippingInfo['distance_km'];
        $discountAmount = 0;
        $appliedPromo = null;
        $promoModel = null;

        if (! empty($data['promo_code'])) {
            $promo = Promotion::where('code', strtoupper(trim($data['promo_code'])))->first();

            if (! $promo) {
                return back()->withInput()->withErrors(['promo_code' => 'Kode promo tidak ditemukan.'])->with('error', 'Kode promo tidak ditemukan.');
            }

            $eligibility = $promo->isEligibleFor($subtotal);
            if (! $eligibility['valid']) {
                return back()->withInput()->withErrors(['promo_code' => $eligibility['message']])->with('error', $eligibility['message']);
            }

            $appliedPromo = $promo->code;
            $discountAmount = $eligibility['discount'];
            $promoModel = $promo;
        }

        $totalAmount = max(0, $subtotal + $shippingFee - $discountAmount);

        try {
            $order = DB::transaction(function () use ($user, $items, $data, $subtotal, $shippingFee, $distanceKm, $discountAmount, $totalAmount, $appliedPromo, $promoModel) {
                $lockedProducts = Product::whereIn('id', $items->pluck('product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $product = $lockedProducts->get($item->product_id);
                    if (! $product || ! $product->is_active || $product->stock < $item->quantity) {
                        throw new \RuntimeException('Stok untuk ' . ($product->name ?? $item->product->name) . ' tidak mencukupi.');
                    }
                }

                if ($promoModel) {
                    $lockedPromo = Promotion::whereKey($promoModel->id)->lockForUpdate()->first();
                    if (! $lockedPromo || ! $lockedPromo->isEligibleFor($subtotal)['valid']) {
                        throw new \RuntimeException('Kuota atau masa berlaku kode promo sudah habis.');
                    }
                    $lockedPromo->increment('used_count');
                }

                $order = Order::create([
                    'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'user_id' => $user->id,
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'promo_code' => $appliedPromo,
                    'shipping_name' => $data['shipping_name'],
                    'shipping_phone' => $data['shipping_phone'],
                    'shipping_address' => $data['shipping_address'],
                    'shipping_city' => $data['shipping_city'],
                    'shipping_latitude' => $data['shipping_latitude'] ?? null,
                    'shipping_longitude' => $data['shipping_longitude'] ?? null,
                    'distance_km' => $distanceKm,
                    'payment_method' => $data['payment_method'],
                    'payment_channel' => $data['payment_method'],
                    'payment_status' => 'unpaid',
                    'payment_due_at' => now()->addHours(24),
                    'status' => 'pending',
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($items as $item) {
                    $product = $lockedProducts->get($item->product_id);
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal,
                    ]);
                    $product->decrement('stock', $item->quantity);
                }

                CartItem::where('user_id', $user->id)->delete();

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        AppNotification::notifyAdmins(
            'Pesanan Pet Shop Baru: ' . $order->order_number,
            $user->name . ' membuat pesanan senilai Rp' . number_format($order->total_amount, 0, ',', '.'),
            'order',
            '/admin/pesanan'
        );

        return redirect()->route('payment.show', ['order', $order->id])
            ->with('success', 'Pesanan ' . $order->order_number . ' berhasil dibuat! Silakan selesaikan pembayaran.');
    }

    public function orders()
    {
        Order::expireOverdueOrders();
        $orders = Auth::user()->orders()->with('items')->latest()->get();
        return view('shop.orders', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $order->load('items.product');
        return view('shop.order-details', compact('order'));
    }

    public function uploadPaymentProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status === 'cancelled' || $order->payment_status === 'paid') {
            return back()->with('error', 'Pesanan ini tidak dapat menerima konfirmasi pembayaran.');
        }

        $request->validate([
            'payment_proof' => ['nullable', 'image', 'max:4096'],
        ]);

        $path = $order->payment_proof;
        if ($request->hasFile('payment_proof')) {
            $path = $this->saveUpload($request->file('payment_proof'), 'payments');
        }

        $order->update([
            'payment_proof' => $path,
            'payment_status' => 'waiting_verification',
        ]);

        AppNotification::notifyAdmins(
            'Konfirmasi Pembayaran: ' . $order->order_number,
            Auth::user()->name . ' mengunggah konfirmasi pembayaran pesanan.',
            'order',
            '/admin/pesanan'
        );

        return back()->with('success', 'Konfirmasi pembayaran terkirim! Admin akan segera memverifikasi pesanan Anda.');
    }

    public function orderInvoice(Order $order)
    {
        if ($order->user_id !== Auth::id() && ! in_array(Auth::user()->role, ['admin', 'super_admin'], true)) {
            abort(403);
        }
        $order->load(['items', 'user']);
        return view('shop.invoice', compact('order'));
    }

    public function checkPromo(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code')));
        $subtotal = (int) $request->input('subtotal', 0);

        if ($code === '') {
            return response()->json(['valid' => false, 'discount_amount' => 0, 'message' => 'Masukkan kode promo.']);
        }

        $promo = Promotion::where('code', $code)->first();
        if (! $promo) {
            return response()->json(['valid' => false, 'discount_amount' => 0, 'message' => 'Kode promo tidak ditemukan atau tidak aktif.']);
        }

        $eligibility = $promo->isEligibleFor($subtotal);
        if (! $eligibility['valid']) {
            return response()->json(['valid' => false, 'discount_amount' => 0, 'message' => $eligibility['message']]);
        }

        return response()->json([
            'valid' => true,
            'code' => $promo->code,
            'discount_amount' => $eligibility['discount'],
            'message' => $eligibility['message'],
        ]);
    }

    public function cancelOrder(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending' || $order->payment_status === 'paid') {
            return back()->with('error', 'Pesanan yang sudah dibayar atau sedang diproses tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $order->load('items.product');
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
            $order->update(['status' => 'cancelled']);
        });

        ActivityLog::record('Batal Pesanan Pet Shop', Auth::user()->name . ' membatalkan pesanan ' . $order->order_number . '.');
        AppNotification::notifyAdmins(
            'Pesanan Dibatalkan: ' . $order->order_number,
            Auth::user()->name . ' membatalkan pesanan Pet Shop dan stok produk telah dikembalikan.',
            'order',
            '/admin/pesanan'
        );

        return back()->with('success', 'Pesanan ' . $order->order_number . ' dibatalkan dan stok produk telah dikembalikan.');
    }

    public function confirmReceived(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'shipped') {
            return back()->with('error', 'Hanya pesanan yang sedang dikirim yang dapat dikonfirmasi diterima.');
        }

        $order->update(['status' => 'completed']);

        ActivityLog::record('Pesanan Diterima', Auth::user()->name . ' mengonfirmasi pesanan ' . $order->order_number . ' telah diterima.');
        AppNotification::notifyAdmins(
            'Pesanan Diterima: ' . $order->order_number,
            Auth::user()->name . ' mengonfirmasi pesanan Pet Shop telah sampai dan selesai.',
            'order',
            '/admin/pesanan'
        );

        return back()->with('success', 'Terima kasih! Pesanan ' . $order->order_number . ' telah dikonfirmasi selesai.');
    }

    public function wishlistIndex()
    {
        $items = Auth::user()->wishlists()->with('product.category')->latest()->get();
        return view('shop.wishlist', compact('items'));
    }

    public function wishlistToggle(Product $product)
    {
        $existing = Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->first();
        if ($existing) {
            $existing->delete();
            return back()->with('success', $product->name . ' dihapus dari Wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', $product->name . ' ditambahkan ke Wishlist!');
    }

    public function calculateDistanceFee(Request $request, DistancePricingService $pricing)
    {
        $lat = $request->filled('lat') ? (float) $request->query('lat') : null;
        $lng = $request->filled('lng') ? (float) $request->query('lng') : null;
        $mode = $request->query('mode', 'shop');

        $result = $mode === 'homecare'
            ? $pricing->homecareTransportFee($lat, $lng)
            : $pricing->shippingFeeForDistance($lat, $lng);

        return response()->json($result);
    }
}
