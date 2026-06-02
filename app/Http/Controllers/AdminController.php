<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // Query builder
        $query = Booking::with(['user', 'room']);

        // Search by user name or email, or room name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%')
                              ->orWhere('email', 'like', '%' . $search . '%');
                })->orWhereHas('room', function($roomQuery) use ($search) {
                    $roomQuery->where('name', 'like', '%' . $search . '%');
                });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Get results
        $bookings = $query->orderBy('created_at', 'desc')->get();

        // Calculate statistics
        $allBookings = Booking::all();
        $stats = [
            'total' => $allBookings->count(),
            'confirmed' => $allBookings->where('status', 'confirmed')->count(),
            'completed' => $allBookings->where('status', 'completed')->count(),
            'pending' => $allBookings->where('status', 'pending')->count(),
            'cancelled' => $allBookings->where('status', 'cancelled')->count(),
            'revenue' => $allBookings->whereIn('status', ['confirmed', 'completed'])->sum('total_price'),
        ];

        return view('admin.dashboard', compact('bookings', 'stats'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $booking->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status reservasi #' . str_pad($booking->id, 5, '0', STR_PAD_LEFT) . ' berhasil diperbarui menjadi ' . ucfirst($request->status) . '!');
    }
}
