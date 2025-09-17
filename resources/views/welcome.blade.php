<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="font-sans text-gray-900 antialiased selection:bg-nav-normal selection:text-white">

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0  bg-custom-gradient">
        <div>
            @if (Route::has('login'))
                @auth
                    <div class="p-2 rounded-md h-full bg-white flex flex-col justify-center gap-2 max-w-md w-full">
                        <div class="flex justify-center items-center mt-2">
                            <img src="{{ url('logo/coloredlogo.png') }}" alt="Logo" class="h-20 w-auto">
                        </div>
                        <div class="flex flex-col px-8 pt-2 pb-4 gap-4">
                            <p class="text-wrap text-base text-gray-700 font-medium leading-tight text-center">
                                It looks like you are already logged in, as <span class="font-bold text-green-700">{{ (auth()->user()->profile)->fname }} {{ (auth()->user()->profile)->lname }}</span>. 
                                Do you want to log out and switch accounts, or continue using the current account?
                            </p>                            
                            <div class="flex flex-row justify-center gap-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button href="{{ route('logout') }}"
                                        class="inline-flex items-center px-4 py-2 bg-red-100 border border-red-300 rounded-md font-semibold text-xs text-red-700 uppercase tracking-widest shadow-sm hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                                        onclick="event.preventDefault();
                                                            this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </button>
                                </form>
                                <a href="{{ url('/dashboard') }}"
                                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                    {{ __('Continue') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    @include('auth.login')
                @endauth
            @endif
        </div>
    </div>
</body>

</html>
