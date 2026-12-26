@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Hotel Inventory</h6>
            <h1 class="mb-5">Edit <span class="text-primary text-uppercase">Room Type</span></h1>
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

        @php
            $accessoriesText = collect($roomType->accessories ?? [])
                ->map(fn ($value, $key) => $value !== null ? "{$key}:{$value}" : $key)
                ->implode(', ');
        @endphp

        <form method="POST" action="{{ route('room-types.update', $roomType) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold d-block">Current Picture</label>
                    <img src="{{ $roomType->thumbnailUrl() }}" alt="{{ $roomType->name }}" style="max-height: 140px;" class="rounded border mb-2">
                </div>
                <div class="col-md-6">
                    <label for="thumbnail_file" class="form-label fw-semibold">Upload New Picture (JPG, PNG, GIF, WebP)</label>
                    <input type="file" class="form-control @error('thumbnail_file') is-invalid @enderror" id="thumbnail_file" name="thumbnail_file" accept="image/*">
                    @error('thumbnail_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="thumbnail" class="form-label fw-semibold">Or Thumbnail URL / Path</label>
                    <input type="text" class="form-control @error('thumbnail') is-invalid @enderror" id="thumbnail" name="thumbnail" value="{{ old('thumbnail', $roomType->thumbnail) }}">
                    @error('thumbnail')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $roomType->name) }}" required>
                        <label for="name">Name</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating">
                        <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $roomType->price) }}" required>
                        <label for="price">Price</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating">
                        <input type="number" min="1" max="5" class="form-control" id="star" name="star" value="{{ old('star', $roomType->star) }}" required>
                        <label for="star">Star (1-5)</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating">
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="">Any Property Owner</option>
                            @foreach ($owners ?? [] as $owner)
                                <option value="{{ $owner->id }}" @selected(old('user_id', $roomType->user_id) == $owner->id)>{{ $owner->name }}</option>
                            @endforeach
                        </select>
                        <label for="user_id">Property Owner</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" id="accessories" name="accessories" style="height: 120px">{{ old('accessories', $accessoriesText) }}</textarea>
                        <label for="accessories">Accessories (comma-separated Key:Value)</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" id="description" name="description" style="height: 120px">{{ old('description', $roomType->description) }}</textarea>
                        <label for="description">Description</label>
                    </div>
                </div>
                <div class="col-12 text-center">
                    <a href="{{ route('room-types.index') }}" class="btn btn-outline-secondary py-3 px-4 me-2">Back to list</a>
                    <button class="btn btn-primary py-3 px-5" type="submit">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
