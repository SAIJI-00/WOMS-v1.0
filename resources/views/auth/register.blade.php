<x-guest-layout>
    <form id="uploadForm" method="POST" action="{{ route('register') }}"
        class="text-xs px-6 py-4 bg-white shadow-md overflow-hidden rounded-sm sm:rounded-e-2xl max-w-lg w-full animate-slideFadeLeftIn"
        enctype="multipart/form-data">
        @csrf

        <div>
            <div id="img1" class="w-full py-2">
                <img class="w-fit h-14" src="{{ url('logo/coloredlogo.png') }}" alt="womslogo">
            </div>
        </div>
        <h1 class="md:text-2xl text-base font-semibold text-green-800 tracking-wide col-span-2 uppercase">Register
            Requester
            Account</h1>
        
        <x-register-account />

        <div class="flex items-center px-4 py-2 text-sm text-red-800 rounded-lg bg-red-50 my-2" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                fill="currentColor" viewBox="0 0 20 20">
                <path
                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
            </svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-bold">Reminder</span><br>
                The account will become accessible once approved by the admin, and
                the system will notify the requester upon approval.
            </div>
        </div>

        <div class="flex mt-2 justify-end items-center">
            <a href="{{ route('login') }}"
                class="text-base text-gray-700 hover:underline hover:text-green-800">{{ __('Already registered?') }}</a>
            <div class="flex flex-row justify-end items-center">
                <x-primary-button class="ms-4">
                    {{ __('Register') }}
                </x-primary-button>
            </div>

        </div>
    </form>
</x-guest-layout>
