@extends('admin.layouts.app')
@section('title', $pageTitle)
@section('styles')
<link rel="stylesheet" href="{{ asset('admin/css/sweetalert2.min.css') }}" />
<style>
    div#cke_notifications_area_main_description {
        display: none !important;
    }
    .disImage {
        background-color: #ddd;
        width: 180px;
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
                    <h4 class="mb-sm-0">Schedule Edit</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Schedule Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Schedule Edit</h4>
                    </div>
                    <div class="card-body">
                        <div class="live-preview">
                            <form id="roleDetails" method="POST" action="{{ route('admin.schedule.update', $data->id) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="main_heading" class="form-label">Schedule Heading</label>
                                        <input type="text" class="form-control" name="main_heading" id="main_heading" placeholder="Schedule Heading" @if(!empty($data->main_heading)) value="{{ $data->main_heading }}" @endif>
                                        @error('main_heading') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-xxl-6 col-md-6">
                                        <label for="schedule_tag" class="form-label">Schedule Tag</label>
                                        <input type="text" class="form-control" name="schedule_tag" id="schedule_tag" placeholder="Schedule Tag" @if(!empty($data->schedule_tag)) value="{{ $data->schedule_tag }}" @endif>
                                        @error('schedule_tag') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="choices-single-no-search" class="form-label">Schedule City</label>
                                        <select class="form-control" id="choices-single-no-search" name="schedule_city" data-choices data-choices-search-false data-choices-removeItem>
                                            @foreach($cities as $value)
                                                <option value="{{ $value->id }}" @if(!empty($data->schedule_city)){{$data->schedule_city == $value->id ? 'selected' : ''}}@endif>{{ $value->city_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('main_banner_image_webp') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-xxl-6 col-md-6">
                                        <label for="schedule_date" class="form-label">Schedule Date & Time</label>
                                        <input type="text" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="d-m-Y" data-enable-time="" readonly="readonly" name="schedule_date" placeholder="Schedule Date & Time" @if(!empty($data->schedule_date)) value="{{ $data->schedule_date }}" @endif>
                                        @error('schedule_date') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="duration" class="form-label">Schedule Duration</label>
                                        <input type="text" class="form-control" name="duration" id="duration" placeholder="Schedule Duration" @if(!empty($data->duration)) value="{{ $data->duration }}" @endif>
                                        @error('duration') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-xxl-6 col-md-6">
                                        <label for="cost" class="form-label">Schedule Cost</label>
                                        <input type="text" class="form-control" name="cost" id="cost" placeholder="Schedule Cost" @if(!empty($data->cost)) value="{{ $data->cost }}" @endif>
                                        @error('cost') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-6 col-md-6">
                                        <label for="meeting_point" class="form-label">Meeting Point</label>
                                        <input type="text" class="form-control" name="meeting_point" id="meeting_point" placeholder="Meeting Point" @if(!empty($data->meeting_point)) value="{{ $data->meeting_point }}" @endif>
                                        @error('meeting_point') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-xxl-6 col-md-6">
                                        <label for="choices-single-no-search" class="form-label">Status</label>
                                        <select class="form-control" id="choices-single-no-search" name="schedule_status" data-choices data-choices-search-false data-choices-removeItem>
                                            <option value="1" @if(!empty($data->schedule_status)){{$data->schedule_status == 1 ? 'selected' : ''}}@endif>Active</option>
                                            <option value="2" @if(!empty($data->schedule_status)){{$data->schedule_status == 2 ? 'selected' : ''}}@endif>In Active</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-4 col-md-4">
                                        <label for="list_image" class="form-label">Schedule List Image</label>
                                        <input type="file" class="form-control" name="list_image" id="list_image">
                                        <span>Recommended Image Size: 344 x 343</span>
                                        @error('list_image') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($data->list_image))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/schedule') }}/{!! $data->list_image !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-xxl-4 col-md-4">
                                        <label for="main_banner" class="form-label">Schedule Banner Image</label>
                                        <input type="file" class="form-control" name="main_banner" id="main_banner">
                                        <span>Recommended Image Size: 1200 x 681</span>
                                        @error('main_banner') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($data->main_banner))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/schedule') }}/{!! $data->main_banner !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-xxl-4 col-md-4">
                                        <label for="mobile_banner" class="form-label">Schedule Mobile Banner Image</label>
                                        <input type="file" class="form-control" name="mobile_banner" id="mobile_banner">
                                        <span>Recommended Image Size: 750 x 1334</span>
                                        @error('mobile_banner') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($data->mobile_banner))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/schedule') }}/{!! $data->mobile_banner !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="main_description" class="form-label">Main Description</label>
                                        <textarea name="main_description" class="form-control" id="main_description">@if(!empty($data->main_description)){{ $data->main_description }}@endif</textarea>
                                        @error('main_description') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="section_one_img" class="form-label">Section One Image</label>
                                        <input type="file" class="form-control" name="section_one_img" id="section_one_img">
                                        <span>Recommended Image Size: 1200 x 700</span>
                                        @error('section_one_img') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($data->section_one_img))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/schedule') }}/{!! $data->section_one_img !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="section_one_left_content" class="form-label">Section One Left Content</label>
                                        <textarea name="section_one_left_content" class="form-control" id="section_one_left_content" rows="5">@if(!empty($data->section_one_left_content)){{ $data->section_one_left_content }}@endif</textarea>
                                        @error('section_one_left_content') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="section_one_right_content" class="form-label">Section One Right Content</label>
                                        <textarea name="section_one_right_content" class="form-control" id="section_one_right_content" rows="5">@if(!empty($data->section_one_right_content)){{ $data->section_one_right_content }}@endif</textarea>
                                        @error('section_one_right_content') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="section_two_img" class="form-label">Section Two Image</label>
                                        <input type="file" class="form-control" name="section_two_img" id="section_two_img">
                                        <span>Recommended Image Size: 1200 x 700</span>
                                        @error('section_two_img') <span class="text-danger">{{ $message }}</span> @enderror
                                        @if(!empty($data->section_two_img))
                                            <div class="disImage">
                                                <img src="{{ asset('uploads/schedule') }}/{!! $data->section_two_img !!}" style="width: 150px;height: 150px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="section_two_content" class="form-label">Section Two Content</label>
                                        <textarea name="section_two_content" class="form-control" id="section_two_content" rows="5">@if(!empty($data->section_two_content)){{ $data->section_two_content }}@endif</textarea>
                                        @error('section_two_content') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row gy-4 mb-2">
                                    <div class="col-xxl-12 col-md-12">
                                        <label for="map_iframe" class="form-label">Map iFrame</label>
                                        <textarea name="map_iframe" class="form-control" id="map_iframe">@if(!empty($data->map_iframe)){{ $data->map_iframe }}@endif</textarea>
                                        @error('map_iframe') <span class="text-danger">{{ $message }}</span> @enderror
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
                                        <button type="submit" class="btn btn-primary">Update Record</button>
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
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace( 'main_description' );
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
@stop