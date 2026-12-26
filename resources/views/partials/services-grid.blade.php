@php
    $defaultServices = [
        ['icon' => 'fa fa-hotel fa-2x text-primary', 'title' => 'Rooms & Appartment', 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.1s'],
        ['icon' => 'fa fa-utensils fa-2x text-primary', 'title' => 'Food & Restaurant', 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.2s'],
        ['icon' => 'fa fa-spa fa-2x text-primary', 'title' => 'Spa & Fitness', 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.3s'],
        ['icon' => 'fa fa-swimmer fa-2x text-primary', 'title' => 'Sports & Gaming', 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.4s'],
        ['icon' => 'fa fa-glass-cheers fa-2x text-primary', 'title' => 'Event & Party', 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.5s'],
        ['icon' => 'fa fa-dumbbell fa-2x text-primary', 'title' => 'GYM & Yoga', 'description' => 'Erat ipsum justo amet duo et elitr dolor, est duo duo eos lorem sed diam stet diam sed stet lorem.', 'delay' => '0.6s'],
    ];
@endphp

<!-- Service Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Our Services</h6>
            <h1 class="mb-5">Explore Our <span class="text-primary text-uppercase">Services</span></h1>
        </div>
        <div class="row g-4">
            @forelse ($services ?? [] as $service)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <a class="service-item rounded" href="{{ route('pages.services') }}">
                        <div class="service-icon bg-transparent border rounded p-1">
                            <div class="w-100 h-100 border rounded d-flex align-items-center justify-content-center">
                                <i class="{{ $service->icon }}"></i>
                            </div>
                        </div>
                        <h5 class="mb-3">{{ $service->title }}</h5>
                        <p class="text-body mb-0">{{ $service->description }}</p>
                    </a>
                </div>
            @empty
                @foreach ($defaultServices as $service)
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ $service['delay'] }}">
                        <a class="service-item rounded" href="{{ route('pages.services') }}">
                            <div class="service-icon bg-transparent border rounded p-1">
                                <div class="w-100 h-100 border rounded d-flex align-items-center justify-content-center">
                                    <i class="{{ $service['icon'] }}"></i>
                                </div>
                            </div>
                            <h5 class="mb-3">{{ $service['title'] }}</h5>
                            <p class="text-body mb-0">{{ $service['description'] }}</p>
                        </a>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</div>
<!-- Service End -->
