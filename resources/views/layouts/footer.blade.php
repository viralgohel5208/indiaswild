<div class="footer-divider footer-divider-yellow"></div>
<footer class="footer-main">
    <picture class="footerimage">
        <source srcset="{{ asset('frontend/images/home-image-05.webp') }}" type="image/webp">
        <img src="{{ asset('frontend/images/home-image-05.jpg') }}" alt="Footer Image" width="1199" height="681" loading="lazy">
    </picture>
    <div class="container footer-content">
        <div class="row justify-content-between">
            <div class="col-12 col-md-6 mb-4 mb-md-0 text-center text-md-start">
                <a class="footer-logo" href="{{ route('home') }}">
                    <picture>
                        @if(!empty($footerData->main_logo) && !empty($footerData->main_logo_webp))
                            <source srcset="{{ asset('uploads/footer') }}/{{ $footerData->main_logo_webp }}" type="image/webp">
                            <img src="{{ asset('uploads/footer') }}/{{ $footerData->main_logo }}" alt="India's wild" width="115" height="109" loading="lazy">
                        @else
                            <source srcset="{{ asset('frontend/images/main-logo.webp') }}" type="image/webp">
                            <img src="{{ asset('frontend/images/main-logo.png') }}" alt="India's wild" width="115" height="109" loading="lazy">
                        @endif
                    </picture>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3 text-center text-md-start">
                <div class="social-section">
                    <h4>Follow us Social</h4>
                    <div class="social-icons-footer justify-content-center justify-content-md-start">
                        @if(!empty($footerData->facebook_link))
                            <a href="{{ $footerData->facebook_link }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                        @else
                            <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                        @endif

                        @if(!empty($footerData->instagram_link))
                            <a href="{{ $footerData->instagram_link }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        @else
                            <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        @endif

                        @if(!empty($footerData->youtube_link))
                            <a href="{{ $footerData->youtube_link }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                        @else
                            <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Follow us on YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                        @endif
                    </div>
                </div>
                <div class="newsletter-section">
                    <h4>Newsletter</h4>
                    <form class="newsletter-form" id="newsletterForm">
                        <label for="newsletter-name" class="visually-hidden">First Name</label>
                        <input type="text" id="newsletter-name" name="full_name" placeholder="First Name" required>
                        <label for="newsletter-email" class="visually-hidden">Email address</label>
                        <input type="email" id="newsletter-email" name="email" placeholder="Email address" required>
                        <button type="submit" class="btn-subscribe">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="copyright">
            © <?php echo date('Y'); ?> INDIA'S WILD. ALL RIGHTS RESERVED.   
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#newsletterForm').on('submit', function(e) {
    e.preventDefault();

    $('.loading-state').css('display', 'flex', 'important');
    $('.btn-subscribe').prop('disabled', true);
    $.ajax({
        url: "{{ route('newsletter.store') }}",
        type: "POST",
        data: $(this).serialize(),
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $('.loading-state').css('display', 'none', 'important');
            $('.btn-subscribe').prop('disabled', false);
            Swal.fire({
                icon: 'success',
                text: response.message,
            });
            $('#newsletterForm')[0].reset();
        },
        error: function(xhr) {
            $('.loading-state').css('display', 'none', 'important');
            $('.btn-subscribe').prop('disabled', false);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: xhr.responseJSON.message ?? 'Something went wrong',
            });
        }
    });
});
</script>