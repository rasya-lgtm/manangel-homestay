<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function confirm(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk memesan kamar.');
        }

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'nights' => 'nullable|integer|min:1',
            'check_out' => 'required_without:nights|date|after:check_in',
            'guest_count' => 'required|integer|min:1',
        ]);

        $room = Room::findOrFail($request->room_id);
        $checkIn = Carbon::parse($request->check_in);
        
        if ($request->filled('nights')) {
            $nights = intval($request->nights);
            $checkOut = $checkIn->copy()->addDays($nights);
        } else {
            $checkOut = Carbon::parse($request->check_out);
            $nights = $checkIn->diffInDays($checkOut);
            if ($nights <= 0) {
                $nights = 1;
            }
        }

        $totalPrice = $room->price * $nights;

        $bookingData = [
            'room' => $room,
            'check_in' => $request->check_in,
            'check_out' => $checkOut->toDateString(),
            'guest_count' => $request->guest_count,
            'nights' => $nights,
            'total_price' => $totalPrice,
        ];

        return view('bookings.confirm', compact('bookingData'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk memesan kamar.');
        }

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guest_count' => 'required|integer|min:1',
            'payment_method' => 'required|string',
        ]);

        $room = Room::findOrFail($request->room_id);
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        
        $nights = $checkIn->diffInDays($checkOut);
        if ($nights <= 0) $nights = 1;
        
        $totalPrice = $room->price * $nights;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guest_count' => $request->guest_count,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
            'status' => 'confirmed', 
        ]);

        return redirect()->route('dashboard')->with('success', 'Pemesanan kamar berhasil dikonfirmasi dan disimpan!');
    }

    public function dashboard()
    {
        $bookings = Booking::with('room')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('bookings'));
    }

    public function downloadPdf($id)
    {
        $booking = Booking::with(['room', 'user'])->findOrFail($id);
        
        // Ensure user can only download their own pdf, unless admin
        if ($booking->user_id !== Auth::id() && !Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('bookings.pdf', compact('booking'));
        return $pdf->download('invoice-manangel-homestay-' . $booking->id . '.pdf');
    }
}
