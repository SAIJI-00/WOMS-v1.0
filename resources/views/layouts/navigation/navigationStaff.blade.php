<div id="hs-offcanvas-example"
    class="hs-overlay [--auto-close:lg] hs-overlay-open:translate-x-0 -translate-x-full transition-all duration-300 transform hidden fixed top-0 start-0 bottom-0 z-40 w-64 bg-nav-normal border-e border-[#4fab89] pt-7 pb-10 overflow-y-auto lg:block lg:translate-x-0 lg:end-auto lg:bottom-0 [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-white [&::-webkit-scrollbar-thumb]:bg-white"
    role="dialog" tabindex="-1" aria-label="Sidebar">
    <div class="px-6">
        <img src="{{ url('logo/logo02.png') }}" alt="womslogo">
    </div>
    <nav class="hs-accordion-group p-5 w-full flex flex-col flex-wrap" data-hs-accordion-always-open>
        <ul class="space-y-1.5">
            <li>
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                    </svg>
                    {{ __('Dashboard') }}
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('status', ['status' => 'servicerequest'])" :active="request()->routeIs('status') && request()->route('status') === 'servicerequest'"
                    class="focus:outline-none focus:bg-nav-hovered relative">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd"
                            d="M12 5.25c1.213 0 2.415.046 3.605.135a3.256 3.256 0 0 1 3.01 3.01c.044.583.077 1.17.1 1.759L17.03 8.47a.75.75 0 1 0-1.06 1.06l3 3a.75.75 0 0 0 1.06 0l3-3a.75.75 0 0 0-1.06-1.06l-1.752 1.751c-.023-.65-.06-1.296-.108-1.939a4.756 4.756 0 0 0-4.392-4.392 49.422 49.422 0 0 0-7.436 0A4.756 4.756 0 0 0 3.89 8.282c-.017.224-.033.447-.046.672a.75.75 0 1 0 1.497.092c.013-.217.028-.434.044-.651a3.256 3.256 0 0 1 3.01-3.01c1.19-.09 2.392-.135 3.605-.135Zm-6.97 6.22a.75.75 0 0 0-1.06 0l-3 3a.75.75 0 1 0 1.06 1.06l1.752-1.751c.023.65.06 1.296.108 1.939a4.756 4.756 0 0 0 4.392 4.392 49.413 49.413 0 0 0 7.436 0 4.756 4.756 0 0 0 4.392-4.392c.017-.223.032-.447.046-.672a.75.75 0 0 0-1.497-.092c-.013.217-.028.434-.044.651a3.256 3.256 0 0 1-3.01 3.01 47.953 47.953 0 0 1-7.21 0 3.256 3.256 0 0 1-3.01-3.01 47.759 47.759 0 0 1-.1-1.759L6.97 15.53a.75.75 0 0 0 1.06-1.06l-3-3Z"
                            clip-rule="evenodd" />
                    </svg>
                    {{ __('Pending Request') }} <x-notification-indicator title="New Service Request" location="out" />
                </x-nav-link>
            </li>

            @if (auth()->user()->user_type == 'staff' && (auth()->user()->oic_admin == '1' || auth()->user()->oic_gsuhead == '1'))
                <li class="hs-accordion relative" id="oic-accordion"
                    :class="{ 'hs-accordion-active': {{ request()->routeIs('status') && in_array(request()->route('status'), ['adminoic', 'gsuoic']) ? 'true' : 'false' }} }">
                    <button type="button"
                        class="hs-accordion-toggle hs-accordion-active:text-teal-200 hs-accordion-active:hover:bg-nav-hovered w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-base text-white rounded-lg hover:bg-nav-hovered focus:outline-none focus:bg-nav-hovered"
                        aria-expanded="{{ request()->routeIs('status') && in_array(request()->route('status'), ['adminoic', 'gsuoic']) ? 'true' : 'false' }}"
                        aria-controls="oic-accordion-content">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        Office In Charge
                        <svg class="hs-accordion-active:block ms-auto hidden size-5 text-white group-hover:text-white"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m18 15-6-6-6 6" />
                        </svg>

                        <svg class="hs-accordion-active:hidden ms-auto block size-5 text-white group-hover:text-white"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                        <x-notification-indicator title="New GSU Evaluated Request, New Service Request"
                            location="out" />
                    </button>

                    <div id="oic-accordion-content"
                        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ request()->routeIs('status') && in_array(request()->route('status'), ['adminoic', 'gsuoic']) ? '' : 'hidden' }}"
                        role="region" aria-labelledby="oic-accordion">
                        <ul class="hs-accordion-group ps-3 pt-2 border-s-[3px] border-green-800"
                            data-hs-accordion-always-open>
                            @if (auth()->user()->oic_admin == '1')
                                <li>
                                    <x-nav-link :href="route('status', ['status' => 'adminoic'])" :active="request()->routeIs('status') && request()->route('status') === 'adminoic'"
                                        class="focus:outline-none focus:bg-nav-hovered">
                                        {{ __('Admin') }} <x-notification-indicator title="New GSU Evaluated Request"
                                            location="in" />
                                    </x-nav-link>
                                </li>
                            @endif
                            @if (auth()->user()->oic_gsuhead == '1')
                                <li>
                                    <x-nav-link :href="route('status', ['status' => 'gsuoic'])" :active="request()->routeIs('status') && request()->route('status') === 'gsuoic'"
                                        class="focus:outline-none focus:bg-nav-hovered">
                                        {{ __('GSU Head') }} <x-notification-indicator title="New Service Request"
                                            location="in" />
                                    </x-nav-link>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif
            <li class="hs-accordion relative" id="account-accordion"
                :class="{ 'hs-accordion-active': {{ request()->routeIs('status.requests') ? 'true' : 'false' }} }">
                <button type="button"
                    class="hs-accordion-toggle hs-accordion-active:text-teal-200 hs-accordion-active:hover:bg-nav-hovered w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-base text-white rounded-lg hover:bg-nav-hovered focus:outline-none focus:bg-nav-hovered"
                    aria-expanded="{{ request()->routeIs('status.requests') ? 'true' : 'false' }}"
                    aria-controls="account-accordion-content">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    Request Status
                    <svg class="hs-accordion-active:block ms-auto hidden size-5 text-white group-hover:text-white"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m18 15-6-6-6 6" />
                    </svg>

                    <svg class="hs-accordion-active:hidden ms-auto block size-5 text-white group-hover:text-white"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                    <x-notification-indicator
                        title="Assigned Work, In Progress Work, Pending Work, Closed Work, Major/Repair Work, Disapproved, Cancelled"
                        location="out" />
                </button>

                <div id="account-accordion-content"
                    class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ request()->routeIs('status.requests') ? '' : 'hidden' }}"
                    role="region" aria-labelledby="account-accordion">
                    <ul class="hs-accordion-group ps-3 pt-2 border-s-[3px] border-green-800"
                        data-hs-accordion-always-open>
                        <li>
                            <x-nav-link :href="route('status.requests', ['status' => 'approved'])" :active="request()->routeIs('status.requests') && request()->route('status') === 'approved'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Approved') }} <x-notification-indicator
                                    title="Assigned Work, In Progress Work, Pending Work, Closed Work, Major/Repair Work, Cancelled"
                                    location="in" />
                            </x-nav-link>
                        </li>
                        <li>
                            <x-nav-link :href="route('status.requests', ['status' => 'disapproved'])" :active="request()->routeIs('status.requests') && request()->route('status') === 'disapproved'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Disapproved') }} <x-notification-indicator title="Disapproved"
                                    location="in" />
                            </x-nav-link>
                        </li>
                    </ul>
                </div>
            </li>

            <li>
                <x-nav-link :href="route('status', ['status' => 'completedwork'])" :active="request()->routeIs('status') && request()->route('status') === 'completedwork'"
                    class="focus:outline-none focus:bg-nav-hovered relative">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                    </svg>
                    {{ __('Completed Work') }} <x-notification-indicator title="Completed Work" location="out" />
                </x-nav-link>
            </li>

            <li class="hs-accordion {{ request()->routeIs('status') && in_array(request()->route('status'), ['addmaterials', 'materialslog']) ? 'open' : '' }}"
                id="materials-accordion">
                <button type="button"
                    class="hs-accordion-toggle hs-accordion-active:text-teal-200 hs-accordion-active:hover:bg-nav-hovered w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-base text-white rounded-lg hover:bg-nav-hovered focus:outline-none focus:bg-nav-hovered"
                    aria-expanded="{{ request()->routeIs('status') && in_array(request()->route('status'), ['addmaterials', 'materialslog']) ? 'true' : 'false' }}"
                    aria-controls="materials-accordion-content">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                    </svg>
                    Manage Materials

                    <svg class="hs-accordion-active:block ms-auto hidden size-5 text-white group-hover:text-white"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m18 15-6-6-6 6" />
                    </svg>

                    <svg class="hs-accordion-active:hidden ms-auto block size-5 text-white group-hover:text-white"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div id="materials-accordion-content"
                    class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ request()->routeIs('status') && in_array(request()->route('status'), ['addmaterials', 'materialslog']) ? '' : 'hidden' }}"
                    role="region" aria-labelledby="materials-accordion">
                    <ul class="pt-2 ps-2 border-s-[3px] border-green-800">
                        <li>
                            <x-nav-link :href="route('status', ['status' => 'addmaterials'])" :active="request()->routeIs('status') && request()->route('status') === 'addmaterials'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Add Materials') }}
                            </x-nav-link>
                        </li>
                        <li>
                            <x-nav-link :href="route('status', ['status' => 'materialslog'])" :active="request()->routeIs('status') && request()->route('status') === 'materialslog'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Materials Log') }}
                            </x-nav-link>
                        </li>
                    </ul>
                </div>
            </li>

            <li>
                <x-nav-link :href="route('status', ['status' => 'summaryreport'])" :active="request()->routeIs('status') && request()->route('status') === 'summaryreport'" class="focus:outline-none focus:bg-nav-hovered">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M13.125 12h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125M20.625 12c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5M12 14.625v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 14.625c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 1.5v-1.5m0 0c0-.621.504-1.125 1.125-1.125m0 0h7.5" />
                    </svg>
                    {{ __('Summary Report') }}
                </x-nav-link>
            </li>

            <li class="hs-accordion {{ request()->routeIs('status') && in_array(request()->route('status'), ['addservice', 'customize-request-form', 'customize-remarks']) ? 'open' : '' }}"
                id="customization-accordion">
                <button type="button"
                    class="hs-accordion-toggle hs-accordion-active:text-teal-200 hs-accordion-active:hover:bg-nav-hovered w-full text-start flex items-center gap-x-3.5 py-2 px-2.5 text-base text-white rounded-lg hover:bg-nav-hovered focus:outline-none focus:bg-nav-hovered"
                    aria-expanded="{{ request()->routeIs('status') && in_array(request()->route('status'), ['addservice', 'customize-request-form', 'customize-remarks']) ? 'true' : 'false' }}"
                    aria-controls="customization-accordion-content">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                    </svg>
                    Customization

                    <svg class="hs-accordion-active:block ms-auto hidden size-5 text-white group-hover:text-white"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m18 15-6-6-6 6" />
                    </svg>

                    <svg class="hs-accordion-active:hidden ms-auto block size-5 text-white group-hover:text-white"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div id="customization-accordion-content"
                    class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ request()->routeIs('status') && in_array(request()->route('status'), ['addservice', 'customize-request-form', 'customize-remarks']) ? '' : 'hidden' }}"
                    role="region" aria-labelledby="customization-accordion">
                    <ul class="hs-accordion-group ps-3 pt-2 border-s-[3px] border-green-800"
                        data-hs-accordion-always-open>
                        <li>
                            <x-nav-link :href="route('status', ['status' => 'addservice'])" :active="request()->routeIs('status') && request()->route('status') === 'addservice'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Add Service') }}
                            </x-nav-link>
                        </li>
                        <li>
                            <x-nav-link :href="route('status', ['status' => 'customize-request-form'])" :active="request()->routeIs('status') && request()->route('status') === 'customize-request-form'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Request Form') }}
                            </x-nav-link>
                        </li>
                        <li>
                            <x-nav-link :href="route('status', ['status' => 'customize-remarks'])" :active="request()->routeIs('status') && request()->route('status') === 'customize-remarks'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Remarks') }}
                            </x-nav-link>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="relative">
                <x-nav-link :href="route('status', ['status' => 'accounts'])" :active="request()->routeIs('status') && request()->route('status') === 'accounts'" class="focus:outline-none focus:bg-nav-hovered">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="18" cy="15" r="3" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M10 15H6a4 4 0 0 0-4 4v2" />
                        <path d="m21.7 16.4-.9-.3" />
                        <path d="m15.2 13.9-.9-.3" />
                        <path d="m16.6 18.7.3-.9" />
                        <path d="m19.1 12.2.3-.9" />
                        <path d="m19.6 18.7-.4-1" />
                        <path d="m16.8 12.3-.4-1" />
                        <path d="m14.3 16.6 1-.4" />
                        <path d="m20.7 13.8 1-.4" />
                    </svg>
                    {{ __('Accounts') }}
                </x-nav-link>
                <x-notification-indicator title="Account" location="out" />
            </li>
        </ul>
    </nav>
</div>
