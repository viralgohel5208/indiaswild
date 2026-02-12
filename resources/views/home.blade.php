@extends('layouts.app')
@section('title', $homePageContent->page_title ?? "India's Wild")
@section('meta_description', $homePageContent->meta_description ?? "India's Wild Wildlife Community")
@section('meta_keywords', $homePageContent->meta_tag ?? '')

@section('styles')
<style type="text/css">
	label.error {
	    color: red;
	    padding-top: 5px;
	}
	.product-image:before {
	    content: "";
	    display: block;
	    position: absolute;
	    top: 0;
	    left: 0;
	    width: 100%;
	    height: 100%;
	    background-color: rgba(0, 0, 0, 0.5);
	}
</style>
@stop

@section('content')
<section class="hero-section">
    <picture class="d-none d-md-block">
        @if(!empty($homePageBanner->main_banner_image) && !empty($homePageBanner->main_banner_image_webp))
            <source srcset="{{ asset('uploads/homePageBanner') }}/{{ $homePageBanner->main_banner_image_webp }}" type="image/webp">
            <img src="{{ asset('uploads/homePageBanner') }}/{{ $homePageBanner->main_banner_image }}" alt="Hero Image" width="1200" height="681" fetchpriority="high">
        @else
            <source srcset="{{ asset('frontend/images/main-banner.webp') }}" type="image/webp">
            <img src="{{ asset('frontend/images/main-banner.jpg') }}" alt="Hero Image" width="1200" height="681" fetchpriority="high">
        @endif
    </picture>
    <picture class="d-block d-md-none">
        @if(!empty($homePageBanner->mobile_banner_image) && !empty($homePageBanner->mobile_banner_image_webp))
            <source srcset="{{ asset('uploads/homePageBanner') }}/{{ $homePageBanner->mobile_banner_image_webp }}" type="image/webp">
            <img src="{{ asset('uploads/homePageBanner') }}/{{ $homePageBanner->mobile_banner_image }}" alt="Hero Image" width="750" height="1334" fetchpriority="high">
        @else
            <source srcset="{{ asset('frontend/images/mobile-banner.webp') }}" type="image/webp">
            <img src="{{ asset('frontend/images/mobile-banner.jpg') }}" alt="Hero Image" width="750" height="1334" fetchpriority="high">
        @endif
    </picture>
</section>

<section class="photowalks-section">
    <div class="container">
        <h1 class="photowalks-section-title text-end">Upcoming Photowalks</h1>
        @if(!empty($schedules))
            <div class="row g-5">
                @foreach($schedules as $value)
                    @include('partials.schedule-card', ['value' => $value])
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="video-banner-section">
    <div class="container">
        <div class="video-banner-placeholder position-relative">
            <span class="position-absolute top-50 start-50 translate-middle">Video Banner</span>
        </div>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="about-content">
                    <p>India's wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country's rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country. </p>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="about-content">
                    <p>Through their stunning photographs, they bring forth the beauty and importance of India's wildlife, while also raising awareness about the need to protect and conserve these precious creatures and their habitats. India's wild is not just a group of individuals with a common interest, but a dedicated community working towards promoting the appreciation and conservation of Indian wildlife.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@stop