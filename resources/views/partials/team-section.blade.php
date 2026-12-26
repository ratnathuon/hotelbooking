@php
    $allMembers = [
        ['image' => 'theme/img/team-1.jpg', 'name' => 'Ethan Hunt', 'designation' => 'General Manager', 'delay' => '0.1s'],
        ['image' => 'theme/img/team-2.jpg', 'name' => 'Liam Carter', 'designation' => 'Head Concierge', 'delay' => '0.3s'],
        ['image' => 'theme/img/team-3.jpg', 'name' => 'Noah Bennett', 'designation' => 'Executive Chef', 'delay' => '0.5s'],
        ['image' => 'theme/img/team-4.jpg', 'name' => 'Oliver Brooks', 'designation' => 'Operations Lead', 'delay' => '0.7s'],
        ['image' => 'theme/img/team-2.jpg', 'name' => 'Lucas Hayes', 'designation' => 'Front Desk Manager', 'delay' => '0.1s'],
        ['image' => 'theme/img/team-3.jpg', 'name' => 'Mason Reed', 'designation' => 'Spa Director', 'delay' => '0.3s'],
        ['image' => 'theme/img/team-4.jpg', 'name' => 'Henry Price', 'designation' => 'Events Coordinator', 'delay' => '0.5s'],
        ['image' => 'theme/img/team-1.jpg', 'name' => 'Julian Ward', 'designation' => 'Guest Relations', 'delay' => '0.7s'],
    ];
    $members = array_slice($allMembers, 0, $limit ?? 4);
@endphp

<!-- Team Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Our Team</h6>
            <h1 class="mb-5">Explore Our <span class="text-primary text-uppercase">Staffs</span></h1>
        </div>
        <div class="row g-4">
            @foreach ($members as $member)
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="{{ $member['delay'] }}">
                    <div class="rounded shadow overflow-hidden">
                        <div class="position-relative">
                            <img class="img-fluid" src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}">
                            <div class="position-absolute start-50 top-100 translate-middle d-flex align-items-center">
                                <a class="btn btn-square btn-primary mx-1" href="#!"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href="#!"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href="#!"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4 mt-3">
                            <h5 class="fw-bold mb-0">{{ $member['name'] }}</h5>
                            <small>{{ $member['designation'] }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Team End -->
