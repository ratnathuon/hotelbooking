@php
    $defaultRooms = [
        ['thumbnail' => 'theme/img/room-1.jpg', 'price' => 100, 'name' => 'Junior Suite', 'star' => 5, 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.1s'],
        ['thumbnail' => 'theme/img/room-2.jpg', 'price' => 150, 'name' => 'Executive Suite', 'star' => 5, 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.3s'],
        ['thumbnail' => 'theme/img/room-3.jpg', 'price' => 220, 'name' => 'Super Deluxe', 'star' => 5, 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.6s'],
        ['thumbnail' => 'theme/img/room-3.jpg', 'price' => 240, 'name' => 'Presidential Suite', 'star' => 5, 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.1s'],
        ['thumbnail' => 'theme/img/room-1.jpg', 'price' => 120, 'name' => 'Deluxe Double', 'star' => 4, 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.3s'],
        ['thumbnail' => 'theme/img/room-2.jpg', 'price' => 180, 'name' => 'Family Suite', 'star' => 5, 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.6s'],
    ];
    $fallbackRooms = array_slice($defaultRooms, 0, $defaultLimit ?? 6);
@endphp

<!-- Room Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Our Rooms</h6>
            <h1 class="mb-5">Explore Our <span class="text-primary text-uppercase">Rooms</span></h1>
        </div>
        <div class="row g-4">
            @forelse ($roomTypes ?? [] as $roomType)
                @include('partials.room-card', [
                    'thumbnail' => $roomType->thumbnailUrl(),
                    'price' => $roomType->price,
                    'name' => $roomType->name,
                    'star' => $roomType->star,
                    'accessories' => $roomType->accessories,
                    'description' => $roomType->description,
                    'delay' => '0.1s',
                ])
            @empty
                @foreach ($fallbackRooms as $room)
                    @include('partials.room-card', $room)
                @endforeach
            @endforelse
        </div>
    </div>
</div>
<!-- Room End -->
