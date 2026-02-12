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
                    <h4 class="mb-sm-0">Gallery Page Content</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Gallery Page Content</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Gallery Page Content</h4>
                    </div>
                    <div class="card-body">
                        <div class="live-preview">
                            <form id="roleDetails" method="POST" action="{{ route('admin.gallery-page-content.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="main_heading" class="form-label">Page Heading</label>
                                        <input type="text" class="form-control" name="main_heading" id="main_heading" @if(!empty($data->main_heading)) value="{{$data->main_heading}}" @endif>
                                        @error('main_heading') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-xxl-12 col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" name="description" id="description">@if(!empty($data->description)){{$data->description}}@endif</textarea>
                                        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <h4 style="border-bottom: 1px solid #ddd;padding-bottom: 10px;margin-top: 25px;margin-bottom: 20px;">SEO Section</h4>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="page_title" class="form-label">Page Title</label>
                                        <input type="text" class="form-control" name="page_title" id="page_title" @if(!empty($data->page_title)) value="{{$data->page_title}}" @endif>
                                        @error('page_title') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-xxl-6 col-md-6">
                                        <label for="meta_tag" class="form-label">Meta Tag</label>
                                        <input type="text" class="form-control" name="meta_tag" id="meta_tag" @if(!empty($data->meta_tag)) value="{{$data->meta_tag}}" @endif>
                                        @error('meta_tag') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-xxl-12 col-md-12">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea class="form-control" name="meta_description" id="meta_description">@if(!empty($data->meta_description)){{$data->meta_description}}@endif</textarea>
                                        @error('meta_description') <span class="text-danger">{{ $message }}</span> @enderror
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