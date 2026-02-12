@extends('layouts.app')
@section('title', $schedule->page_title ?? "India's Wild")
@section('meta_description', $schedule->meta_description ?? "India's Wild Wildlife Community")
@section('meta_keywords', $schedule->meta_tag ?? '')

@section('styles')
@stop

@section('content')
<section class="photowalk-description-section">
    <div class="photowalk-hero-image">
        @if(!empty($schedule->main_banner))
            <picture class="d-none d-md-block">
                <source srcset="{{ asset('uploads/schedule') }}/{{ $schedule->main_banner }}" type="image/webp" />
                <img src="{{ asset('uploads/schedule') }}/{{ $schedule->main_banner }}" alt="{{ $schedule->main_heading }}" class="img-fluid" width="1199" height="681"/>
            </picture>
        @else
            <picture class="d-none d-md-block">
                <source srcset="{{ asset('frontend/images/main-banner-02.webp') }}" type="image/webp" />
                <img src="{{ asset('frontend/images/main-banner-02.jpg') }}" alt="Photowalk Hero" class="img-fluid" width="1199" height="681"/>
            </picture>
        @endif
        @if(!empty($schedule->mobile_banner))
            <picture class="d-block d-md-none">
                <source srcset="{{ asset('uploads/schedule') }}/{{ $schedule->mobile_banner }}" type="image/webp" />
                <img src="{{ asset('uploads/schedule') }}/{{ $schedule->mobile_banner }}" alt="{{ $schedule->main_heading }}" class="img-fluid" width="750" height="1334"/>
            </picture>
        @else
            <picture class="d-block d-md-none">
                <source srcset="{{ asset('frontend/images/mobile-banner.jpg') }}" type="image/webp" />
                <img src="{{ asset('frontend/images/mobile-banner.jpg') }}" alt="Photowalk Hero" class="img-fluid" width="750" height="1334"/>
            </picture>
        @endif
    </div>
    <div class="container">
        <h1 class="photowalk-description-title">{{ $schedule->main_heading }}</h1>
        <div class="row">
            <div class="col-12 col-lg-4">
                <div class="photowalk-details-card">
                    @if(!empty($schedule->schedule_date))
                        <div class="detail-item">
                            <div class="detail-icon">
                                <picture>
                                    <source srcset="{{ asset('frontend/images/icon-calendar.webp') }}" type="image/webp" />
                                    <img src="{{ asset('frontend/images/icon-calendar.png') }}" alt="Date" width="24" height="24" />
                                </picture>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Date :</span>
                                <span class="detail-value">{{ date('jS M, l', strtotime($schedule->schedule_date)) }}</span>
                            </div>
                        </div>
                    @endif

                    @if(!empty($schedule->schedule_date))
                        <div class="detail-item">
                            <div class="detail-icon">
                                <picture>
                                    <source srcset="{{ asset('frontend/images/icon-clock.webp') }}" type="image/webp" />
                                    <img src="{{ asset('frontend/images/icon-clock.png') }}" alt="Time" width="24" height="24" />
                                </picture>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Time :</span>
                                <span class="detail-value">{{ date('H:i', strtotime($schedule->schedule_date)) }} hrs</span>
                            </div>
                        </div>
                    @endif

                    @if(!empty($schedule->duration))
                        <div class="detail-item">
                            <div class="detail-icon">
                                <picture>
                                    <source srcset="{{ asset('frontend/images/icon-timer.webp') }}" type="image/webp" />
                                    <img src="{{ asset('frontend/images/icon-timer.png') }}" alt="Duration" width="24" height="24" />
                                </picture>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Duration :</span>
                                <span class="detail-value">{{ $schedule->duration }} hrs</span>
                            </div>
                        </div>
                    @endif

                    @if(!empty($schedule->meeting_point))
                        <div class="detail-item">
                            <div class="detail-icon">
                                <picture>
                                    <source srcset="{{ asset('frontend/images/icon-point.webp') }}" type="image/webp" />
                                    <img src="{{ asset('frontend/images/icon-point.png') }}" alt="Meeting point" width="24" height="24" />
                                </picture>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Meeting Point :</span>
                                <span class="detail-value">{{ $schedule->meeting_point }}</span>
                            </div>
                        </div>
                    @endif

                    @if(!empty($schedule->cost))
                        <div class="detail-item">
                            <div class="detail-icon">
                                <picture>
                                    <source srcset="{{ asset('frontend/images/icon-inr.webp') }}" type="image/webp" />
                                    <img src="{{ asset('frontend/images/icon-inr.png') }}" alt="Cost" width="24" height="24" />
                                </picture>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Cost :</span>
                                <span class="detail-value">{{ $schedule->cost }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @if(!empty($schedule->main_description))
                <div class="col-12 col-lg-8">
                    <div class="photowalk-description-content">
                        {!! $schedule->main_description !!}
                    </div>
                </div>
            @endif
        </div>
    </div>
    @if(!empty($schedule->section_one_img))
        <div class="photowalk-hero-image">
            <picture>
                <source srcset="{{ asset('uploads/schedule') }}/{{ $schedule->section_one_img }}" type="image/webp" />
                <img src="{{ asset('uploads/schedule') }}/{{ $schedule->section_one_img }}" alt="{{ $schedule->main_heading }}" class="img-fluid" width="1920" height="1080"/>
            </picture>
        </div>
    @endif
    <div class="container py-5">
        <div class="row">
            @if(!empty($schedule->section_one_left_content))
                <div class="col-12 col-lg-6">
                    <div class="photowalk-description-content">
                        <p>{!! $schedule->section_one_left_content !!}</p>
                    </div>
                </div>
            @endif
            @if(!empty($schedule->section_one_right_content))
                <div class="col-12 col-lg-6">
                    <div class="photowalk-description-content">
                        <p>{!! $schedule->section_one_right_content !!}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
    @if(!empty($schedule->section_two_img))
        <div class="photowalk-hero-image">
            <picture>
                <source srcset="{{ asset('uploads/schedule') }}/{{ $schedule->section_two_img }}" type="image/webp" />
                <img src="{{ asset('uploads/schedule') }}/{{ $schedule->section_two_img }}" alt="{{ $schedule->main_heading }}" class="img-fluid" width="1920" height="1080" />
            </picture>
        </div>
    @endif
    @if(!empty($schedule->section_two_content))
        <div class="container py-5">
            <div class="photowalk-description-content">
                <p>{!! $schedule->section_two_content !!}</p>
            </div>
        </div>
    @endif
    @if(!empty($schedule->map_iframe))
        <div class="container pb-5">
            <iframe
                src="{!! $schedule->map_iframe !!}" width="100%" height="698" style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>
    @endif
</section>

<!-- Contact section -->
<section class="register-section">
    <div class="container">
        <h2 class="contact-title">Register</h2>
        <div class="row g-5">
            <div class="col-12 col-lg-6">
                <div class="contact-form-wrapper">
                    <form class="contact-form" id="registerForm">
                        <input type="hidden" name="scheduleID" value="{{ $schedule->id }}">
                        <div class="form-group">
                            <label for="register-name">Full Name</label>
                            <input type="text" id="register-name" name="full_name" class="form-control" placeholder="Full Name" required />
                        </div>
                        <div class="form-group">
                            <label for="register-mobile">Mobile</label>
                            <input type="tel" id="register-mobile" name="mobile" class="form-control" placeholder="Mobile" required />
                        </div>
                        <div class="form-group">
                            <label for="register-email">Email Id</label>
                            <input type="email" id="register-email" name="email" class="form-control" placeholder="E Mail Id" required />
                        </div>
                        <div class="form-group">
                            <label for="photowalk-city">Photowalk City</label>
                            <input type="text" id="photowalk-city" name="photowalk_city" class="form-control" placeholder="Photowalk City" required />
                        </div>
                        <div class="form-group text-end">
                            <button type="submit" class="btn-submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <p>We provide Fujifjilm Camera Gears for free to use during the photowalk.</p>
                <p>Just bring your SD Card and take your photo back</p>
                <div class="text-end">
                    <img src="{{ asset('frontend/images/main-logo.png') }}" alt="India's wild" class="img-fluid" />
                </div>
            </div>
        </div>
    </div>
</section>
@stop

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#registerForm').on('submit', function(e) {
    e.preventDefault();

    $('.loading-state').css('display', 'flex', 'important');
    $('.btn-submit').prop('disabled', true);

    $.ajax({
        url: "{{ route('schedule.register') }}",
        type: "POST",
        data: $(this).serialize(),
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $('.loading-state').css('display', 'none', 'important');
            $('.btn-submit').prop('disabled', false);
            Swal.fire({
                icon: 'success',
                title: 'Submitted!',
                text: response.message,
            });
            $('#registerForm')[0].reset();
        },
        error: function(xhr) {
            $('.loading-state').css('display', 'none', 'important');
            $('.btn-submit').prop('disabled', false);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: xhr.responseJSON.message ?? 'Something went wrong',
            });
        }
    });
});
</script>
@stop