@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Dashboard Admin</h4>
    <p class="text-muted mb-0">Ringkasan sistem booking aula.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="stat-number">{{ $stats['total_bookings'] }}</div>
            <div class="text-muted small">Total Booking</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3" style="border-left: 4px solid #f59e0b">
            <div class="stat-number" style="color:#f59e0b">{{ $stats['pending'] }}</div>
            <div class="text-muted small">Menunggu</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3" style="border-left: 4px solid #10b981">
            <div class="stat-number" style="color:#10b981">{{ $stats['approved'] }}</div>
            <div class="text-muted small">Disetujui</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3" style="border-left: 4px solid #6366f1">
            <div class="stat-number" style="color:#6366f1">{{ $stats['total_users'] }}</div>
            <div class="text-muted small">Total User</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-semibold">Booking Terbaru</h6>
        <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-outline-primary">Kelola Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Pemohon</th>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                    <tr>
                        <td class="ps-4">{{ $booking->user->name }}</td>
                        <td>{{ $booking->room->name }}</td>
                        <td>{{ $booking->booking_date->format('d M Y') }}</td>
                        <td>{{ $booking->activity }}</td>
                        <td>
                            <span class="badge badge-{{ $booking->status }} px-2 py-1 rounded-pill">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td>
                            @if($booking->status === 'pending')
                                <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success">✓</button>
                                </form>
                                <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-danger">✗</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection