<div id="hs-offcanvas-example"
    class="hs-overlay [--auto-close:lg] hs-overlay-open:translate-x-0 -translate-x-full transition-all duration-300 transform hidden fixed top-0 start-0 bottom-0 z-40 w-64 bg-nav-normal border-e border-[#4fab89] pt-7 pb-10 overflow-y-auto lg:block lg:translate-x-0 lg:end-auto lg:bottom-0 [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-white [&::-webkit-scrollbar-thumb]:bg-white"
    role="dialog" tabindex="-1" aria-label="Sidebar">
    <div class="px-6">
        <img src="{{ url('logo/logo02.png') }}" alt="womslogo">
    </div>
    <nav class="hs-accordion-group p-6 w-full flex flex-col flex-wrap" data-hs-accordion-always-open>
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
                <x-nav-link :href="route('status', ['status' => 'task'])" :active="request()->routeIs('status') && request()->route('status') === 'task'" class="focus:outline-none focus:bg-nav-hovered">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M15.5 2H8.6c-.4 0-.8.2-1.1.5-.3.3-.5.7-.5 1.1v12.8c0 .4.2.8.5 1.1.3.3.7.5 1.1.5h9.8c.4 0 .8-.2 1.1-.5.3-.3.5-.7.5-1.1V6.5L15.5 2z" />
                        <path d="M3 7.6v12.8c0 .4.2.8.5 1.1.3.3.7.5 1.1.5h9.8" />
                        <path d="M15 2v5h5" />
                    </svg>
                    {{ __('Task') }}
                </x-nav-link>
            </li>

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
                    <x-notification-indicator title="Assigned Work" location="out" />
                </button>

                <div id="account-accordion-content"
                    class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 {{ request()->routeIs('status.requests') ? '' : 'hidden' }}"
                    role="region" aria-labelledby="account-accordion">
                    <ul class="hs-accordion-group ps-3 pt-2 border-s-[3px] border-green-800"
                        data-hs-accordion-always-open>
                        <li>
                            <x-nav-link :href="route('status.requests', ['status' => 'approved'])" :active="request()->routeIs('status.requests') && request()->route('status') === 'approved'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Approved') }} <x-notification-indicator title="Assigned Work" location="in" />
                            </x-nav-link>
                        </li>
                        <li>
                            <x-nav-link :href="route('status.requests', ['status' => 'disapproved'])" :active="request()->routeIs('status.requests') && request()->route('status') === 'disapproved'"
                                class="focus:outline-none focus:bg-nav-hovered">
                                {{ __('Disapproved') }} <x-notification-indicator title="Disapproved" location="in" />
                            </x-nav-link>
                        </li>
                    </ul>
                </div>
            </li>

            <li>
                <x-nav-link :href="route('status', ['status' => 'completedwork'])" :active="request()->routeIs('status') && request()->route('status') === 'completedwork'" class="focus:outline-none focus:bg-nav-hovered relative">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                    </svg>
                    {{ __('Completed Work') }} <x-notification-indicator title="Completed Work" location="out" />
                </x-nav-link>
            </li>
        </ul>
    </nav>
</div>
