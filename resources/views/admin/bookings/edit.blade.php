@extends('layouts.app')
@section('title', 'Edit Booking')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Edit Booking</h4>
            <p class="text-muted">Ubah detail booking #{{ $booking->id }}</p>
        </div>

        <div class="card">
            <div class="card-body p-4">

                {{-- Info booking (readonly) --}}
                <div class="alert alert-light border mb-4">
                    <div class="row g-2 text-sm">
                        <div class="col-6">
                            <div class="text-muted" style="font-size:.8rem">Pemohon</div>
                            <div class="fw-medium">{{ $booking->user->name }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted" style="font-size:.8rem">Ruangan</div>
                            <div class="fw-medium">{{ $booking->room->name }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted" style="font-size:.8rem">Tanggal</div>
                            <div class="fw-medium">{{ $booking->booking_date->format('d M Y') }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted" style="font-size:.8rem">Jam</div>
                            <div class="fw-medium">{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Kegiatan</label>
                        <input type="text" name="activity"
                               class="form-control @error('activity') is-invalid @enderror"
                               value="{{ old('activity', $booking->activity) }}" required>
                        @error('activity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="pending"  {{ $booking->status === 'pending'  ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $booking->status === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $booking->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">
                            Catatan Admin <span class="text-muted fw-normal">(opsional)</span>
                        </label>
                        <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Tambahkan catatan jika ada...">{{ old('notes', $booking->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.bookings') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection