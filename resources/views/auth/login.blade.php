<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2">
    <style>
    @keyframes loading {
        from {
            width: 0%;
        }
        to {
            width: 100%;
        }
    }
</style>
</head>

<!-- Loading Overlay -->
<div
    id="loadingOverlay"
    class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center"
>
    <div class="bg-white px-8 py-6 rounded-3xl shadow-xl flex flex-col items-center gap-4">
        <svg class="animate-spin h-8 w-8 text-purple-600" viewBox="0 0 24 24" fill="none">
            <circle
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
                class="opacity-25">
            </circle>

            <path
                fill="currentColor"
                class="opacity-75"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
            </path>
        </svg>

        <p class="text-gray-700 font-medium">
            Logging in...
        </p>
    </div>
</div>

<body class="h-full bg-gray-500">

    <div id="mainContent" class="hidden">
    
        <div class="min-h-screen flex items-center justify-center px-6">

        <!-- Login Card -->
            <div class="w-full max-w-md bg-gray-800 rounded-3xl shadow-lg border border-gray-500 p-8">

                <!-- Logo / Header -->
                <div class="text-center mb-8">

                    <h2 class="mt-5 text-3xl font-bold text-gray-300">
                        Welcome Back
                    </h2>

                    <p class="text-gray-400 mt-2">
                        Sign in to continue to your dashboard
                    </p>
                </div>

                <!-- Form -->
                <form action="{{ route('action.login') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-600 mb-2">
                            Email Address
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            required
                            autocomplete="email"
                            placeholder="Enter your email"
                            class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700"
                        />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-sm font-medium text-gray-600">
                                Password
                            </label>
                        </div>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700"
                        />
                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full py-3 rounded-2xl bg-gradient-to-r from-blue-500 to-blue-300 text-white font-semibold shadow-md hover:scale-[1.02] transition duration-200">
                        Sign In
                    </button>
                </form>

            </div>
        </div>
    </div>

        <script>
            window.addEventListener('load', function () {
                const loader = document.getElementById('pageLoader');
                const content = document.getElementById('mainContent');

                setTimeout(() => {
                    loader.style.opacity = '0';
                    loader.style.transition = 'all 0.5s ease';

                    setTimeout(() => {
                        loader.classList.add('hidden');
                        content.classList.remove('hidden');
                    }, 500);

                }, 2200);
            });
        </script>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form');
            const loading = document.getElementById('loadingOverlay');

            form.addEventListener('submit', function () {
                loading.classList.remove('hidden');
            });
        });
    </script>

</body>

    <!-- Payroll Loader -->
    <div
        id="pageLoader"
        class="fixed inset-0 bg-gradient-to-br from-gray-800 to-gray-500 flex items-center justify-center"
    >
        <div class="text-center">

            <p class="mt-2 text-gray-400 text-sm">
                Please Wait...
            </p>

            <!-- Progress Bar -->
            <div class="w-64 h-2 bg-gray-200 rounded-full mt-8 overflow-hidden mx-auto">
                <div id="loadingBar"
                     class="h-full bg-gradient-to-r from-blue-500 to-blue-300 rounded-full animate-[loading_2s_ease-in-out_forwards]">
                </div>
            </div>

            <!-- Animated dots -->
            <div class="flex justify-center gap-2 mt-5">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-bounce"></span>
                <span class="w-2 h-2 bg-blue-400 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                <span class="w-2 h-2 bg-blue-300 rounded-full animate-bounce [animation-delay:0.4s]"></span>
            </div>
        </div>
    </div>
</html>