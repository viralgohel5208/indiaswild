@extends('admin.layouts.app')
@section('title', $pageTitle)
@section('styles')
<link rel="stylesheet" href="{{ asset('admin/css/sweetalert2.min.css') }}" />
<style>
    div#cke_notifications_area_main_description {
        display: none !important;
    }
</style>
@stop

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">City Edit</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">City Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Edit City</h4>
                    </div>
                    <div class="card-body">
                        <div class="live-preview">
                            <form id="roleDetails" method="POST" action="{{ route('admin.city.update', $data->id) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="city_name" class="form-label">City Name</label>
                                        <input type="text" class="form-control" name="city_name" id="city_name" placeholder="City Name" @if(!empty($data->city_name)) value="{{ $data->city_name }}" @endif>
                                        @error('city_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-xxl-6 col-md-6">
                                        <label for="choices-single-no-search" class="form-label">Status</label>
                                        <select class="form-control" id="choices-single-no-search" name="status" data-choices data-choices-search-false data-choices-removeItem required>
                                            <option value="1" @if(!empty($data->status)){{$data->status == 1 ? 'selected' : ''}}@endif>Active</option>
                                            <option value="2" @if(!empty($data->status)){{$data->status == 2 ? 'selected' : ''}}@endif>In Active</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Update City</button>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
@stop