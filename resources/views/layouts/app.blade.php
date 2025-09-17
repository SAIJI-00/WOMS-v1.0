<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
    <!-- FilePond CDN Styles -->
    <link href="https://cdn.jsdelivr.net/npm/filepond@4.30.4/dist/filepond.min.css" rel="stylesheet">

    <!-- FilePond CDN Script -->
    <script src="https://cdn.jsdelivr.net/npm/filepond@4.30.4/dist/filepond.min.js"></script>

    <!-- Optional: Add FilePond Image Preview Plugin -->
    <script
        src="https://cdn.jsdelivr.net/npm/filepond-plugin-image-preview@4.6.0/dist/filepond-plugin-image-preview.min.js">
    </script>
    <link
        href="https://cdn.jsdelivr.net/npm/filepond-plugin-image-preview@4.6.0/dist/filepond-plugin-image-preview.min.css"
        rel="stylesheet">
    <!--Regular Datatables CSS-->
    <link href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <!--Responsive Extension Datatables CSS-->
    <link href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.dataTables.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js','resources/js/taskfunc.js'])
</head>

<body class="font-sans antialiased selection:bg-nav-normal selection:text-white">
    <div class="min-h-screen bg-gray-200">
        @includeWhen(auth()->check() && auth()->user()->user_type === 'admin',
            'layouts.navigation.navigationAdmin')
        @includeWhen(auth()->check() && auth()->user()->user_type === 'personnel',
            'layouts.navigation.navigationPersonnel')
        @includeWhen(auth()->check() && auth()->user()->user_type === 'requester',
            'layouts.navigation.navigationRequester')
        @includeWhen(auth()->check() && auth()->user()->user_type === 'staff',
            'layouts.navigation.navigationStaff')

        <!-- Page Content -->
        <main class="relative px-4 lg:ml-64 border h-[calc(100vh-64px)] overflow-y-auto">
            <div class="flex bg-white rounded-md sticky top-0 z-10 shadow-sm shadow-transparent">
                <div class="flex flex-row gap-2 justify-between lg:justify-end w-full">
                    <div class="flex">
                        <button type="button"
                            class="w-fit py-2 px-3 lg:hidden inline-flex justify-center items-center gap-x-2 text-start bg-nav-normal border border-white text-white text-base font-medium rounded-lg shadow-sm align-middle hover:bg-nav-hovered focus:outline-none focus:bg-nav-hovered"
                            aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-offcanvas-example"
                            aria-label="Toggle navigation" data-hs-overlay="#hs-offcanvas-example">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                            </svg>
                        </button>
                    </div>
                    @isset($header)
                        <div class="w-full">
                            <div class="max-w-7xl mx-auto py-3 px-2 sm:px-3 lg:px-4 uppercase text-gray-500">
                                {{ $header }}
                            </div>
                        </div>
                    @endisset

                    <button id="dropdownNotificationButton" data-dropdown-auto-close="inside"
                        data-dropdown-toggle="dropdownNotification" type="button"
                        class="py-2 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none"
                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            @if (auth()->user()->unreadNotifications->isNotEmpty())
                                <div class="absolute top-0 right-0 h-3.5 w-3.5 rounded-full">
                                    <span class="relative flex h-3.5 w-3.5">
                                        <span
                                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                        <span
                                            class="relative inline-flex items-center justify-center rounded-full h-3.5 w-3.5 bg-red-600 text-white text-xs">
                                            {{ auth()->user()->unreadNotifications->count() }}
                                        </span>
                                    </span>
                                </div>
                            @endif
                        </div>
                    </button>

                    <div id="dropdownNotification"
                        class="z-20 hidden w-full max-w-sm bg-white divide-y divide-gray-100 rounded-lg shadow"
                        aria-labelledby="dropdownNotificationButton">
                        <div class="block px-4 py-2 font-medium text-center text-gray-700 rounded-t-lg bg-gray-50">
                            Notifications
                        </div>
                        <div class="divide-y divide-gray-100">
                            <div class="flex flex-col gap-2 p-2 overflow-y-auto h-64">
                                @if (auth()->user()->notifications->isEmpty())
                                    <p class="p-2 w-full flex justify-center items-center">No New Notifications</p>
                                @else
                                    @foreach (auth()->user()->notifications as $notification)
                                        @if (
                                            $notification->data['title'] === 'New GSU Evaluated Request' &&
                                                !(auth()->user()->user_type === 'admin' || auth()->user()->oic_admin === 1))
                                            @continue
                                        @endif
                                        <div
                                            class="flex flex-row gap-2 hover:bg-gray-100 p-2 rounded-md cursor-pointer w-full">
                                            <div
                                                class="w-5 h-full {{ is_null($notification->read_at) ? 'bg-green-600' : 'bg-gray-200' }}">
                                            </div>
                                            <a class="notif-button" data-id="{{ $notification->id }}"
                                                data-userid="{{ isset($notification->data['userID']) ? $notification->data['userID'] : '' }}"
                                                data-araid="{{ isset($notification->data['araID']) ? $notification->data['araID'] : '' }}"
                                                data-praid="{{ isset($notification->data['praID']) ? $notification->data['praID'] : '' }}"
                                                data-reqid="{{ isset($notification->data['reqID']) ? $notification->data['reqID'] : '' }}"
                                                data-title="{{ $notification->data['title'] }}"
                                                data-url="{{ $notification->data['url'] }}">
                                                <p class="text-sm">
                                                    <b>{{ $notification->data['title'] }}</b>
                                                </p>
                                                <p class="text-sm w-full text-wrap">{!! $notification->data['message'] !!}</p>
                                                <p class="text-xs text-gray-600">
                                                    <span class="text-green-600"></span>Received at:
                                                    {{ \Carbon\Carbon::parse($notification->created_at)->format('M d, Y h:iA') }}
                                                </p>
                                            </a>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <a
                            class="block py-2 text-sm font-medium text-center text-gray-900 rounded-b-lg bg-gray-50 hover:bg-gray-100">
                            <div class="inline-flex items-center">
                                <form action="{{ route('notifications.markAllAsRead') }}" method="get">
                                    @csrf
                                    <button type="submit" class="uppercase text-sm flex flex-row gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                                            class="size-4">
                                            <path fill-rule="evenodd"
                                                d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Mark all read
                                    </button>
                                </form>
                            </div>
                        </a>
                    </div>


                    <div class="hs-dropdown relative inline-flex">
                        <button id="hs-dropdown-custom-trigger" type="button"
                            class="hs-dropdown-toggle py-1 ps-1 pe-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-md bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none"
                            aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                            <svg class="hs-dropdown-open:rotate-180 size-10" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                            <div class="flex-col truncate max-w-[7.5rem] sm:flex hidden">
                                <span class="text-gray-600 font-medium">
                                    {{ collect([
                                        optional(auth()->user()->profile)->fname,
                                        optional(auth()->user()->profile)->midname ? substr(optional(auth()->user()->profile)->midname, 0, 1) . '.' : null,
                                        optional(auth()->user()->profile)->lname,
                                        optional(auth()->user()->profile)->prefix,
                                    ])->filter()->join(' ') }}
                                </span>
                                <span class="text-sm font-medium text-gray-800 uppercase text-end">
                                    @if (auth()->user()->user_type === 'admin' && auth()->user()->id === 2)
                                        {{ __('gsu head') }}
                                    @else
                                        {{ auth()->user()->user_type }}
                                    @endif
                                </span>
                            </div>

                            @if (auth()->user()->profile && auth()->user()->profile->profile_image)
                                <img class="w-8 h-auto rounded-full border-2 border-green-700"
                                    src="{{ url('profile-image/' . basename(auth()->user()->profile->profile_image)) }}"
                                    alt="Avatar">
                            @else
                                <img class="w-8 h-auto rounded-full border-2 border-green-700"
                                    src="{{ url('logo/avatar.png') }}" alt="Avatar">
                            @endif
                        </button>

                        <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-white shadow-md rounded-lg mt-2"
                            role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-custom-trigger">
                            <div class="py-3 px-4 sm:hidden flex flex-col">
                                <p class="text-sm text-gray-500">Signed in as</p>
                                <span class="text-gray-600 font-medium truncate w-full flex">
                                    {{ collect([
                                        optional(auth()->user()->profile)->fname,
                                        optional(auth()->user()->profile)->midname ? substr(optional(auth()->user()->profile)->midname, 0, 1) . '.' : null,
                                        optional(auth()->user()->profile)->lname,
                                        optional(auth()->user()->profile)->prefix,
                                    ])->filter()->join(' ') }}
                                </span>
                                <p class="text-sm font-medium text-gray-800 uppercase">
                                    @if (auth()->user()->user_type === 'admin' && auth()->user()->id === '2')
                                        {{ __('gsu head') }}
                                    @else
                                        {{ auth()->user()->user_type }}
                                    @endif
                                </p>
                            </div>
                            <div class="p-1 space-y-0.5">
                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-300 focus:outline-none focus:bg-gray-100"
                                    href="{{ route('profile.edit') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="shrink-0 size-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    {{ __('Profile') }}
                                </a>
                                @if (auth()->user()->user_type != 'personnel')
                                    <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-300 focus:outline-none focus:bg-gray-100"
                                        href="{{ route('status', ['status' => 'archive']) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="shrink-0 size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                        </svg>
                                        {{ __('Archive') }}
                                    </a>
                                @endif
                                @if (auth()->user()->user_type === 'admin' || auth()->user()->user_type === 'staff')
                                    <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-300 focus:outline-none focus:bg-gray-100"
                                        href="{{ route('status', ['status' => 'settings']) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="shrink-0 size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        {{ __('Settings') }}
                                    </a>
                                @endif
                                <form id="logout-form" method="POST" action="{{ route('logout') }}"
                                    class="cursor-pointer w-full">
                                    @csrf
                                    <button type="button" id="logout-button"
                                        class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:text-white hover:bg-red-500 focus:outline-none focus:bg-gray-100 w-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="shrink-0 size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                        </svg>
                                        {{ __('Log Out') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="flex gap-2 flex-col sm:p-4">
                {{ $slot }}
            </div>
        </main>
    </div>
    @if (auth()->user()->user_type === 'requester')
        <div class="fixed bottom-4 right-4">
            <buttom type="button"
                class="bg-nav-normal text-white p-4 rounded-full shadow-lg hover:bg-nav-hovered focus:bg-nav-hovered uppercase flex flex-row gap-2 justify-center items-center cursor-pointer"
                aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-scroll-inside-body-modal"
                data-hs-overlay="#hs-scroll-inside-body-modal">
                {{ __('Create New Request') }}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </buttom>
        </div>
        <div id="hs-scroll-inside-body-modal"
            class="hs-overlay [--overlay-backdrop:static] hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none"
            role="dialog" tabindex="-1" aria-labelledby="hs-scroll-inside-body-modal-label">
            <div
                class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 h-[calc(100%-3.5rem)] sm:mx-auto">
                <x-service-request-form />
            </div>
        </div>
    @endif
    <input type="hidden" value="{{ url('logo/header.png') }}" id="headerLogo">
    <input type="hidden" value="{{ url('logo/footer.png') }}" id="footerLogo">

    <div id="notificationModal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Notification Details</h3>
                <button type="button" id="close-notif-modal"
                    class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="mt-3 overflow-y-auto">
                <div class="overflow-y-auto text-sm service-request-details max-h-[30rem] h-full">

                    <div class="hs-accordion-group" data-hs-accordion-always-open="">
                        {{-- Service Request Details (Requester) --}}
                        <div class="hs-accordion bg-white border -mt-px first:rounded-t-lg last:rounded-b-lg nof-servicereq hidden active"
                            id="hs-bordered-heading-one">
                            <button
                                class="hs-accordion-toggle hs-accordion-active:text-green-600 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 py-4 px-5 hover:text-gray-500 disabled:opacity-50 disabled:pointer-events-none"
                                aria-expanded="true" aria-controls="hs-basic-bordered-collapse-one">
                                <svg class="hs-accordion-active:hidden block size-3.5"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-3.5"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                </svg>
                                Service Request (Requester)
                            </button>
                            <div id="hs-basic-bordered-collapse-one"
                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                                role="region" aria-labelledby="hs-bordered-heading-one">
                                <div class="pb-4 px-5">
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Request at: </b><span
                                                class="text-gray-800 requested_at"></span></div>
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Control no: </b><span
                                                class="text-gray-800 control_num"></span></div>
                                    </div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Requester name: </b><span
                                            class="text-gray-800 name"></span></div>
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Department: </b><span
                                                class="text-gray-800 department"></span></div>
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Mobile Number: </b><span
                                                class="text-gray-800 mobilenum"></span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Date needed: </b><span
                                                class="text-gray-800 date_need"></span></div>
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Time needed: </b><span
                                                class="text-gray-800 time_need"></span></div>
                                    </div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Service Request: </b><span
                                            class="text-gray-800 selected_services"></span></div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Purpose: </b><span
                                            class="text-gray-800 description"></span></div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Location: </b><span
                                            class="text-gray-800 location"></span></div>
                                </div>
                            </div>
                        </div>
                        {{-- Service Request Asessment (Admin) --}}
                        <div class="hs-accordion bg-white border -mt-px first:rounded-t-lg last:rounded-b-lg nof-adminAs hidden active"
                            id="hs-bordered-heading-two">
                            <button
                                class="hs-accordion-toggle hs-accordion-active:text-green-600 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 py-4 px-5 hover:text-gray-500 disabled:opacity-50 disabled:pointer-events-none"
                                aria-expanded="false" aria-controls="hs-basic-bordered-collapse-two">
                                <svg class="hs-accordion-active:hidden block size-3.5"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-3.5"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                </svg>
                                Request Assigning (Admin)
                            </button>
                            <div id="hs-basic-bordered-collapse-two"
                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                                role="region" aria-labelledby="hs-bordered-heading-two">
                                <div class="pb-4 px-5">
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">DateAssess: </b><span
                                                class="text-gray-800 admindateassess"></span></div>
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Assigned Personnel: </b><span
                                                class="text-gray-800 personnelname"></span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Priority Level: </b><span
                                                class="text-gray-800 prioritylevel"></span></div>
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Complexity Level: </b><span
                                                class="text-gray-800 complexitylevel"></span></div>
                                    </div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Remark: </b><span
                                            class="text-gray-800 adRemark"></span></div>
                                </div>
                            </div>
                        </div>
                        {{-- Service Request Asessment (Personnel) --}}
                        <div class="hs-accordion bg-white border -mt-px first:rounded-t-lg last:rounded-b-lg nof-personnelAs hidden active"
                            id="hs-bordered-heading-three">
                            <button
                                class="hs-accordion-toggle hs-accordion-active:text-green-600 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 py-4 px-5 hover:text-gray-500 disabled:opacity-50 disabled:pointer-events-none"
                                aria-expanded="false" aria-controls="hs-basic-bordered-collapse-three">
                                <svg class="hs-accordion-active:hidden block size-3.5"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-3.5"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                </svg>
                                Request Work Assessment (Personnel)
                            </button>
                            <div id="hs-basic-bordered-collapse-three"
                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                                role="region" aria-labelledby="hs-bordered-heading-three">
                                <div class="pb-4 px-5">
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Date
                                            Assess: </b><span class="text-gray-800 personneldateassess"></span></div>
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Start Date: </b><span
                                                class="text-gray-800 startDate"></span></div>
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">End Date: </b><span
                                                class="text-gray-800 endDate"></span></div>
                                    </div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Remarks: </b><span
                                            class="text-gray-800 perRemarks"></span></div>
                                </div>
                                <div class="hs-accordion-group ps-6" data-hs-accordion-always-open="">
                                    {{-- Materials Accordion --}}
                                    <div class="hs-accordion hidden nof-materialsAccord"
                                        id="hs-basic-nested-sub-heading-one">
                                        <button
                                            class="hs-accordion-toggle hs-accordion-active:text-green-600 py-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 focus:outline-none focus:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none"
                                            aria-expanded="true" aria-controls="hs-basic-nested-sub-collapse-one">
                                            <svg class="hs-accordion-active:hidden block size-3" width="16"
                                                height="16" viewBox="0 0 16 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2.62421 7.86L13.6242 7.85999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                                <path d="M8.12421 13.36V2.35999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                            </svg>
                                            <svg class="hs-accordion-active:block hidden size-3" width="16"
                                                height="16" viewBox="0 0 16 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2.62421 7.86L13.6242 7.85999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                            </svg>
                                            Materials Table
                                        </button>
                                        <div id="hs-basic-nested-sub-collapse-one"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            role="region" aria-labelledby="hs-basic-nested-sub-heading-one">
                                            <div class="pb-4 px-5">
                                                <table class="table need-materials-pending w-full">
                                                    <thead>
                                                        <tr>
                                                            <th class="px-2 py-1 bg-green-600 text-white">materials
                                                                Description
                                                            </th>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Quantity</th>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Unit</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="neeedmaterials-notif"></tbody>
                                                </table>

                                                <table id="ipw-withdrawnmaterials-notif" class="stripe hover"
                                                    style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Stocks</th>
                                                            <th>Unit</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                    {{-- Personnel Accordion --}}
                                    <div class="hs-accordion hidden nof-personnelAccord"
                                        id="hs-basic-nested-sub-heading-two">
                                        <button
                                            class="hs-accordion-toggle hs-accordion-active:text-green-600 py-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 focus:outline-none focus:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none"
                                            aria-expanded="false" aria-controls="hs-basic-nested-sub-collapse-two">
                                            <svg class="hs-accordion-active:hidden block size-3" width="16"
                                                height="16" viewBox="0 0 16 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2.62421 7.86L13.6242 7.85999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                                <path d="M8.12421 13.36V2.35999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                            </svg>
                                            <svg class="hs-accordion-active:block hidden size-3" width="16"
                                                height="16" viewBox="0 0 16 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2.62421 7.86L13.6242 7.85999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                            </svg>
                                            Personnel Table
                                        </button>
                                        <div id="hs-basic-nested-sub-collapse-two"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            role="region" aria-labelledby="hs-basic-nested-sub-heading-two">
                                            <div class="pb-4 px-5">

                                                <table class="table w-full">
                                                    <thead>
                                                        <tr>
                                                            <th class="px-2 py-1 bg-green-600 text-white">personnel
                                                                Description
                                                            </th>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Quantity</th>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Unit</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="neeedskilledpersonnel-notif"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Documentation Image Accordion --}}
                                    <div class="hs-accordion hidden nof-documentationAccord"
                                        id="hs-basic-nested-sub-heading-three">
                                        <button
                                            class="hs-accordion-toggle hs-accordion-active:text-green-600 py-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 focus:outline-none focus:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none"
                                            aria-expanded="false" aria-controls="hs-basic-nested-sub-collapse-three">
                                            <svg class="hs-accordion-active:hidden block size-3" width="16"
                                                height="16" viewBox="0 0 16 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2.62421 7.86L13.6242 7.85999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                                <path d="M8.12421 13.36V2.35999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                            </svg>
                                            <svg class="hs-accordion-active:block hidden size-3" width="16"
                                                height="16" viewBox="0 0 16 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2.62421 7.86L13.6242 7.85999" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"></path>
                                            </svg>
                                            Documentation Images
                                        </button>
                                        <div id="hs-basic-nested-sub-collapse-three"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            role="region" aria-labelledby="hs-basic-nested-sub-heading-three">
                                            <div class="pb-4 px-5">
                                                <div>
                                                    <label for="before_images"
                                                        class="block font-semibold">Before</label>
                                                    <div id="imageGallery-before-notif"
                                                        class="image-gallery-before-notif grid grid-cols-3 gap-2 bg-white p-3">
                                                        <!-- Images for the "before" work phase will be inserted here -->
                                                    </div>
                                                    <label for="after_images"
                                                        class="block font-semibold mt-4">After</label>
                                                    <div id="imageGallery-after-notif"
                                                        class="image-gallery-after-notif grid grid-cols-3 gap-2 bg-white p-3">
                                                        <!-- Images for the "after" work phase will be inserted here -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Account Details --}}
                        <div class="hs-accordion bg-white border -mt-px first:rounded-t-lg last:rounded-b-lg nof-account hidden active"
                            id="hs-bordered-heading-one">
                            <button
                                class="hs-accordion-toggle hs-accordion-active:text-green-600 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 py-4 px-5 hover:text-gray-500 disabled:opacity-50 disabled:pointer-events-none"
                                aria-expanded="true" aria-controls="hs-basic-bordered-collapse-one">
                                <svg class="hs-accordion-active:hidden block size-3.5"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-3.5"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                </svg>
                                Account Details
                            </button>
                            <div id="hs-basic-bordered-collapse-one"
                                class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                                role="region" aria-labelledby="hs-bordered-heading-one">
                                <div class="pb-4 px-5">
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Created at: </b><span
                                                class="text-gray-800 usercreated_at"></span></div>
                                    </div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">User
                                            account name: </b><span class="text-gray-800 username"></span></div>
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Department: </b><span
                                                class="text-gray-800 userdepartment"></span></div>
                                        <div class="flex flex-col bg-white p-2 rounded-md"><b
                                                class="text-gray-900">Mobile Number: </b><span
                                                class="text-gray-800 usermobilenum"></span></div>
                                    </div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Email:
                                        </b><span class="text-gray-800 useremail"></span></div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="sticky bottom-0 bg-white border-t p-4 flex justify-end space-x-2 z-10">
                        <div class="hs-tooltip [--trigger:hover] inline-block redirect0tooltip">
                            <button type="button" data-url="{{ url('/task') }}"
                                class="hs-tooltip-toggle flex justify-center items-center text-nowrap px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 w-fit"
                                id="redirect0button">
                                Go to @if (auth()->user()->id === 1)
                                    Noted
                                @elseif(auth()->user()->id === 2)

                                @elseif(auth()->user()->user_type === 'requester')
                                    Verified
                                @endif Tab
                                <span
                                    class="hs-tooltip-content hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity inline-block absolute invisible z-10 py-3 px-4 bg-blue-600 text-sm text-white rounded-lg shadow-md"
                                    role="tooltip">
                                    This button won't mark the notification as a read.
                                </span>
                            </button>
                        </div>
                        @if (auth()->user()->user_type === 'staff' && auth()->user()->oic_admin !== 0)
                            <a href="{{ url('/gsuoic') }}"
                                class="flex justify-center items-center text-nowrap px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 w-fit pointer adminoicbtn">
                                Go to OIC GSU Tab
                            </a>
                        @endif
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600"
                            id="redirectbutton">Go to it's tab</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<!--Datatables -->
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>

<!-- DataTables Buttons JS -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script> <!-- For Excel, CSV -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script> <!-- For Print -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> <!-- For Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script> <!-- For PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script> <!-- For PDF -->
<script>
    window.LaravelData = {
        csrfToken: '{{ csrf_token() }}',
        routes: {
            dataStore: '{{ route('data.store', ':id') }}',
            dataDelete: '{{ url('/delete/:id/:type') }}',
            dataShowAccount: '{{ url('/show/account/{:id}') }}',
            dataArchive: '{{ route('data.archive', ':archivetype') }}',
            dataRestore: '{{ url('/restore/:id/:type') }}',
            dataMarkAsRead: '{{ url('/notifications/:id/mark-as-read') }}',
        }
    };
</script>

</html>
