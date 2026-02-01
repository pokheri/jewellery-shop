@props(['is_login' => false])

<div class="hidden sm:flex bg-gray-50 p-10 items-center justify-center text-center">
    <div>
        @if ($is_login)
            <h1 class="text-4xl mb-6 heading-font">
                Sign In to Your<br>
                <span class="gold-text">Jewellery</span><br>
                World
            </h1>

            <p class="text-gray-700 text-4xl leading-tight subtext-font">
                Access your wishlist,<br>
                orders & exclusive<br>
                collections.
            </p>
        @else
            <h1 class="text-4xl mb-6 heading-font">
                Create Your<br>
                <span class="gold-text">Jewellery</span><br>
                Account
            </h1>

            <p class="text-gray-700 text-4xl leading-tight subtext-font">
                Save favourites, track orders,<br>
                and enjoy a seamless<br>
                shopping experience.
            </p>
        @endif


    </div>
</div>
