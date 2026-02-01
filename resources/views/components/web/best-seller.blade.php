{{-- Best Selling Products Slider --}}
<x-ui.home-content-layout-container bgColor="gray-50">
    <x-slot name="title">Best Selling Products</x-slot>
    <x-slot name="subtitle">Most loved by our customers</x-slot>

    <div class="relative">
        {{-- Previous button --}}
        <x-ui.prev-next-btn id="prev-product" />

        {{-- Slider Container --}}
        <div class="w-full overflow-hidden px-0 sm:px-1">

            <div id="unified-slider" class="flex will-change-transform transition-transform duration-500 ease-in-out">
                <div class="product-item w-1/2 sm:w-1/3 md:w-1/3 lg:w-1/4 shrink-0 px-1.5 sm:px-2">
                    <div
                        class="bg-white rounded-lg sm:rounded-xl shadow-sm overflow-hidden group hover:shadow-md transition-all duration-300 border border-gray-100 h-full flex flex-col mx-0.5">
                        {{-- Product Image --}}
                        <div class="relative overflow-hidden shrink-0">
                            <img src="{{ asset('images/banners/banner1.webp') }}" alt="Gold Diamond Ring"
                                class="w-full h-36 sm:h-40 md:h-44 lg:h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-0 left-0 right-0 flex justify-between items-start p-2">
                                <x-ui.product-banner class="bg-amber-600" :bestSeller="true">BEST
                                    SELLER</x-ui.product-banner>
                                <x-icon.product-wish-icon />
                            </div>
                        </div>

                        {{-- Product Details --}}
                        <div class="p-2 sm:p-3 flex flex-col flex-grow">
                            <div class="text-[10px] sm:text-xs text-amber-600 font-medium mb-0.5">Gold Jewelry</div>
                            <h3
                                class="text-[11px] sm:text-xs font-semibold text-gray-900 mb-1 sm:mb-1.5 line-clamp-2 leading-tight hover:text-amber-700 transition-colors">
                                Classic Diamond Ring with Elegant Design
                            </h3>

                            <div class="flex items-center gap-0.5 mb-1.5 sm:mb-2">
                                <div class="flex">
                                    @for ($j = 0; $j < 5; $j++)
                                        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png"
                                            alt="Star" class="w-2.5 h-2.5 sm:w-3 sm:h-3">
                                    @endfor
                                </div>
                                <span class="text-[10px] sm:text-xs text-gray-500 ml-0.5">(48)</span>
                            </div>

                            <div
                                class="flex items-center justify-between mt-auto pt-2 sm:pt-3 border-t border-gray-100">
                                <div class="text-left min-w-0 flex-1">
                                    <div
                                        class="text-xs md:text-base font-bold text-gray-900 truncate text-[10px] sm:text-xs">
                                        ₹25,999</div>
                                    <div class="text-[9px] sm:text-xs text-gray-500 line-through truncate">₹31,999
                                    </div>
                                </div>
                                <x-ui.add-to-cart-btn />
                            </div>
                        </div>
                    </div>
                </div>
                @for ($i = 0; $i < 10; $i++)
                    <div class="product-item w-1/2 sm:w-1/3 md:w-1/3 lg:w-1/4 shrink-0 px-1.5 sm:px-2">
                        <div
                            class="bg-white rounded-lg sm:rounded-xl shadow-sm overflow-hidden group hover:shadow-md transition-all duration-300 border border-gray-100 h-full flex flex-col mx-0.5">
                            {{-- Product Image --}}
                            <div class="relative overflow-hidden shrink-0">
                                <img src="{{ asset('images/banners/earing.jpeg') }}" alt="Gold Diamond Ring"
                                    class="w-full h-36 sm:h-40 md:h-44 lg:h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-0 left-0 right-0 flex justify-between items-start p-2">
                                    <x-ui.product-banner class="bg-amber-600" :bestSeller="true">BEST
                                        SELLER</x-ui.product-banner>
                                    <x-icon.product-wish-icon />
                                </div>
                            </div>

                            {{-- Product Details --}}
                            <div class="p-2 sm:p-3 flex flex-col flex-grow">
                                <div class="text-[10px] sm:text-xs text-amber-600 font-medium mb-0.5">Gold Jewelry</div>
                                <h3
                                    class="text-[11px] sm:text-xs font-semibold text-gray-900 mb-1 sm:mb-1.5 line-clamp-2 leading-tight hover:text-amber-700 transition-colors">
                                    Classic Diamond Ring with Elegant Design
                                </h3>

                                <div class="flex items-center gap-0.5 mb-1.5 sm:mb-2">
                                    <div class="flex">
                                        @for ($j = 0; $j < 5; $j++)
                                            <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png"
                                                alt="Star" class="w-2.5 h-2.5 sm:w-3 sm:h-3">
                                        @endfor
                                    </div>
                                    <span class="text-[10px] sm:text-xs text-gray-500 ml-0.5">(48)</span>
                                </div>

                                <div
                                    class="flex items-center justify-between mt-auto pt-2 sm:pt-3 border-t border-gray-100">
                                    <div class="text-left min-w-0 flex-1">
                                        <div
                                            class="text-xs md:text-base font-bold text-gray-900 truncate text-[10px] sm:text-xs">
                                            ₹25,999</div>
                                        <div class="text-[9px] sm:text-xs text-gray-500 line-through truncate">₹31,999
                                        </div>
                                    </div>
                                    <x-ui.add-to-cart-btn />
                                </div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        {{-- Next button --}}
        <x-ui.prev-next-btn id="next-product" direction="next" />
    </div>
