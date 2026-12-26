<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('backend.rooms.index', [
            'rooms' => Room::with('roomType')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('backend.rooms.create', [
            'roomTypes' => RoomType::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'floor' => ['required', 'string', 'max:255'],
        ]);

        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Room created successfully.');
    }

    public function edit(Room $room): View
    {
        return view('backend.rooms.edit', [
            'room' => $room,
            'roomTypes' => RoomType::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'floor' => ['required', 'string', 'max:255'],
        ]);

        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Room updated successfully.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Room deleted successfully.');
    }
}
