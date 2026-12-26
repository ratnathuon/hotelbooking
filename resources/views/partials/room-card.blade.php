<div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ $delay ?? '0.1s' }}">
    <div class="room-item shadow rounded overflow-hidden">
        <div class="position-relative">
            <img class="img-fluid" src="{{ asset($thumbnail) }}" alt="{{ $name }}">
            <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-4">${{ $price }}/Night</small>
        </div>
        <div class="p-4 mt-2">
            <div class="d-flex justify-content-between mb-3">
                <h5 class="mb-0">{{ $name }}</h5>
                <div class="ps-2">
                    @for ($i = 0; $i < ($star ?? 5); $i++)
                        <small class="fa fa-star text-primary"></small>
                    @endfor
                </div>
            </div>
            <div class="d-flex mb-3">
                @if (!empty($accessories) && is_array($accessories))
                    @foreach ($accessories as $label => $value)
                        <small class="{{ !$loop->last ? 'border-end me-3 pe-3' : '' }}">
                            <i class="fa fa-check text-primary me-2"></i>{{ $value ? "{$label}: {$value}" : $label }}
                        </small>
                    @endforeach
                @else
                    <small class="border-end me-3 pe-3"><i class="fa fa-bed text-primary me-2"></i>3 Bed</small>
                    <small class="border-end me-3 pe-3"><i class="fa fa-bath text-primary me-2"></i>2 Bath</small>
                    <small><i class="fa fa-wifi text-primary me-2"></i>Wifi</small>
                @endif
            </div>
            <p class="text-body mb-3">{{ $description }}</p>
            <div class="d-flex justify-content-between">
                <a class="btn btn-sm btn-primary rounded py-2 px-4" href="{{ route('pages.room_index') }}">View Detail</a>
                <a class="btn btn-sm btn-dark rounded py-2 px-4" href="{{ route('pages.booking', ['room' => $name]) }}">Book Now</a>
            </div>
        </div>
    </div>
</div>
