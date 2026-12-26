@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Hotel Inventory</h6>
            <h1 class="mb-5">Room <span class="text-primary text-uppercase">Management</span></h1>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Room Type</th>
                        <th>Floor</th>
                        <th>
                            <a href="{{ route('rooms.create') }}" class="btn btn-primary btn-sm">+ New Room</a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td>{{ $room->id }}</td>
                            <td>{{ $room->title }}</td>
                            <td>{{ $room->roomType?->name ?? 'Unassigned' }}</td>
                            <td>{{ $room->floor }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('rooms.destroy', $room) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No rooms found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
