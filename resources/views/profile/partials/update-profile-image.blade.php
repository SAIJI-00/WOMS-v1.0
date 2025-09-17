<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Image') }}
        </h2>
        <p class="text-sm text-red-700 bg-red-100 p-2 rounded-sm">
            <span class="font-bold">Note:</span> After entering new details in the field, you must click the save button to update the information.
        </p>    
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile image.") }}
        </p>
    </header>

    <form method="POST" action="{{ route('profile.image.update') }}" enctype="multipart/form-data"
        class="mt-6 space-y-6 grid grid-cols-1 sm:grid-cols-2 gap-x-2">
        @csrf
        @method('patch')
        <div>
            <input type="file" name="profile_image" accept=".png, jpeg, jpg" required>
            <x-input-error class="mt-2" :messages="$errors->get('profile_image')" />
        </div>
        <div class="flex sm:col-span-2 col-span-1">
            <x-primary-button>
                {{ __('Save') }}
            </x-primary-button>
            @if (session('status') === 'profile-image-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
                    class="text-base text-green-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

</section>
