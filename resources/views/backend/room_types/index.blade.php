@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Hotel Inventory</h6>
            <h1 class="mb-5">Room Type <span class="text-primary text-uppercase">Management</span></h1>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Picture</th>
                        <th>Name</th>
                        <th>Owner</th>
                        <th>Price</th>
                        <th>Star</th>
                        <th>Rooms</th>
                        <th>Accessories</th>
                        <th>
                            <a href="{{ route('room-types.create') }}" class="btn btn-primary btn-sm">+ New</a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roomTypes as $roomType)
                        <tr>
                            <td>{{ $roomType->id }}</td>
                            <td>
                                <img src="{{ $roomType->thumbnailUrl() }}" alt="{{ $roomType->name }}" style="width: 72px; height: 50px; object-fit: cover;" class="rounded">
                            </td>
                            <td>{{ $roomType->name }}</td>
                            <td>{{ $roomType->owner?->name ?? 'Any Owner' }}</td>
                            <td>${{ $roomType->price }}</td>
                            <td>{{ $roomType->star }}</td>
                            <td>{{ $roomType->rooms_count ?? $roomType->rooms->count() }}</td>
                            <td>
                                <ul class="mb-0">
                                    @forelse ($roomType->accessories ?? [] as $key => $value)
                                        <li><strong>{{ $key }}:</strong> {{ $value ?? 'N/A' }}</li>
                                    @empty
                                        <li>No items found.</li>
                                    @endforelse
                                </ul>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('room-types.edit', $roomType) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('room-types.destroy', $roomType) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">No room types found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
