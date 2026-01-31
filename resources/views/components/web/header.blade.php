<header class="fixed top-0 left-0 w-full z-50 bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Desktop Layout -->
        <div class="hidden lg:flex items-center justify-between py-4">
            <!-- Logo -->
            <div class="flex-[1_0_auto] flex justify-start">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-r from-amber-400 to-yellow-500 flex items-center justify-center shadow-lg">
                        <i class="fas fa-gem text-white text-lg"></i>
                    </div>
                    <span class="ml-3 text-2xl luxury-font font-bold text-gray-800">Royal<span
                            class="text-amber-600">Gold</span></span>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex-[2_0_auto] flex justify-center">
                <nav class="flex space-x-4 xl:space-x-8">
                    <x-ui.nav-link href="#">Home</x-ui.nav-link>
                    <x-ui.nav-link href="#">Rings</x-ui.nav-link>
                    <x-ui.nav-link href="#">Necklaces</x-ui.nav-link>
                    <x-ui.nav-link href="#">Earrings</x-ui.nav-link>
                    <x-ui.nav-link href="#">Bracelets</x-ui.nav-link>
                </nav>
            </div>

            <!-- Actions -->
            <div class="flex-[1_0_auto] flex justify-end">
                <div class="flex items-center space-x-6">
                    <!-- Search with Suggestions -->
                    <div class="relative search-container">
                        <div
                            class="flex items-center bg-gray-100 rounded-full px-4 py-2 transition-smooth focus-within:bg-white focus-within:ring-2 focus-within:ring-amber-300">
                            <i class="fas fa-search text-gray-500"></i>
                            <input type="text" id="desktop-search-input" placeholder="Search jewelry..."
                                class="ml-2 bg-transparent border-none focus:outline-none focus:ring-0 w-32 xl:w-48">
                        </div>

                        <!-- Search Suggestions Dropdown -->
                        <div id="desktop-search-suggestions"
                            class="absolute top-full right-0 mt-2 bg-white rounded-lg shadow-xl z-50 overflow-hidden min-w-72 hidden fade-in">
                            <div class="p-4 border-b">
                                <p class="text-sm text-gray-600 mb-2">Popular Searches:</p>
                                <div class="flex flex-wrap gap-2">
                                    <a href="#"
                                        class="text-sm bg-gray-100 hover:bg-amber-50 text-gray-700 hover:text-amber-600 px-3 py-1 rounded-full transition-smooth">Gold
                                        Rings</a>
                                    <a href="#"
                                        class="text-sm bg-gray-100 hover:bg-amber-50 text-gray-700 hover:text-amber-600 px-3 py-1 rounded-full transition-smooth">Diamond
                                        Earrings</a>
                                    <a href="#"
                                        class="text-sm bg-gray-100 hover:bg-amber-50 text-gray-700 hover:text-amber-600 px-3 py-1 rounded-full transition-smooth">Wedding
                                        Necklaces</a>
                                </div>
                            </div>
                            <div class="p-2 max-h-60 overflow-y-auto">
                                <a href="#"
                                    class="flex items-center p-2 hover:bg-gray-50 rounded transition-smooth">
                                    <i class="fas fa-ring text-amber-600 mr-3"></i>
                                    <div>
                                        <p class="font-medium text-gray-800">Solitaire Diamond Ring</p>
                                        <p class="text-sm text-gray-600">₹24,999</p>
                                    </div>
                                </a>
                                <a href="#"
                                    class="flex items-center p-2 hover:bg-gray-50 rounded transition-smooth">
                                    <i class="fas fa-gem text-amber-600 mr-3"></i>
                                    <div>
                                        <p class="font-medium text-gray-800">Gold Pendant Set</p>
                                        <p class="text-sm text-gray-600">₹18,499</p>
                                    </div>
                                </a>
                                <a href="#"
                                    class="flex items-center p-2 hover:bg-gray-50 rounded transition-smooth">
                                    <i class="fas fa-star text-amber-600 mr-3"></i>
                                    <div>
                                        <p class="font-medium text-gray-800">Pearl Earrings</p>
                                        <p class="text-sm text-gray-600">₹12,999</p>
                                    </div>
                                </a>
                                <a href="#"
                                    class="flex items-center p-2 hover:bg-gray-50 rounded transition-smooth">
                                    <i class="fas fa-circle text-amber-600 mr-3"></i>
                                    <div>
                                        <p class="font-medium text-gray-800">Gold Bracelet</p>
                                        <p class="text-sm text-gray-600">₹15,499</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Wishlist -->
                    <a href="#" class="text-gray-700 hover:text-amber-600 transition-smooth">
                        <x-icon.heart />
                    </a>

                    <!-- Cart -->
                    <a href="#" class="text-gray-700 hover:text-amber-600 relative transition-smooth">
                        <x-icon.bag />
                        <span
                            class="absolute -top-2 -right-2 bg-amber-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                    </a>

                    <!-- User with Auth Dropdown -->
                    <div class="relative">
                        <button id="user-account-btn" class="text-gray-700 hover:text-amber-600 transition-smooth">
                            <x-icon.user />
                        </button>

                        <!-- Auth Dropdown Card -->
                        <div id="auth-dropdown"
                            class="absolute top-full right-0 mt-2 bg-white rounded-lg shadow-xl z-50 w-80 hidden fade-in">
                            <div class="p-5 border-b bg-liear-to-r from-amber-50 to-gray-50">
                                <h3 class="text-lg font-bold text-gray-800">Welcome to RoyalGold</h3>
                                <p class="text-sm text-gray-600 mt-1">Sign in to access personalized features</p>
                            </div>
                            <div class="p-5">
                                <div class="space-y-3">
                                    <a href="{{ route('login') }}"
                                        class="block w-full bg-amber-600 hover:bg-amber-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-smooth">
                                        Login to Account
                                    </a>
                                    <a href="{{ route('register') }}"
                                        class="block w-full border border-amber-600 text-amber-600 hover:bg-amber-50 font-medium py-3 px-4 rounded-lg text-center transition-smooth">
                                        Create New Account
                                    </a>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <p class="text-xs text-gray-500 text-center">
                                        By continuing, you agree to our
                                        <a href="#" class="text-amber-600 hover:underline">Terms</a>
                                        and
                                        <a href="#" class="text-amber-600 hover:underline">Privacy Policy</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Layout -->
        <div class="lg:hidden flex items-center justify-between py-4">
            <button id="mobile-menu-btn" class="text-gray-700 hover:text-amber-600 transition-smooth">
                <x-icon.menu />
            </button>

            <div class="flex items-center">
                <div
                    class="w-10 h-10 rounded-full bg-liear-to-r from-amber-400 to-yellow-500 flex items-center justify-center shadow-lg">
                    <i class="fas fa-gem text-white text-lg"></i>
                </div>
                <span class="ml-3 text-2xl luxury-font font-bold text-gray-800">Royal<span
                        class="text-amber-600">Gold</span></span>
            </div>

            <div class="flex items-center space-x-4">
                <button id="mobile-search-btn" class="text-gray-700 hover:text-amber-600">
                    <x-icon.search />
                </button>
                <a href="#" class="text-gray-700 hover:text-amber-600 transition-smooth">
                    <x-icon.heart />
                </a>
                <a href="#" class="text-gray-700 hover:text-amber-600 relative transition-smooth">
                    <x-icon.bag />
                    <span
                        class="absolute -top-2 -right-2 bg-amber-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                </a>
            </div>
        </div>

        <!-- Mobile Search -->
        <div id="mobile-search-bar" class="lg:hidden hidden py-3 border-t border-gray-100">
            <div class="relative">
                <div
                    class="flex items-center bg-gray-100 rounded-full px-4 py-3 focus-within:bg-white focus-within:ring-2 focus-within:ring-amber-300">
                    <i class="fas fa-search text-gray-500"></i>
                    <input type="text" id="mobile-search-input" placeholder="Search for rings, necklaces..."
                        class="ml-2 bg-transparent border-none focus:outline-none focus:ring-0 w-full">
                    <button id="mobile-search-close" class="ml-2 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Mobile Search Suggestions -->
                <div id="mobile-search-suggestions"
                    class="absolute top-full left-0 right-0 mt-2 bg-white rounded-lg shadow-xl z-50 overflow-hidden hidden fade-in">
                    <div class="p-4 border-b">
                        <p class="text-sm text-gray-600 mb-2">Popular Searches:</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="#"
                                class="text-sm bg-gray-100 hover:bg-amber-50 text-gray-700 hover:text-amber-600 px-3 py-1 rounded-full transition-smooth">Gold
                                Rings</a>
                            <a href="#"
                                class="text-sm bg-gray-100 hover:bg-amber-50 text-gray-700 hover:text-amber-600 px-3 py-1 rounded-full transition-smooth">Diamond
                                Earrings</a>
                            <a href="#"
                                class="text-sm bg-gray-100 hover:bg-amber-50 text-gray-700 hover:text-amber-600 px-3 py-1 rounded-full transition-smooth">Wedding
                                Necklaces</a>
                        </div>
                    </div>
                    <div class="p-2 max-h-60 overflow-y-auto">
                        <a href="#" class="flex items-center p-2 hover:bg-gray-50 rounded transition-smooth">
                            <i class="fas fa-ring text-amber-600 mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-800">Solitaire Diamond Ring</p>
                                <p class="text-sm text-gray-600">₹24,999</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center p-2 hover:bg-gray-50 rounded transition-smooth">
                            <i class="fas fa-gem text-amber-600 mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-800">Gold Pendant Set</p>
                                <p class="text-sm text-gray-600">₹18,499</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="lg:hidden fixed inset-0 z-50 hidden">
        <!-- Overlay -->
        <div id="menu-overlay" class="absolute inset-0 bg-black/40"></div>

        <!-- Menu -->
        <div class="absolute left-0 top-0 w-72 h-screen bg-white shadow-xl flex flex-col">
            <!-- Header -->
            <div class="flex-linear-0 flex items-center justify-between p-4 border-b">
                <div class="flex items-center">
                    <div
                        class="w-8 h-8 rounded-full bg-liear-to-r from-amber-400 to-yellow-500 flex items-center justify-center">
                        <i class="fas fa-gem text-white text-sm"></i>
                    </div>
                    <span class="ml-2 text-xl luxury-font font-bold">Menu</span>
                </div>
                <button id="close-menu-btn" class="text-gray-700 hover:text-amber-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-4 space-y-2">
                    <x-icon.menu.menuIcon href="#" type="home">Home</x-icon.menu.menuIcon>
                    <x-icon.menu.menuIcon href="#" type="ring">Rings</x-icon.menu.menuIcon>
                    <x-icon.menu.menuIcon href="#" type="gem">Necklaces</x-icon.menu.menuIcon>
                    <x-icon.menu.menuIcon href="#" type="star">Earrings</x-icon.menu.menuIcon>
                    <x-icon.menu.menuIcon href="#" type="circle">Bracelets</x-icon.menu.menuIcon>
                    <x-icon.menu.menuIcon href="#" type="user">My Account</x-icon.menu.menuIcon>
                    <x-icon.menu.menuIcon href="#" type="heart">Wishlist</x-icon.menu.menuIcon>

                    <a href="#"
                        class="flex items-center text-gray-700 hover:text-amber-600 py-3 px-4 rounded-lg hover:bg-gray-50 transition-smooth">
                        <x-icon.menu.bag-bg class="w-5 mr-3" />
                        <span class="font-medium">Cart (3)</span>
                    </a>
                </div>

                <!-- Auth Section -->
                <div class="p-4 mt-4 border-t">
                    @auth
                        <!-- Logged In -->
                        <div class="flex items-center mb-4">
                            <div
                                class="w-10 h-10 rounded-full bg-liear-to-r from-amber-400 to-yellow-500 flex items-center justify-center">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div class="ml-3">
                                <p class="font-bold text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-600">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-3 px-4 rounded-lg transition-smooth">
                                Logout
                            </button>
                        </form>
                    @else
                        <!-- Not Logged In -->
                        <div class="mb-4">
                            <h3 class="font-bold text-gray-800 text-lg">Join RoyalGold</h3>
                            <p class="text-sm text-gray-600 mt-1">Access exclusive offers & benefits</p>
                        </div>
                        <div class="space-y-3">
                            <a href="{{ route('login') }}"
                                class="block w-full bg-amber-600 hover:bg-amber-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-smooth">
                                Login
                            </a>
                            <a href="{{ route('register') }}"
                                class="block w-full border border-amber-600 text-amber-600 hover:bg-amber-50 font-medium py-3 px-4 rounded-lg text-center transition-smooth">
                                Sign Up
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

