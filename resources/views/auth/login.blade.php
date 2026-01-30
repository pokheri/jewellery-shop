<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Jewellery Store</title>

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

            <!-- LEFT SECTION (hidden on mobile automatically) -->
            <div class="hidden sm:flex bg-gray-50 p-10 items-center justify-center text-center">
                <div>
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
                </div>
            </div>

            <!-- RIGHT SECTION -->
            <div class="p-8 sm:p-10">
                <div class="mb-8">
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900">
                        Welcome Back
                    </h3>
                    <p class="text-gray-600 mt-2 text-sm sm:text-base">
                        Sign in to continue your journey
                    </p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email / Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email or Phone
                        </label>
                        <input type="text" name="login" required value="{{ old('login') }}"
                            placeholder="email@example.com or +1234567890"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <label class="text-sm font-medium text-gray-700">
                                Password
                            </label>
                            <a href="#" class="text-xs gold-text hover:underline">
                                Forgot password?
                            </a>
                        </div>

                        <div class="relative">
                            <input type="password" id="password" name="password" required placeholder="••••••••"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                            <button type="button" onclick="togglePassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-yellow-600">
                                👁
                            </button>
                        </div>
                    </div>

                    <!-- Remember -->
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" class="h-4 w-4 text-yellow-600 rounded">
                        <label class="ml-2 text-sm text-gray-700">Keep me signed in</label>
                    </div>

                    <x-auth.primary-btn>Sign In </x-auth.primary-btn>
                </form>

                <x-auth.social-btn />

                <p class="mt-8 text-center text-sm text-gray-600">
                    Don’t have an account?
                    <a href="{{ route('register') }}" class="gold-text font-medium ml-1">
                        Create account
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
