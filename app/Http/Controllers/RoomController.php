<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('pages.rooms.index', [
            'roomTypes' => RoomType::get(),
        ]);
    }
}
