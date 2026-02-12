@extends('admin.layouts.app')
@section('title', $pageTitle)
@section('styles')
<style>
    .disImage {
        background-color: #ddd;
        width: 200px;
        text-align: center;
        padding: 10px;
        margin: 7px;
    }
</style>
@stop

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Home Page Banner</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Home Page Banner</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Home Page Banner</h4>
                    </div>
                    <div class="card-body">
                        <div class="live-preview">
                            <form id="roleDetails" method="POST" action="{{ route('admin.homePageBanner.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="main_banner_image" class="form-label">Main Banner(PNG/JPG)</label>
                                        <input type="file" class="form-control" name="main_banner_image" id="main_banner_image">
                                        @error('main_banner_image') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($homePageBanner->main_banner_image))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/homePageBanner') }}/{!! $homePageBanner->main_banner_image !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-xxl-6 col-md-6">
                                        <label for="main_banner_image_webp" class="form-label">Main Banner(Webp)</label>
                                        <input type="file" class="form-control" name="main_banner_image_webp" id="main_banner_image_webp">
                                        @error('main_banner_image_webp') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($homePageBanner->main_banner_image_webp))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/homePageBanner') }}/{!! $homePageBanner->main_banner_image_webp !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="mobile_banner_image" class="form-label">Mobile Banner(PNG/JPG)</label>
                                        <input type="file" class="form-control" name="mobile_banner_image" id="mobile_banner_image">
                                        @error('mobile_banner_image') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($homePageBanner->mobile_banner_image))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/homePageBanner') }}/{!! $homePageBanner->mobile_banner_image !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-xxl-6 col-md-6">
                                        <label for="mobile_banner_image_webp" class="form-label">Mobile Banner(Webp)</label>
                                        <input type="file" class="form-control" name="mobile_banner_image_webp" id="mobile_banner_image_webp">
                                        @error('mobile_banner_image_webp') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($homePageBanner->mobile_banner_image_webp))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/homePageBanner') }}/{!! $homePageBanner->mobile_banner_image_webp !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Save Record</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="{{ asset('admin/js/dashboard-crm.init.js') }}"></script>
@stop