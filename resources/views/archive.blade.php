<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl leading-tight">
            {{ __('Archive') }}
        </h2>
    </x-slot>
    @if (auth()->user()->user_type != 'requester')
        <div class="flex">
            <div class="flex bg-gray-100 hover:bg-gray-200 rounded-lg transition p-1 overflow-x-auto">
                <nav class="flex gap-x-1" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
                    <button type="button"
                        class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none active"
                        id="segment-item-1" aria-selected="true" data-hs-tab="#segment-1" aria-controls="segment-1"
                        role="tab">
                        Accounts
                    </button>
                    <button type="button"
                        class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                        id="segment-item-2" aria-selected="false" data-hs-tab="#segment-2" aria-controls="segment-2"
                        role="tab">
                        Materials
                    </button>
                    <button type="button"
                        class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                        id="segment-item-3" aria-selected="false" data-hs-tab="#segment-3" aria-controls="segment-3"
                        role="tab">
                        Services
                    </button>
                    <button type="button"
                        class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                        id="segment-item-4" aria-selected="false" data-hs-tab="#segment-4" aria-controls="segment-4"
                        role="tab">
                        Customization
                    </button>
                </nav>
            </div>
        </div>

        <div class="mt-3">
            <div id="segment-1" role="tabpanel" aria-labelledby="segment-item-1">
                <table id="accountArchive" class="stripe hover"
                    style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Deleted At</th>
                            <th>User type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be filled dynamically -->
                    </tbody>
                </table>
            </div>
            <div id="segment-2" class="hidden" role="tabpanel" aria-labelledby="segment-item-2">
                <table id="materialsArchive" class="stripe hover"
                    style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                    <thead>
                        <tr>
                            <th>Material Name</th>
                            <th>Stock</th>
                            <th>Material Unit</th>
                            <th>Deleted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be filled dynamically -->
                    </tbody>
                </table>
            </div>
            <div id="segment-3" class="hidden" role="tabpanel" aria-labelledby="segment-item-3">
                <table id="serviceArchive" class="stripe hover"
                    style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                    <thead>
                        <tr>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Deleted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be filled dynamically -->
                    </tbody>
                </table>
            </div>
            <div id="segment-4" class="hidden" role="tabpanel" aria-labelledby="segment-item-4">
                <table id="customizationArchive" class="stripe hover"
                    style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Content</th>
                            <th>Deleted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be filled dynamically -->
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <input type="hidden" id="user_type" value="{{ Auth::user()->user_type }}">
        <table id="servicerequestArchive" class="stripe hover" style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
            <thead>
                <tr>
                    <th>Control no.</th>
                    <th>Services</th>
                    <th>Request At</th>
                    <th>Deleted At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be filled dynamically -->
            </tbody>
        </table>
        <div id="service-request-archive-modal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Service Request Assessment</h3>
                <button type="button" id="close-service-request-archive"
                    class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none">
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="mt-3 overflow-y-auto max-h-[30rem] h-full rs-modal-container">
                <div class="pb-4 px-5">
                    <div class="grid grid-cols-2 gap-1 w-full">
                        <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Request at:
                            </b><span class="text-gray-800 requested_at"></span></div>
                        <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Control no:
                            </b><span class="text-gray-800 control_num"></span></div>
                    </div>
                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Requester name:
                        </b><span class="text-gray-800 name"></span></div>
                    <div class="grid grid-cols-2 gap-1 w-full">
                        <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Department:
                            </b><span class="text-gray-800 department"></span></div>
                        <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Mobile Number:
                            </b><span class="text-gray-800 mobilenum"></span></div>
                    </div>
                    <div class="grid grid-cols-2 gap-1 w-full">
                        <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Date needed:
                            </b><span class="text-gray-800 date_need"></span></div>
                        <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Time needed:
                            </b><span class="text-gray-800 time_need"></span></div>
                    </div>
                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Service Request:
                        </b><span class="text-gray-800 selected_services"></span></div>
                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Purpose: </b><span
                            class="text-gray-800 description"></span></div>
                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Location: </b><span
                            class="text-gray-800 location"></span></div>
                </div>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
