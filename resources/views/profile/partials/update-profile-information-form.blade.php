<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>
        <p class="text-sm text-red-700 bg-red-100 p-2 rounded-sm">
            <span class="font-bold">Note:</span> After entering new details in the field, you must click the save button to update the information.
        </p>    
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}"
        class="mt-6 space-y-6 grid grid-cols-1 sm:grid-cols-2 gap-x-2">
        @csrf
        @method('patch')

        <div>
            <div class="flex flex-row gap-x-1">
                <x-input-label for="fname" :value="__('First Name')" />
                <span class="text-red-600">*</span>
            </div>
            <x-text-input id="fname" name="fname" type="text" class="mt-1 block w-full" :value="old('fname', $user->profile->fname)"
                required autocomplete="First Name" />
            <x-input-error class="mt-2" :messages="$errors->get('fname')" />
        </div>
        <div>
            <x-input-label for="midname" :value="__('Middle Name')" />
            <x-text-input id="midname" name="midname" type="text" class="mt-2 block w-full" :value="old('midname', $user->profile->midname)"
                autocomplete="Middle Name" />
            <x-input-error class="mt-2" :messages="$errors->get('midname')" />
        </div>
        <div>
            <div class="flex flex-row gap-x-1">
                <x-input-label for="lname" :value="__('Last Name')" />
                <span class="text-red-600">*</span>
            </div>
            <x-text-input id="lname" name="lname" type="text" class="mt-1 block w-full" :value="old('lname', $user->profile->lname)"
                required autocomplete="Last Name" />
            <x-input-error class="mt-2" :messages="$errors->get('lname')" />
        </div>
        <div>
            <x-input-label for="prefix" :value="__('Prefix')" />
            <x-text-input id="prefix" name="prefix" type="text" class="mt-2 block w-full" :value="old('prefix', $user->profile->prefix)"
                autocomplete="Prefix" />
            <x-input-error class="mt-2" :messages="$errors->get('prefix')" />
        </div>
        <div>
            <div class="flex flex-row gap-x-1">
                <x-input-label for="num" :value="__('Mobile Number')" />
                <span class="text-red-600">*</span>
            </div>
            <x-text-input id="num" name="num" type="tel" class="mt-1 block w-full" :value="old('num', $user->profile->num)"
                required autocomplete="Mobile Number" />
            <x-input-error class="mt-2" :messages="$errors->get('num')" />
        </div>
        @if (Auth::check() && Auth::user()->user_type === 'requester')
        <div>
            <x-input-label for="department" :value="__('Department')" class="mb-2" />
                <select
                    data-hs-select='{
                        "placeholder": "Select options...",
                        "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
                        "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-green-300 rounded-lg text-start text-sm focus:outline-none focus:ring-1 focus:ring-green-500",
                        "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-white border border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300",
                        "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-none focus:bg-gray-100",
                        "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-blue-600 \" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                        "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                      }'
                    class="hidden" name="department">
                    <option value="">Choose</option>
                    <option value="IC"
                        {{ old('department', $user->profile->department) == 'IC' ? 'selected' : '' }}>IC
                    </option>
                    <option value="ILEEG"
                        {{ old('department', $user->profile->department) == 'ILEEG' ? 'selected' : '' }}>ILEEG</option>
                    <option value="IAAS"
                        {{ old('department', $user->profile->department) == 'IAAS' ? 'selected' : '' }}>
                        IAAS</option>
                    <option value="ITED"
                        {{ old('department', $user->profile->department) == 'ITED' ? 'selected' : '' }}>
                        ITED</option>
                </select>
                <x-input-error :messages="$errors->get('department')" class="mt-2" />
        </div>
        @endif
        <div>
            <div class="flex flex-row gap-x-1">
                <x-input-label for="email" :value="__('Email')" />
                <span class="text-red-600">*</span>
            </div>
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)"
                required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 sm:col-span-2 col-span-1">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
                    class="text-base text-green-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
