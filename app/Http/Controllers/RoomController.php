<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $checkIn = $request->input('check_in', now()->format('Y-m-d'));
        $checkOut = $request->input('check_out', now()->addDay()->format('Y-m-d'));
        $guests = $request->input('guests', 1);

        // Fetch all rooms
        $rooms = Room::all();

        return view('rooms.index', compact('rooms', 'checkIn', 'checkOut', 'guests'));
    }

    public function show($slug, Request $request)
    {
        $room = Room::where('slug', $slug)->firstOrFail();
        $checkIn = $request->input('check_in', now()->format('Y-m-d'));
        $checkOut = $request->input('check_out', now()->addDay()->format('Y-m-d'));
        $guests = $request->input('guests', 1);

        return view('rooms.show', compact('room', 'checkIn', 'checkOut', 'guests'));
    }
}
