<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <div class="flex flex-row w-full min-w-md animate-slideFadeLeftIn">
        <div class="sideimage hidden sm:flex">
            <img class="w-56 h-full object-cover rounded-s-2xl" src="{{ url('logo/bg-img.png') }}" alt="dnscimg">
        </div>
        <form method="POST" action="{{ route('login') }}"
            class="px-6 py-4 bg-white shadow-md overflow-hidden rounded-sm sm:rounded-e-2xl">
            @csrf
            @if ($errors->has('status'))
                <div class="mb-4 p-3 text-sm text-yellow-700 bg-yellow-100 rounded-md text-wrap flex">
                    {{ $errors->first('status') }}
                </div>
            @endif
            @if (session('status'))
                <div class="mb-4 p-3 text-sm text-green-700 bg-green-100 rounded-md">
                    {!! session('status') !!}
                </div>
            @endif

            <img src="{{ url('logo/coloredlogo.png') }}" alt="Logo" class="h-16 w-auto">
            <x-input-label for="form" :value="__('Sign In')" class="font-medium text-green-700 tracking-wide text-xl" />

            <!-- Email Address -->
            <x-input-label for="email" :value="__('Email')" />
            <div class="flex">
                <span
                    class="inline-flex items-center px-3 sm:text-sm text-xs text-gray-900 bg-green-600 border rounded-e-0 border-green-300 border-e-0 rounded-s-md">
                    <svg class="w-5 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 13a8.949 8.949 0 0 1-4.951-1.488A3.987 3.987 0 0 1 9 13h2a3.987 3.987 0 0 1 3.951 3.512A8.949 8.949 0 0 1 10 18Z" />
                    </svg>
                </span>
                <x-text-input id="email"
                    class="rounded-none rounded-e-lg bg-gray-50 border text-gray-900 focus:ring-green-500 focus:border-green-500 block flex-1 min-w-0 w-full sm:text-sm text-xs border-green-300 p-2.5 "
                    type="email" name="email" :value="old('email')" required autofocus autocomplete="email"
                    placeholder="Enter your email" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />

            <!-- Password -->
            <x-input-label for="password" :value="__('Password')" class="mt-4" />
            <div class="flex">
                <span
                    class="inline-flex items-center px-3 sm:text-sm text-xs text-gray-900 bg-green-600 border rounded-e-0 border-green-300 border-e-0 rounded-s-md">
                    <svg class="w-5 h-5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M8 10V7a4 4 0 1 1 8 0v3h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h1Zm2-3a2 2 0 1 1 4 0v3h-4V7Zm2 6a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0v-3a1 1 0 0 1 1-1Z"
                            clip-rule="evenodd" />
                    </svg>
                </span>
                <div class="relative w-full">
                    <x-text-input id="password"
                    class="rounded-none rounded-e-lg bg-gray-50 border text-gray-900 focus:ring-green-500 focus:border-green-500 block flex-1 min-w-0 w-full sm:text-sm text-xs border-green-300 p-2.5 "
                    type="password" name="password" required autocomplete="current-password"
                    placeholder="Enter your password"/>
                    <button type="button"
                        data-hs-toggle-password='{
                                "target": ["#password"]
                              }'
                        class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-none focus:text-green-600">
                        <svg class="shrink-0 size-3.5" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path class="hs-password-active:hidden"
                                d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                            <path class="hs-password-active:hidden"
                                d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                            <line class="hs-password-active:hidden" x1="2" x2="22" y1="2"
                                y2="22"></line>
                            <path class="hidden hs-password-active:block"
                                d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z">
                            </path>
                            <circle class="hidden hs-password-active:block" cx="12" cy="12" r="3">
                            </circle>
                        </svg>
                    </button>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            <!-- Remember Me -->
            <div class="flex flex-row justify-end mt-4 gap-5">
                @if (Route::has('password.request'))
                    <a class="underline text-xs text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <x-primary-button class="w-full mt-3">
                {{ __('Login to your account') }}
            </x-primary-button>
            @if (Route::has('register'))
            <div class="flex justify-center text-sm mt-3 gap-2">
                Not registered? <a href="{{ route('register') }}" class="text-green-700 hover:underline">Create a
                    requester account</a>
            </div>
            @endif
        </form>
    </div>
</x-guest-layout>
