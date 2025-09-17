<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (Auth::check() && Auth::user()->user_type != 'staff')
                <div class="flex flex-row p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-signature')
                    </div>
                    @if (!empty(auth()->user()->profile->e_signature))
                        <img class="w-44 h-auto" src="{{ url('signature/' . basename(auth()->user()->profile->e_signature)) }}" alt="signature">
                    @else
                        <p class="w-44 h-auto">No Image Data</p>
                    @endif
                </div>
            @endif
        
            <div class="flex flex-row p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-image')
                </div>
                @if (!empty(auth()->user()->profile->profile_image))
                    <img class="w-44 h-auto" src="{{ url('profile-image/' . basename(auth()->user()->profile->profile_image)) }}" alt="Avatar">
                @else
                    <p class="w-44 h-auto">No Image Data</p>
                @endif
            </div>
        
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
