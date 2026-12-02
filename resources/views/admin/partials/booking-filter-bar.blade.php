<form method="GET" class="row g-2 align-items-center mb-3">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari kode booking, nama pelanggan, atau hewan...">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
            <option value="">-- Semua Status --</option>
            @foreach($statuses as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="payment_status" class="form-select form-select-sm">
            <option value="">-- Pembayaran --</option>
            <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
            <option value="waiting_verification" {{ request('payment_status') === 'waiting_verification' ? 'selected' : '' }}>Verifikasi</option>
            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
        </select>
    </div>
    <div class="col-md-2 d-flex gap-1">
        <button type="submit" class="btn btn-sm btn-halopaw-primary flex-grow-1">Filter</button>
        @if(request()->hasAny(['q', 'status', 'payment_status']))
            <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>
