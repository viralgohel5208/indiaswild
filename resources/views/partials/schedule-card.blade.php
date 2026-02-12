<div class="col-12 col-sm-6 col-md-4">
    <a class="photowalk-card" href="{{ route('schedule.single', $value->slug) }}">
        <div class="img-wrap position-relative">
            @if(!empty($value->list_image))
                <picture>
                    <source srcset="{{ asset('uploads/schedule') }}/{{ $value->list_image }}" type="image/webp" />
                    <img src="{{ asset('uploads/schedule') }}/{{ $value->list_image }}" alt="{{ $value->main_heading }}" width="344" height="343" loading="lazy"/>
                </picture>
            @else
                <picture>
                    <source srcset="{{ asset('frontend/images/home-image-01.webp') }}" type="image/webp" />
                    <img src="{{ asset('frontend/images/home-image-01.jpg') }}" alt="Vashi Creek" width="344" height="343" loading="lazy"/>
                </picture>
            @endif
        </div>
        <h3 class="card-title">{{ $value->main_heading }}</h3>
        <div class="card-details">
            <div class="time-info">
                @if(!empty($value->schedule_tag))
                    <div>
                        <picture>
                            <source srcset="{{ asset('frontend/images/icon-clock.webp') }}" type="image/webp" />
                            <img src="{{ asset('frontend/images/icon-clock.png') }}" alt="Event time" width="24" height="24" />
                        </picture>
                        <span>{{ date('H:i A', strtotime($value->schedule_date)) }}</span>
                    </div>
                @endif
                @if(!empty($value->duration))
                    <div>
                        <picture>
                            <source srcset="{{ asset('frontend/images/icon-timer.webp') }}" type="image/webp" />
                            <img src="{{ asset('frontend/images/icon-timer.png') }}" alt="Duration" width="24" height="24" />
                        </picture>
                        <span>{{ $value->duration }} Hours</span>
                    </div>
                @endif
                @if(!empty($value->schedule_date))
                    <div>
                        <picture>
                            <source srcset="{{ asset('frontend/images/icon-calendar.webp') }}" type="image/webp" />
                            <img src="{{ asset('frontend/images/icon-calendar.png') }}" alt="Event date" width="24" height="24"/>
                        </picture>
                        <span>{{ date('jS M, l', strtotime($value->schedule_date)) }}</span>
                    </div>
                @endif
            </div>
            @if(!empty($value->schedule_tag))
                <div class="tag">
                    <i class="fa-solid fa-tag me-2" aria-hidden="true"></i>
                    <span>{{ $value->schedule_tag }}</span>
                </div>
            @endif
        </div>
        <div class="card-footer-bar">
            @if(!empty($value->cost))
                <span>{{ $value->cost }}</span>
            @endif
            @if(!empty($value->schedule_city))
                <span class="location">{{ $value->city->city_name }}</span>
            @endif
        </div>
    </a>
</div>