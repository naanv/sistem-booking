<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $stats = [
            'total_bookings'   => Booking::count(),
            'pending'          => Booking::where('status', 'pending')->count(),
            'approved'         => Booking::where('status', 'approved')->count(),
            'total_users'      => User::where('role', 'user')->count(),
        ];

        $recentBookings = Booking::with(['user', 'room'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }

    //BOOKING MANAGEMENT

    public function bookings(Request $request)
    {
        $query = Booking::with(['user', 'room'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function approveBooking(Booking $booking)
    {
        $booking->update(['status' => 'approved']);
        return back()->with('success', "Booking #{$booking->id} telah disetujui.");
    }

    public function rejectBooking(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);
        return back()->with('success', "Booking #{$booking->id} telah ditolak.");
    }

    public function editBooking(Booking $booking)
    {
        $rooms = Room::where('is_active', true)->get();
        return view('admin.bookings.edit', compact('booking', 'rooms'));
    }

    public function updateBooking(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'activity' => 'required|string|max:255',
            'notes'    => 'nullable|string|max:500',
            'status'   => 'required|in:pending,approved,rejected',
        ]);

        $booking->update($data);

        return redirect()->route('admin.bookings')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroyBooking(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Booking berhasil dihapus.');
    }

    //USER MANAGEMENT

    public function users()
    {
        $users = User::where('role', 'user')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only('name', 'email'));

        return redirect()->route('admin.users')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}