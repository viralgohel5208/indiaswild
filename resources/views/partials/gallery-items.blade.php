@foreach($galleries as $value)
    <div class="gallery-item">
        <a href="{{ asset('uploads/gallery') }}/{{ $value->gallery_image }}" data-fancybox="gallery" data-caption="Wildlife Photography - India's Wild Community">
            <picture>
                <source srcset="{{ asset('uploads/gallery') }}/{{ $value->gallery_image }}" type="image/webp">
                <img src="{{ asset('uploads/gallery') }}/{{ $value->gallery_image }}" alt="Wildlife photography from India's Wild community" class="img-fluid" width="800" height="600" loading="lazy">
            </picture>
            <div class="gallery-overlay">
                <i class="fas fa-search-plus" aria-hidden="true"></i>
            </div>
        </a>
    </div>
@endforeach
