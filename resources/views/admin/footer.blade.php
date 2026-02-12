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
                    <h4 class="mb-sm-0">Footer</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Footer Content</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Footer Content</h4>
                    </div>
                    <div class="card-body">
                        <div class="live-preview">
                            <form id="roleDetails" method="POST" action="{{ route('admin.footer.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="main_logo" class="form-label">Main Logo(PNG/JPG)</label>
                                        <input type="file" class="form-control" name="main_logo" id="main_logo">
                                        @error('main_logo') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($footer->main_logo))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/footer') }}/{!! $footer->main_logo !!}">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="main_logo_webp" class="form-label">Main Logo(WEBP)</label>
                                        <input type="file" class="form-control" name="main_logo_webp" id="main_logo_webp">
                                        @error('main_logo_webp') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($footer->main_logo_webp))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/footer') }}/{!! $footer->main_logo_webp !!}">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="facebook_link" class="form-label">Facebook Link</label>
                                        <input type="type" class="form-control" name="facebook_link" id="facebook_link" required @if(!empty($footer->facebook_link)) value="{{ $footer->facebook_link }}" @endif>
                                        @error('facebook_link') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="instagram_link" class="form-label">Instagram Link</label>
                                        <input type="type" class="form-control" name="instagram_link" id="instagram_link" required @if(!empty($footer->instagram_link)) value="{{ $footer->instagram_link }}" @endif>
                                        @error('instagram_link') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="youtube_link" class="form-label">Youtube Link</label>
                                        <input type="type" class="form-control" name="youtube_link" id="youtube_link" required @if(!empty($footer->youtube_link)) value="{{ $footer->youtube_link }}" @endif>
                                        @error('youtube_link') <span class="text-danger">{{ $message }}</span> @enderror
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