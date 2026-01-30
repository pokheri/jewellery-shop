{{-- Contain slider slide content  --}}

@props(['href' => '#', 'imagePath' => '#'])

<div class="w-full shrink-0 h-75 sm:h-87.5 md:h-100 lg:h-125 xl:h-137.5 relative">
    <div class="absolute inset-0 overflow-hidden">
        <a href="{{ $href }}">
            <img src="{{ $imagePath }}" class="w-full h-full object-fill min-w-full min-h-full" alt="Diamond Jewelry">
        </a>
    </div>
    <div class="absolute inset-0 bg-linear-to-t from-black/40"></div>
</div>