@push('scripts')
    <script>
        // Mobile Menu
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMenuBtn = document.getElementById('close-menu-btn');
        const menuOverlay = document.getElementById('menu-overlay');

        function toggleMobileMenu(show) {
            if (show) {
                mobileMenu.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                document.body.style.position = 'fixed';
            } else {
                mobileMenu.classList.add('hidden');
                document.body.style.overflow = '';
                document.body.style.position = '';
            }
        }

        mobileMenuBtn.addEventListener('click', () => toggleMobileMenu(true));
        closeMenuBtn.addEventListener('click', () => toggleMobileMenu(false));
        menuOverlay.addEventListener('click', () => toggleMobileMenu(false));

        // Desktop Auth Dropdown
        const userAccountBtn = document.getElementById('user-account-btn');
        const authDropdown = document.getElementById('auth-dropdown');

        if (userAccountBtn && authDropdown) {
            userAccountBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                authDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!userAccountBtn.contains(e.target) && !authDropdown.contains(e.target)) {
                    authDropdown.classList.add('hidden');
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !authDropdown.classList.contains('hidden')) {
                    authDropdown.classList.add('hidden');
                }
            });
        }

        // Mobile Search
        const mobileSearchBtn = document.getElementById('mobile-search-btn');
        const mobileSearchBar = document.getElementById('mobile-search-bar');
        const mobileSearchClose = document.getElementById('mobile-search-close');
        const mobileSearchInput = document.getElementById('mobile-search-input');
        const mobileSearchSuggestions = document.getElementById('mobile-search-suggestions');

        // Show search bar when clicking search icon
        mobileSearchBtn.addEventListener('click', () => {
            mobileSearchBar.classList.remove('hidden');
            // DO NOT focus automatically - let user click the input
        });

        // Close search bar when clicking X button
        mobileSearchClose.addEventListener('click', () => {
            mobileSearchBar.classList.add('hidden');
            mobileSearchInput.value = '';
            hideSuggestions(mobileSearchSuggestions);
        });

        // Search Suggestions Functionality
        const desktopSearchInput = document.getElementById('desktop-search-input');
        const desktopSearchSuggestions = document.getElementById('desktop-search-suggestions');

        function showSuggestions(suggestions) {
            if (suggestions) suggestions.classList.remove('hidden');
        }

        function hideSuggestions(suggestions) {
            if (suggestions) setTimeout(() => suggestions.classList.add('hidden'), 200);
        }

        // Desktop search events - Show suggestions only when input is focused/typed in
        if (desktopSearchInput) {
            desktopSearchInput.addEventListener('focus', () => showSuggestions(desktopSearchSuggestions));
            desktopSearchInput.addEventListener('blur', () => hideSuggestions(desktopSearchSuggestions));
            desktopSearchInput.addEventListener('input', (e) => {
                if (e.target.value.trim() !== '') {
                    showSuggestions(desktopSearchSuggestions);
                } else {
                    hideSuggestions(desktopSearchSuggestions);
                }
            });
        }

        // Mobile search events - Show suggestions ONLY when input is focused/typed in
        if (mobileSearchInput) {
            mobileSearchInput.addEventListener('focus', () => showSuggestions(mobileSearchSuggestions));
            mobileSearchInput.addEventListener('blur', () => hideSuggestions(mobileSearchSuggestions));
            mobileSearchInput.addEventListener('input', (e) => {
                if (e.target.value.trim() !== '') {
                    showSuggestions(mobileSearchSuggestions);
                } else {
                    hideSuggestions(mobileSearchSuggestions);
                }
            });
        }

        // Close search suggestions when clicking outside
        document.addEventListener('click', function(event) {
            const isDesktopSearch = desktopSearchInput && desktopSearchInput.contains(event.target);
            const isMobileSearch = mobileSearchInput && mobileSearchInput.contains(event.target);
            const isDesktopSuggestions = desktopSearchSuggestions && desktopSearchSuggestions.contains(event
                .target);
            const isMobileSuggestions = mobileSearchSuggestions && mobileSearchSuggestions.contains(event.target);

            if (!isDesktopSearch && !isDesktopSuggestions) {
                hideSuggestions(desktopSearchSuggestions);
            }

            if (!isMobileSearch && !isMobileSuggestions) {
                hideSuggestions(mobileSearchSuggestions);
            }
        });

        // Escape key to close everything
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (mobileSearchBar && !mobileSearchBar.classList.contains('hidden')) {
                    mobileSearchBar.classList.add('hidden');
                    mobileSearchInput.value = '';
                    hideSuggestions(mobileSearchSuggestions);
                }
                if (authDropdown && !authDropdown.classList.contains('hidden')) {
                    authDropdown.classList.add('hidden');
                }
            }
        });
    </script>
@endpush