</x-ui.home-content-layout-container>

{{-- CSS --}}
<style>
    .product-item {
        flex-shrink: 0;
    }

    #unified-slider {
        display: flex;
        transition: transform 0.5s ease;
    }

    .overflow-hidden {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .overflow-hidden::-webkit-scrollbar {
        display: none;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

{{-- JS --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slider = document.getElementById('unified-slider');
        const prevBtn = document.getElementById('prev-product');
        const nextBtn = document.getElementById('next-product');
        const items = slider.querySelectorAll('.product-item');
        const totalItems = items.length;
        let currentIndex = 0;
        let slideTimer = null;
        const SLIDE_DELAY = 5000;

        function getItemWidth() {
            const style = getComputedStyle(items[0]);
            return items[0].getBoundingClientRect().width + parseFloat(style.marginLeft) + parseFloat(style
                .marginRight);
        }

        function updateSlider() {
            slider.style.transform = `translateX(${-currentIndex * getItemWidth()}px)`;
        }

        function silentJump(toIndex) {
            slider.style.transition = 'none';
            slider.style.transform = `translateX(${-toIndex * getItemWidth()}px)`;
            void slider.offsetWidth;
            slider.style.transition = 'transform 0.5s ease';
        }

        function goToSlide(toIndex) {
            const visibleCount = Math.floor(slider.parentElement.offsetWidth / getItemWidth());
            const maxIndex = totalItems - visibleCount;

            if (toIndex > maxIndex) {
                currentIndex = 0;
                silentJump(currentIndex);
            } else if (toIndex < 0) {
                currentIndex = maxIndex;
                silentJump(currentIndex);
            } else {
                currentIndex = toIndex;
            }
            updateSlider();
            resetSlideTimer();
        }

        function startSlideTimer() {
            stopSlideTimer();
            slideTimer = setTimeout(() => goToSlide(currentIndex + 1), SLIDE_DELAY);
        }

        function stopSlideTimer() {
            if (slideTimer) clearTimeout(slideTimer);
        }

        function resetSlideTimer() {
            stopSlideTimer();
            startSlideTimer();
        }

        // Buttons
        prevBtn.onclick = () => goToSlide(currentIndex - 1);
        nextBtn.onclick = () => goToSlide(currentIndex + 1);

        // Touch swipe
        let touchStartX = 0;
        slider.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
            stopSlideTimer();
        });
        slider.addEventListener('touchend', e => {
            const touchEndX = e.changedTouches[0].screenX;
            if (touchStartX - touchEndX > 50) goToSlide(currentIndex + 1);
            if (touchStartX - touchEndX < -50) goToSlide(currentIndex - 1);
            resetSlideTimer();
        });

        window.addEventListener('resize', updateSlider);

        updateSlider();
        startSlideTimer();
    });
</script>
