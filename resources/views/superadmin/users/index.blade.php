@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0" style="color: #0F4C3A;">Kelola Semua Pengguna</h3>
    <a href="{{ route('superadmin.users.create') }}" class="btn btn-halopaw-mint">+ Tambah Pengguna</a>
</div>

@php
    $sections = [
        [
            'title' => 'Owner, Admin & Dokter Hewan',
            'badge' => $staffUsers->count() . ' Akun Internal',
            'badgeClass' => 'bg-success-subtle text-success',
            'list' => $staffUsers,
            'empty' => 'Belum ada akun Owner, Admin, atau Dokter.',
        ],
        [
            'title' => 'Pelanggan (Customer)',
            'badge' => $customers->count() . ' Pelanggan',
            'badgeClass' => 'bg-light text-dark border',
            'list' => $customers,
            'empty' => 'Belum ada akun pelanggan terdaftar.',
        ],
    ];
@endphp

@foreach($sections as $section)
    <div class="card-halopaw p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 px-1">
            <h5 class="fw-bold mb-0" style="color: #0F4C3A;">{{ $section['title'] }}</h5>
            <span class="badge {{ $section['badgeClass'] }}">{{ $section['badge'] }}</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>HP</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($section['list'] as $u)
                        <tr>
                            <td class="fw-bold">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <span class="badge bg-light text-dark border text-uppercase">
                                    {{ $u->role === 'super_admin' ? 'OWNER' : strtoupper(str_replace('_', ' ', $u->role)) }}
                                </span>
                            </td>
                            <td>{{ $u->phone ?: '-' }}</td>
                            <td><span class="badge {{ $u->is_active ? 'bg-success' : 'bg-danger' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="d-flex gap-1">
                                <a href="{{ route('superadmin.users.edit', $u->id) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                @if($u->id !== Auth::id())
                                    <form action="{{ route('superadmin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3 small">{{ $section['empty'] }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endforeach
@endsection
