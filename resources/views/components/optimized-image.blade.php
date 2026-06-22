@if($webpExists())
<picture>
    <source srcset="{{ asset($getWebpPath()) }}" type="image/webp" />
    <img src="{{ asset($src) }}" alt="{{ $alt }}" class="{{ $class }}" @if($lazy) loading="lazy" @endif />
</picture>
@else
<img src="{{ asset($src) }}" alt="{{ $alt }}" class="{{ $class }}" @if($lazy) loading="lazy" @endif />
@endif