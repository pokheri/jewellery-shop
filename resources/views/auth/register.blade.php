<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account | Jewellery Store</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Lovers+Quarrel&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f9fafb;
        }

        .gold-gradient {
            background: linear-gradient(135deg, #d97706, #f59e0b);
        }

        .gold-gradient:hover {
            background: linear-gradient(135deg, #b45309, #d97706);
        }

        .gold-text {
            color: #b45309;
        }

        .card-shadow {
            box-shadow: 0 8px 30px -10px rgba(0, 0, 0, .1);
        }

        .heading-font {
            font-family: 'Courgette', cursive;
        }

        .subtext-font {
            font-family: 'Lovers Quarrel', cursive;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-5xl">
        <div class="bg-white rounded-2xl overflow-hidden card-shadow grid grid-cols-1 sm:grid-cols-2">

            <!-- LEFT PANEL (auto hidden on mobile) -->
            <div class="hidden sm:flex bg-gray-50 p-10 items-center justify-center text-center">
                <div>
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

                </div>
            </div>

            <!-- FORM -->
            <div class="p-8 sm:p-10">
                <div class="mb-8">
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900">
                        Get Started
                    </h3>
                    <p class="text-gray-600 mt-2 text-sm sm:text-base">
                        Fill in your details to create account
                    </p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" required maxlength="20" value="{{ old('name') }}"
                            placeholder="John Doe"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                            placeholder="john@example.com"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone" required value="{{ old('phone') }}"
                            placeholder="+1234567890"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required placeholder="••••••••"
                                class="w-full px-4 py-3 border rounded-lg pr-12 focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                            <button type="button" onclick="togglePassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-yellow-600">
                                👁
                            </button>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start">
                        <input type="checkbox" required class="h-4 w-4 mt-1 text-yellow-600 rounded">
                        <p class="ml-3 text-sm text-gray-600">
                            I agree to the
                            <a href="#" class="gold-text font-medium">Terms</a>
                            and
                            <a href="#" class="gold-text font-medium">Privacy Policy</a>
                        </p>
                    </div>

                    <x-auth.primary-btn>Create Account </x-auth.primary-btn>
                </form>

                <!-- Divider -->
                <x-auth.social-btn />

                <p class="mt-8 text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="gold-text font-medium ml-1">
                        Sign in
                    </a>
                </p>
            </div>
        </div>

        <p class="text-center text-xs text-gray-500 mt-6">
            © 2024 Jewellery Store. All rights reserved.
        </p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>
