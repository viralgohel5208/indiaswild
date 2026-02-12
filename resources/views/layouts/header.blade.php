<header class="header-main">
    <div class="container">
        <div class="row justify-content-end justify-content-md-between align-items-center">
            <div class="col-4 col-md-4 text-center text-md-start">
                <a href="{{ route('home') }}" class="logo">
                    <picture>
                        @if(!empty($headerData->main_logo) && !empty($headerData->main_logo_webp))
                            <source srcset="{{ asset('uploads/header') }}/{{ $headerData->main_logo_webp }}" type="image/webp">
                            <img src="{{ asset('uploads/header') }}/{{ $headerData->main_logo }}" alt="India's wild" width="115" height="109">
                        @else
                            <source srcset="{{ asset('frontend/images/main-logo.webp') }}" type="image/webp">
                            <img src="{{ asset('frontend/images/main-logo.png') }}" alt="India's wild" width="115" height="109">
                        @endif
                    </picture>
                </a>
            </div>
            <div class="col-4 col-md text-end text-md-end">
                <button class="mobile-menu-toggle d-md-none" type="button" aria-label="Toggle navigation">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>
                <div class="header-right">
                    <div class="social-icons">
                        @if(!empty($headerData->facebook_link))
                            <a href="{{ $headerData->facebook_link }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook"><i class="fa-brands fa-square-facebook" aria-hidden="true"></i></a>
                        @else
                            <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook"><i class="fa-brands fa-square-facebook" aria-hidden="true"></i></a>
                        @endif

                        @if(!empty($headerData->instagram_link))
                            <a href="{{ $headerData->instagram_link }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        @else
                            <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        @endif

                        @if(!empty($headerData->youtube_link))
                            <a href="{{ $headerData->youtube_link }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                        @else
                            <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Follow us on YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                        @endif
                    </div>
                    <div class="nav-links">
                        <a href="{{ route('home') }}" class="logo d-md-none">
                            <picture>
                                @if(!empty($headerData->main_logo) && !empty($headerData->main_logo_webp))
                                    <source srcset="{{ asset('uploads/header') }}/{{ $headerData->main_logo_webp }}" type="image/webp">
                                    <img src="{{ asset('uploads/header') }}/{{ $headerData->main_logo }}" alt="India's wild" class="img-fluid" width="200" height="60">
                                @else
                                    <source srcset="{{ asset('frontend/images/main-logo.webp') }}" type="image/webp">
                                    <img src="{{ asset('frontend/images/main-logo.png') }}" alt="India's wild" class="img-fluid" width="200" height="60">
                                @endif
                            </picture>
                        </a>
                        <a href="{{ route('home') }}">home</a>
                        <a href="{{ route('schedule') }}">schedule</a>
                        <a href="{{ route('gallery') }}">gallery</a>
                        <a href="{{ route('contact-us') }}">contact us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>