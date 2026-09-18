@extends('layouts.user')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Selamat datang, {{ auth()->user()->name }} 👋</h4>
        <p class="text-muted mb-0">Kelola booking ruangan Anda di sini.</p>
    </div>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Buat Booking
    </a>
</div>

@php
    $myBookings = auth()->user()->bookings()->with('room')->latest()->take(5)->get();
    $counts = auth()->user()->bookings()
        ->selectRaw("status, count(*) as total")
        ->groupBy('status')
        ->pluck('total', 'status');
@endphp

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3" style="border-color: #f59e0b !important">
            <div class="stat-number" style="color:#f59e0b">{{ $counts['pending'] ?? 0 }}</div>
            <div class="text-muted small">Menunggu Persetujuan</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3" style="border-color: #10b981 !important">
            <div class="stat-number" style="color:#10b981">{{ $counts['approved'] ?? 0 }}</div>
            <div class="text-muted small">Disetujui</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="stat-number">{{ $counts->sum() }}</div>
            <div class="text-muted small">Total Booking</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-semibold">Booking Terbaru</h6>
        <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Ruangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myBookings as $booking)
                    <tr>
                        <td class="ps-4">{{ $booking->room->name }}</td>
                        <td>{{ $booking->booking_date->format('d M Y') }}</td>
                        <td>{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</td>
                        <td>{{ $booking->activity }}</td>
                        <td>
                            <span class="badge badge-{{ $booking->status }} px-2 py-1 rounded-pill">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada booking. <a href="{{ route('bookings.create') }}">Buat sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection