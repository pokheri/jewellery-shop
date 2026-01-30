@props(['prev' => false])

{{-- slider button left and right  --}}
<button
    class="
        {{ $prev ? 'prev left-4' : 'next right-4' }}
        absolute top-1/2 -translate-y-1/2
        bg-black/40 hover:bg-black/60
        text-white w-10 h-10 rounded-full
        flex items-center justify-center
        z-20
    ">
    {{ $prev ? '‹' : '›' }}
</button>
