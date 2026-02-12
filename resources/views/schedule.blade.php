@extends('layouts.app')
@section('title', $schedulePage->page_title ?? "India's Wild")
@section('meta_description', $schedulePage->meta_description ?? "India's Wild Wildlife Community")
@section('meta_keywords', $schedulePage->meta_tag ?? '')

@section('styles')
@stop

@section('content')
<section class="photowalks-section">
    <div class="container">
        @if(!empty($schedulePage->main_heading))
            <h1 class="schedule-title">{{ $schedulePage->main_heading }}</h1>
        @else
            <h1 class="schedule-title">Schedule</h1>
        @endif
        @if(!empty($schedules))
            <div class="row g-5" id="schedule-list">
                @foreach($schedules as $value)
                    @include('partials.schedule-card', ['value' => $value])
                @endforeach
            </div>

            @if($schedules->hasMorePages())
                <div class="text-center mt-4 btnLoadmore">
                    <button id="load-more-schedule" class="btn-submit" data-next-page="{{ $schedules->currentPage() + 1 }}"> Load More </button>
                </div>
            @endif
        @endif
    </div>
</section>
@stop

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
<script>
$(document).on('click', '#load-more-schedule', function () {
    let button = $(this);
    let page = button.data('next-page');
    $.ajax({
        url: "{{ route('schedule.loadMore') }}",
        type: "GET",
        data: { page: page },
        beforeSend: function () {
            button.text('Loading...');
        },
        success: function (response) {
            if (response.html.trim() === '') {
                button.remove();
                return;
            }
            $('#schedule-list').append(response.html);
            button.data('next-page', page + 1);
            button.text('Load More');
        }
    });
});
</script>
@stop