@extends('layouts.app')
@section('title', $data->page_title ?? "India's Wild")
@section('meta_description', $data->meta_description ?? "India's Wild Wildlife Community")
@section('meta_keywords', $data->meta_tag ?? '')


@section('styles')
@stop

@section('content')
<section class="gallery-section">
    <div class="container">
        @if(!empty($data->main_heading))
            <h1 class="gallery-title">{!! $data->main_heading !!}</h1>
        @endif
        @if(!empty($data->description))
            <p class="gallery-intro">{!! $data->description !!}</p>
        @endif
        
        @if(!empty($galleries))
            <div class="gallery-grid" id="galleryGrid">
                @include('partials.gallery-items', ['galleries' => $galleries])
            </div>
        @endif

        @if($galleries->hasMorePages())
            <div class="btnLoadmore text-center mt-4">
                <button id="loadMoreBtn" class="btn-submit" data-next-page="{{ $galleries->currentPage() + 1 }}">Load More</button>
            </div>
        @endif

    </div>
</section>
@stop

@section('script')
<script>
$(document).on('click', '#loadMoreBtn', function () {
    let button = $(this);
    let page = button.data('next-page');
    $.ajax({
        url: "{{ route('gallery') }}",
        type: "GET",
        data: { page: page },
        beforeSend: function () {
            button.text('Loading...');
        },
        success: function (response) {
            if (response.trim() === '') {
                button.hide();
                return;
            }
            $('#galleryGrid').append(response);
            button.data('next-page', page + 1);
            button.text('Load More');
        },
        error: function () {
            button.text('Load More');
            alert('Something went wrong!');
        }
    });
});
</script>
@stop