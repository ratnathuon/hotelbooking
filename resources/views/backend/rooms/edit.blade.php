@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Hotel Inventory</h6>
            <h1 class="mb-5">Edit <span class="text-primary text-uppercase">Room</span></h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('rooms.update', $room) }}">
            @csrf
            @method('PATCH')
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="form-floating">
                        <select class="form-select" id="room_type_id" name="room_type_id" required>
                            @foreach ($roomTypes as $roomType)
                                <option value="{{ $roomType->id }}" @selected(old('room_type_id', $room->room_type_id) == $roomType->id)>{{ $roomType->name }}</option>
                            @endforeach
                        </select>
                        <label for="room_type_id">Room Type</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $room->title) }}" required>
                        <label for="title">Room Title / Number</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="floor" name="floor" value="{{ old('floor', $room->floor) }}" required>
                        <label for="floor">Floor</label>
                    </div>
                </div>
                <div class="col-12 text-center mt-4">
                    <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary py-3 px-4 me-2">Back to list</a>
                    <button class="btn btn-primary py-3 px-5" type="submit">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
