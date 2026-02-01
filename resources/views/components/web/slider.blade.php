{{-- Hero Slider Component --}}
<section class="py-6 md:py-8">
    <div class="mx-auto px-4 sm:px-6 md:px-4 lg:px-6 max-w-full lg:max-w-7xl">
        <div class="relative overflow-hidden rounded-2xl shadow-xl">

            {{-- Slider --}}
            <div id="hero-slider" class="flex transition-transform duration-1000 ease-in-out">

                {{-- Slide 1 --}}
                <div class="w-full flex-shrink-0">
                    <x-ui.slide href="#" imagePath="{{ asset('images/banners/banner1.webp') }}" />
                </div>

                {{-- Slide 2 --}}
                <div class="w-full flex-shrink-0">
                    <x-ui.slide href="#" imagePath="{{ asset('images/banners/banner2.webp') }}" />
                </div>

                {{-- Slide 3 --}}
                <div class="w-full flex-shrink-0">
                    <x-ui.slide href="#" imagePath="{{ asset('images/banners/lower.png') }}" />
                </div>
            </div>

            {{-- Dots --}}
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                <button class="dot w-3 h-3 rounded-full bg-white scale-100" data-index="0"></button>
                <button class="dot w-3 h-3 rounded-full bg-white/50 scale-100" data-index="1"></button>
                <button class="dot w-3 h-3 rounded-full bg-white/50 scale-100" data-index="2"></button>
            </div>

            {{-- Arrows --}}
            <button
                class="prev absolute left-4 top-1/2 -translate-y-1/2 bg-black/40 text-white w-10 h-10 rounded-full flex items-center justify-center z-20">‹</button>
            <button
                class="next absolute right-4 top-1/2 -translate-y-1/2 bg-black/40 text-white w-10 h-10 rounded-full flex items-center justify-center z-20">›</button>

        </div>
    </div>
</section>

{{-- INLINE STYLES --}}
<style>
    #hero-slider {
        display: flex;
        width: 100%;
    }

    #hero-slider>div {
        overflow: hidden;
        width: 100%;
    }

    .prev,
    .next {
        transition: none;
        /* no hover effect */
    }

    /* Active dot scaling */
    .dot.scale-110 {
        transform: scale(1.2);
    }
</style>

{{-- INLINE JAVASCRIPT --}}
<script>
    (function() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSlider);
        } else {
            setTimeout(initSlider, 100);
        }

        function initSlider() {
            const slider = document.getElementById('hero-slider');
            const dots = document.querySelectorAll('.dot');
            const prevBtn = document.querySelector('.prev');
            const nextBtn = document.querySelector('.next');

            let currentSlide = 0;
            const totalSlides = 3;
            const SLIDE_INTERVAL = 5000; // 5 seconds
            const TRANSITION_DURATION = 1000; // 1 second
            let autoSlideTimer = null;

            // Update slider position & dots
            function updateSlider() {
                const translateX = -(currentSlide * 100);
                slider.style.transition = `transform ${TRANSITION_DURATION}ms ease-in-out`;
                slider.style.transform = `translateX(${translateX}%)`;

                dots.forEach((dot, index) => {
                    dot.classList.toggle('bg-white', index === currentSlide);
                    dot.classList.toggle('bg-white/50', index !== currentSlide);
                    dot.classList.toggle('scale-110', index === currentSlide);
                });
            }

            // Silent jump for seamless infinite loop
            function silentJump(slideIndex) {
                slider.style.transition = 'none';
                slider.style.transform = `translateX(${-slideIndex * 100}%)`;
                void slider.offsetWidth; // force reflow
                slider.style.transition = `transform ${TRANSITION_DURATION}ms ease-in-out`;
            }

            function goToSlide(slideIndex) {
                if (slideIndex >= totalSlides) {
                    // Wrap to first slide silently
                    currentSlide = 0;
                    silentJump(currentSlide);
                } else if (slideIndex < 0) {
                    // Wrap to last slide silently
                    currentSlide = totalSlides - 1;
                    silentJump(currentSlide);
                } else {
                    currentSlide = slideIndex;
                }

                updateSlider();
                resetAutoSlide();
            }

            function nextSlide() {
                goToSlide(currentSlide + 1);
            }

            function prevSlide() {
                goToSlide(currentSlide - 1);
            }

            function startAutoSlide() {
                stopAutoSlide();
                autoSlideTimer = setInterval(nextSlide, SLIDE_INTERVAL);
            }

            function stopAutoSlide() {
                if (autoSlideTimer) clearInterval(autoSlideTimer);
            }

            function resetAutoSlide() {
                stopAutoSlide();
                startAutoSlide();
            }

            // Event listeners
            nextBtn.addEventListener('click', nextSlide);
            prevBtn.addEventListener('click', prevSlide);

            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    const index = parseInt(dot.getAttribute('data-index'));
                    goToSlide(index);
                });
            });

            slider.addEventListener('mouseenter', stopAutoSlide);
            slider.addEventListener('mouseleave', startAutoSlide);

            // Touch swipe
            let touchStartX = 0;
            slider.addEventListener('touchstart', e => {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoSlide();
            });
            slider.addEventListener('touchend', e => {
                const touchEndX = e.changedTouches[0].screenX;
                if (touchStartX - touchEndX > 50) nextSlide();
                if (touchStartX - touchEndX < -50) prevSlide();
                startAutoSlide();
            });

            // Initialize
            updateSlider();
            startAutoSlide();
        }
    })();
</script>
