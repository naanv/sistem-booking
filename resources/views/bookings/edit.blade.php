@extends('layouts.user')
@section('title', 'Edit Booking')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Edit Booking</h4>
            <p class="text-muted">Perbarui detail booking Anda.</p>
        </div>

        <div class="card">
            <div class="card-body p-4">

                @if($errors->has('time_conflict'))
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ $errors->first('time_conflict') }}
                    </div>
                @endif

                <form action="{{ route('bookings.update', $booking) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-medium">Ruangan</label>
                        <select name="room_id" class="form-select @error('room_id') is-invalid @enderror">
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}"
                                    {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>
                                    {{ $room->name }} (Kapasitas: {{ $room->capacity }} orang)
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Tanggal</label>
                        <input type="date" name="booking_date"
                               class="form-control @error('booking_date') is-invalid @enderror"
                               value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}">
                        @error('booking_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col">
                            <label class="form-label fw-medium">Jam Mulai</label>
                            <input type="time" name="start_time"
                                   class="form-control @error('start_time') is-invalid @enderror"
                                   value="{{ old('start_time', substr($booking->start_time, 0, 5)) }}">
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col">
                            <label class="form-label fw-medium">Jam Selesai</label>
                            <input type="time" name="end_time"
                                   class="form-control @error('end_time') is-invalid @enderror"
                                   value="{{ old('end_time', substr($booking->end_time, 0, 5)) }}">
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Kegiatan</label>
                        <input type="text" name="activity"
                               class="form-control @error('activity') is-invalid @enderror"
                               value="{{ old('activity', $booking->activity) }}" required>
                        @error('activity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">
                            Catatan <span class="text-muted fw-normal">(opsional)</span>
                        </label>
                        <textarea name="notes" rows="3"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes', $booking->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection