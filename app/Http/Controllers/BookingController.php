<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = auth()->user()->bookings()
            ->with('room')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $rooms = Room::where('is_active', true)->get();
        return view('bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id'      => 'required|exists:rooms,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'required|date_format:H:i|after:start_time',
            'activity'     => 'required|string|max:255',
            'notes'        => 'nullable|string|max:500',
        ]);

        // Cek bentrok jadwal
        $conflict = Booking::where('room_id', $data['room_id'])
            ->where('booking_date', $data['booking_date'])
            ->where('status', '!=', 'rejected')
            ->where(function ($query) use ($data) {
                $query->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                      ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                      ->orWhere(function ($q) use ($data) {
                          $q->where('start_time', '<=', $data['start_time'])
                            ->where('end_time', '>=', $data['end_time']);
                      });
            })->exists();

        if ($conflict) {
            return back()->withErrors([
                'time_conflict' => 'Ruangan sudah dibooking pada waktu tersebut. Silakan pilih waktu lain.'
            ])->withInput();
        }

        Booking::create([
            ...$data,
            'user_id' => auth()->id(),
            'status'  => 'pending',
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil diajukan! Tunggu konfirmasi admin.');
    }

    public function edit(Booking $booking)
    {
        $this->authorizeBooking($booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking yang sudah diproses tidak bisa diedit.');
        }

        $rooms = Room::where('is_active', true)->get();
        return view('bookings.edit', compact('booking', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $this->authorizeBooking($booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking yang sudah diproses tidak bisa diedit.');
        }

        $data = $request->validate([
            'room_id'      => 'required|exists:rooms,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'required|date_format:H:i|after:start_time',
            'activity'     => 'required|string|max:255',
            'notes'        => 'nullable|string|max:500',
        ]);

        $conflict = Booking::where('room_id', $data['room_id'])
            ->where('booking_date', $data['booking_date'])
            ->where('status', '!=', 'rejected')
            ->where('id', '!=', $booking->id)
            ->where(function ($query) use ($data) {
                $query->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                      ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                      ->orWhere(function ($q) use ($data) {
                          $q->where('start_time', '<=', $data['start_time'])
                            ->where('end_time', '>=', $data['end_time']);
                      });
            })->exists();

        if ($conflict) {
            return back()->withErrors(['time_conflict' => 'Jadwal bentrok dengan booking lain.'])->withInput();
        }

        $booking->update($data);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $this->authorizeBooking($booking);
        $booking->delete();

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    private function authorizeBooking(Booking $booking): void
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }
    }
}