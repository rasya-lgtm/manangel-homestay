<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Room;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $reviews = Review::latest()->take(3)->get();
        $rooms = Room::take(3)->get();
        return view('home', compact('reviews', 'rooms'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }
}
