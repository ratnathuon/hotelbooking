<?php

namespace App\Http\Controllers\Backend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    public function index(): View
    {
        $roomTypes = RoomType::with('owner')->withCount('rooms')->get();

        return view('backend.room_types.index', [
            'roomTypes' => $roomTypes,
        ]);
    }

    public function create(): View
    {
        return view('backend.room_types.create', [
            'owners' => User::where('role', UserRole::Owner)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'thumbnail' => ['nullable', 'string', 'max:255', 'required_without:thumbnail_file'],
            'thumbnail_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'price' => ['required', 'numeric', 'min:0'],
            'name' => ['required', 'string', 'max:50'],
            'star' => ['required', 'integer', 'min:1', 'max:5'],
            'accessories' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = ($validated['user_id'] ?? null) ?: ($request->user()->isOwner() ? $request->user()->id : null);
        $validated['thumbnail'] = $this->resolveThumbnail($request, $validated['thumbnail'] ?? null);
        $validated['accessories'] = $this->parseAccessories($validated['accessories'] ?? '');
        unset($validated['thumbnail_file']);

        RoomType::create($validated);

        return redirect(route('room-types.index'))
            ->with('status', 'Room type created successfully.');
    }

    public function edit(RoomType $roomType): View
    {
        return view('backend.room_types.edit', [
            'roomType' => $roomType,
            'owners' => User::where('role', UserRole::Owner)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'thumbnail_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'price' => ['required', 'numeric', 'min:0'],
            'name' => ['required', 'string', 'max:50'],
            'star' => ['required', 'integer', 'min:1', 'max:5'],
            'accessories' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['thumbnail'] = $this->resolveThumbnail($request, $validated['thumbnail'] ?? null, $roomType);
        $validated['accessories'] = $this->parseAccessories($validated['accessories'] ?? '');
        unset($validated['thumbnail_file']);

        $roomType->update($validated);

        return redirect(route('room-types.index'))
            ->with('status', 'Room type updated successfully.');
    }

    public function destroy(RoomType $roomType): RedirectResponse
    {
        $roomType->delete();

        return redirect(route('room-types.index'))
            ->with('status', 'Room type deleted successfully.');
    }

    private function resolveThumbnail(Request $request, ?string $fallbackUrl, ?RoomType $existing = null): string
    {
        if ($request->hasFile('thumbnail_file')) {
            if ($existing?->isUploadedThumbnail()) {
                Storage::disk('public')->delete($existing->thumbnail);
            }

            return $request->file('thumbnail_file')->store('room-types', 'public');
        }

        if ($fallbackUrl !== null && trim($fallbackUrl) !== '') {
            return trim($fallbackUrl);
        }

        return $existing?->thumbnail ?? 'theme/img/room-1.jpg';
    }

    /**
     * Convert comma-separated "Key:Value" text into an associative array.
     *
     * @return array<string, ?string>
     */
    private function parseAccessories(string $raw): array
    {
        return array_reduce(
            explode(',', $raw),
            static function (array $carry, string $pair): array {
                [$key, $value] = array_pad(explode(':', $pair, 2), 2, null);
                $key = trim($key);

                if ($key !== '') {
                    $carry[$key] = $value !== null ? trim($value) : null;
                }

                return $carry;
            },
            []
        );
    }
}
