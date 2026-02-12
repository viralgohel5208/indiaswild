@extends('layouts.app')
@section('title', $data->page_title ?? "India's Wild")
@section('meta_description', $data->meta_description ?? "India's Wild Wildlife Community")
@section('meta_keywords', $data->meta_tag ?? '')

@section('styles')
<style>
    .form-loader {
        position: fixed;
        inset: 0;
        background: rgba(255, 255, 255, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
</style>
@stop

@section('content')
<div id="formLoader" class="form-loader d-none">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<section class="contact-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="contact-form-wrapper">
                    <h1 class="contact-title">Contact Us</h1>
                    <form class="contact-form" id="contactForm">
                        <div class="form-group">
                            <label for="contact-name" class="visually-hidden">Full Name</label>
                            <input type="text" id="contact-name" name="full_name" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-mobile" class="visually-hidden">Mobile</label>
                            <input type="tel" id="contact-mobile" name="mobile_number" class="form-control" placeholder="Mobile" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-email" class="visually-hidden">Email Id</label>
                            <input type="email" id="contact-email" name="email" class="form-control" placeholder="E Mail Id" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-message" class="visually-hidden">Message</label>
                            <textarea id="contact-message" name="message" class="form-control" rows="5" placeholder="Message" required></textarea>
                        </div>
                        <div class="form-group text-end">
                            <button type="submit" class="btn-submit">Submit</button>
                        </div>
                    </form>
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
$('#contactForm').on('submit', function(e) {
    e.preventDefault();

    $('.loading-state').css('display', 'flex', 'important');
    $('.btn-submit').prop('disabled', true);

    $.ajax({
        url: "{{ route('contact-inquiry.store') }}",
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
            $('#contactForm')[0].reset();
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