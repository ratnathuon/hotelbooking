@php
    $testimonials = [
        [
            'image' => 'theme/img/testimonial-1.jpg',
            'name' => 'Sarah Jenkins',
            'profession' => 'Travel Blogger',
            'quote' => 'Tempor stet labore dolor clita stet diam amet ipsum dolor duo ipsum rebum stet dolor amet diam stet. Est stet ea lorem amet est kasd kasd et erat magna eos',
        ],
        [
            'image' => 'theme/img/testimonial-2.jpg',
            'name' => 'David Miller',
            'profession' => 'Architect',
            'quote' => 'Tempor stet labore dolor clita stet diam amet ipsum dolor duo ipsum rebum stet dolor amet diam stet. Est stet ea lorem amet est kasd kasd et erat magna eos',
        ],
        [
            'image' => 'theme/img/testimonial-3.jpg',
            'name' => 'Michael Chen',
            'profession' => 'Product Manager',
            'quote' => 'Tempor stet labore dolor clita stet diam amet ipsum dolor duo ipsum rebum stet dolor amet diam stet. Est stet ea lorem amet est kasd kasd et erat magna eos',
        ],
    ];
@endphp

<!-- Testimonial Start -->
<div class="container-xxl testimonial {{ $marginClass ?? 'mt-5' }} py-5 bg-dark wow zoomIn" data-wow-delay="0.1s" @if(!empty($bottomMargin)) style="margin-bottom: 90px;" @endif>
    <div class="container">
        <div class="owl-carousel testimonial-carousel py-5">
            @foreach ($testimonials as $testimonial)
                <div class="testimonial-item position-relative bg-white rounded overflow-hidden">
                    <p>{{ $testimonial['quote'] }}</p>
                    <div class="d-flex align-items-center">
                        <img class="img-fluid flex-shrink-0 rounded" src="{{ asset($testimonial['image']) }}" style="width: 45px; height: 45px;" alt="{{ $testimonial['name'] }}">
                        <div class="ps-3">
                            <h6 class="fw-bold mb-1">{{ $testimonial['name'] }}</h6>
                            <small>{{ $testimonial['profession'] }}</small>
                        </div>
                    </div>
                    <i class="fa fa-quote-right fa-3x text-primary position-absolute end-0 bottom-0 me-4 mb-n1"></i>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Testimonial End -->
