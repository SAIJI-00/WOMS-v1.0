<div class="px-2">
    <div class="grid sm:grid-cols-2 grid-cols-1 gap-2">
        @auth
            <div class="mt-2">
                <x-input-label for="user_type" :value="__('User Type')" />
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
                    class="hidden" name="user_type">
                    <option value="">Choose</option>
                    <option value="staff" {{ old('user_type') == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="personnel" {{ old('user_type') == 'personnel' ? 'selected' : '' }}>Personnel
                    </option>
                    <option value="requester" {{ old('user_type') == 'requester' ? 'selected' : '' }}>Requester
                    </option>
                </select>
                <x-input-error :messages="$errors->get('user_type')" class="mt-2" />
            </div>
        @endauth
        @guest
            <input type="hidden" name="user_type" value="requester">
        @endguest
        {{-- First Name --}}
        <div class="mt-2">
            <div class="flex flex-row gap-x-1">
                <x-input-label for="fname" :value="__('First Name')" />
                <span class="text-red-600">*</span>
            </div>
            <x-text-input id="fname" class="block mt-1 w-full" type="text" name="fname" :value="old('fname')"
                required autofocus autocomplete="fname" />
            <x-input-error :messages="$errors->get('fname')" class="mt-2" />
        </div>
        {{-- Middle Name --}}
        <div class="mt-2">
            <x-input-label for="midname" :value="__('Middle Name')" />
            <x-text-input id="midname" class="block mt-1 w-full" type="text" name="midname" :value="old('midname')"
                autofocus autocomplete="midname" />
            <x-input-error :messages="$errors->get('midname')" class="mt-2" />
        </div>
        {{-- Last Name --}}
        <div class="mt-2">
            <div class="flex flex-row gap-x-1">
                <x-input-label for="lname" :value="__('Last Name')" />
                <span class="text-red-600">*</span>
            </div>
            <x-text-input id="lname" class="block mt-1 w-full" type="text" name="lname" :value="old('lname')"
                required autofocus autocomplete="lname" />
            <x-input-error :messages="$errors->get('lname')" class="mt-2" />
        </div>
        {{-- Prefix --}}
        <div class="mt-2">
            <x-input-label for="prefix" :value="__('Prefix')" />
            <x-text-input id="prefix" class="block mt-1 w-full" type="text" name="prefix" :value="old('prefix')"
                autofocus autocomplete="prefix" />
            <x-input-error :messages="$errors->get('prefix')" class="mt-2" />
        </div>
        {{-- Mobile Number --}}
        <div class="mt-2">
            <div class="flex flex-row gap-x-1">
                <x-input-label for="num" :value="__('Mobile Number')" />
                <span class="text-red-600">*</span>
            </div>
            <x-text-input id="num" class="block mt-1 w-full" type="tel" name="num" :value="old('num')"
                required autofocus autocomplete="num" />
            <x-input-error :messages="$errors->get('num')" class="mt-2" />
        </div>
        {{-- Department --}}
        <div class="mt-2">
            <x-input-label for="department" :value="__('Department')" />
            <x-text-input id="department" class="block mt-1 w-full" type="text" name="department" :value="old('department')"
                autofocus autocomplete="department" />
            {{-- <select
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
                <option value="IC" {{ old('department') == 'IC' ? 'selected' : '' }}>IC</option>
                <option value="ILEEG" {{ old('department') == 'ILEEG' ? 'selected' : '' }}>ILEEG</option>
                <option value="IAAS" {{ old('department') == 'IAAS' ? 'selected' : '' }}>IAAS</option>
                <option value="ITED" {{ old('department') == 'ITED' ? 'selected' : '' }}>ITED</option>
            </select> --}}
            <x-input-error :messages="$errors->get('department')" class="mt-2" />
        </div>
    </div>

    <h1 class="uppercase text-green-900 text-base font-semibold mt-2">
        Login Information
    </h1>

    {{-- login information --}}
    <div class="grid grid-cols-1 gap-2 ">
        <!-- Email Address -->
        <div class="mt-2">
            <div class="flex flex-row gap-x-1">
                <x-input-label for="email" :value="__('Email')" />
                <span class="text-red-600">*</span>
            </div>
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="flex flex-col sm:flex-row gap-2 col-span-1">
            <!-- Password -->
            <div class="mt-2 w-full">
                <div class="flex flex-row gap-x-1">
                    <x-input-label for="password" :value="__('Password')" />
                    <span class="text-red-600">*</span>
                </div>
                <div class="relative w-full">
                    <!-- Strong Password -->
                    <div class="max-w-md">
                        <div class="flex">
                            <div class="relative flex-1">
                                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                                    required autocomplete="new-password" />
                                <button type="button"
                                    data-hs-toggle-password='{
                                    "target": ["#password"]
                                  }'
                                    class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-none focus:text-green-600">
                                    <svg class="shrink-0 size-3.5" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24">
                                        </path>
                                        <path class="hs-password-active:hidden"
                                            d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68">
                                        </path>
                                        <path class="hs-password-active:hidden"
                                            d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61">
                                        </path>
                                        <line class="hs-password-active:hidden" x1="2" x2="22"
                                            y1="2" y2="22"></line>
                                        <path class="hidden hs-password-active:block"
                                            d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z">
                                        </path>
                                        <circle class="hidden hs-password-active:block" cx="12" cy="12"
                                            r="3">
                                        </circle>
                                    </svg>
                                </button>
                                <div id="hs-strong-password-popover"
                                    class="hidden absolute z-50 w-full bg-white shadow-md rounded-lg p-4">
                                    <div id="hs-strong-password-in-popover"
                                        data-hs-strong-password='{
                                      "target": "#password",
                                      "hints": "#hs-strong-password-popover",
                                      "minLength": "9",
                                      "stripClasses": "hs-strong-password:opacity-100 hs-strong-password-accepted:bg-green-500 h-2 flex-auto rounded-full bg-blue-500 opacity-50 mx-1",
                                      "mode": "popover"
                                    }'
                                        class="flex mt-2 -mx-1">
                                    </div>

                                    <h4 class="mt-3 text-sm font-semibold text-gray-800">
                                        Your password must contain:
                                    </h4>

                                    <ul class="space-y-1 text-sm text-gray-500">
                                        <li data-hs-strong-password-hints-rule-text="min-length"
                                            class="hs-strong-password-active:text-green-500 flex items-center gap-x-2 text-xs">
                                            <span class="hidden" data-check="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                            <span data-uncheck="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M18 6 6 18"></path>
                                                    <path d="m6 6 12 12"></path>
                                                </svg>
                                            </span>
                                            Minimum number of characters is 9.
                                        </li>
                                        <li data-hs-strong-password-hints-rule-text="lowercase"
                                            class="hs-strong-password-active:text-green-500 flex items-center gap-x-2 text-xs">
                                            <span class="hidden" data-check="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                            <span data-uncheck="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M18 6 6 18"></path>
                                                    <path d="m6 6 12 12"></path>
                                                </svg>
                                            </span>
                                            Should contain lowercase.
                                        </li>
                                        <li data-hs-strong-password-hints-rule-text="uppercase"
                                            class="hs-strong-password-active:text-green-500 flex items-center gap-x-2 text-xs">
                                            <span class="hidden" data-check="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                            <span data-uncheck="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M18 6 6 18"></path>
                                                    <path d="m6 6 12 12"></path>
                                                </svg>
                                            </span>
                                            Should contain uppercase.
                                        </li>
                                        <li data-hs-strong-password-hints-rule-text="numbers"
                                            class="hs-strong-password-active:text-green-500 flex items-center gap-x-2 text-xs">
                                            <span class="hidden" data-check="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                            <span data-uncheck="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M18 6 6 18"></path>
                                                    <path d="m6 6 12 12"></path>
                                                </svg>
                                            </span>
                                            Should contain numbers.
                                        </li>
                                        <li data-hs-strong-password-hints-rule-text="special-characters"
                                            class="hs-strong-password-active:text-green-500 flex items-center gap-x-2 text-xs">
                                            <span class="hidden" data-check="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </span>
                                            <span data-uncheck="">
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M18 6 6 18"></path>
                                                    <path d="m6 6 12 12"></path>
                                                </svg>
                                            </span>
                                            Should contain special characters.
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-2 w-full">
                <div class="flex flex-row gap-x-1">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <span class="text-red-600">*</span>
                </div>
                <div class="relative w-full">
                    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                        name="password_confirmation" required autocomplete="new-password" />
                    <button type="button"
                        data-hs-toggle-password='{
                        "target": ["#password_confirmation"]
                      }'
                        class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-none focus:text-green-600">
                        <svg class="shrink-0 size-3.5" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path class="hs-password-active:hidden"
                                d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68">
                            </path>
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

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>
        <div class="mt-2">
            <div class="flex flex-row gap-x-1">
                <x-input-label for="e_signature" :value="__('E-Signature')" />
                <span class="text-red-600">*</span>
            </div>
            @guest
                <input type="file" id="e_signature" name="e_signature" accept="image/png" class="upload-input"
                    required>
            @endguest
            @auth
                <input type="file" id="e_signature" name="e_signature" accept="image/png" required>
            @endauth
            <x-input-error :messages="$errors->get('signature')" class="mt-2" />
            <p id="result" class="text-sm text-red-600 space-y-1"></p>
        </div>
    </div>
</div>
