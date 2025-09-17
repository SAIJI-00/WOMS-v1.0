<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl leading-tight">
            {{ __('Manage Accounts') }}
        </h2>
    </x-slot>
    <div class="flex gap-2 w-full justify-end">
        <button id="add-newaccount-button"
            class="flex flex-row justify-center items-center gap-1 border bg-gray-200 hover:bg-gray-300 text-gray-800 p-2 uppercase rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-gray-700">
                <path fill-rule="evenodd"
                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z"
                    clip-rule="evenodd" />
            </svg>
            Create New Account</button>
    </div>
    <div class="flex border">
        <div class="flex bg-gray-100 hover:bg-gray-200 rounded-lg transition p-1 overflow-x-auto">
            <nav class="flex gap-x-1" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
                <button type="button"
                    class="relative hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none active"
                    id="segment-item-1" aria-selected="true" data-hs-tab="#segment-1" aria-controls="segment-1"
                    role="tab">
                    Requester Accounts
                    <x-notification-indicator title="Requester" location="in" />
                </button>
                <button type="button"
                    class="relative hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-2" aria-selected="false" data-hs-tab="#segment-2" aria-controls="segment-2"
                    role="tab">
                    Staff Accounts
                    <x-notification-indicator title="Staff" location="in" />
                </button>
                <button type="button"
                    class="relative hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-3" aria-selected="false" data-hs-tab="#segment-3" aria-controls="segment-3"
                    role="tab">
                    Personnel Accounts
                    <x-notification-indicator title="Personnel" location="in" />
                </button>
            </nav>
        </div>
    </div>

    <div class="mt-3">
        <div id="segment-1" role="tabpanel" aria-labelledby="segment-item-1">
            <h1 class="font-semibold text-gray-900">Pending Accounts</h1>
            <table id="requesterAccTblePen" class="stripe hover"
            style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Create At</th>
                        <th>User type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be filled dynamically -->
                </tbody>
            </table>
            <h1 class="font-semibold text-gray-900">Active Accounts</h1>
            <table id="requesterAccTbleAcpt" class="stripe hover"
            style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Create At</th>
                        <th>User type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be filled dynamically -->
                </tbody>
            </table>
        </div>
        <div id="segment-2" class="hidden" role="tabpanel" aria-labelledby="segment-item-2">
            <h1 class="font-semibold text-gray-900">Pending Accounts</h1>
            <table id="staffAccTblePen" class="stripe hover"
            style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Create At</th>
                        <th>User type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be filled dynamically -->
                </tbody>
            </table>
            <h1 class="font-semibold text-gray-900">Active Accounts</h1>
            <table id="staffAccTbleAcpt" class="stripe hover"
            style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Create At</th>
                        <th>User type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be filled dynamically -->
                </tbody>
            </table>
        </div>
        <div id="segment-3" class="hidden" role="tabpanel" aria-labelledby="segment-item-3">
            <h1 class="font-semibold text-gray-900">Pending Accounts</h1>
            <table id="personnelAccTblePen" class="stripe hover"
            style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Create At</th>
                        <th>User type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be filled dynamically -->
                </tbody>
            </table>
            <h1 class="font-semibold text-gray-900">Active Accounts</h1>
            <table id="personnelAccTbleAcpt" class="stripe hover"
            style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Create At</th>
                        <th>User type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be filled dynamically -->
                </tbody>
            </table>
        </div>
    </div>

    <div id="accountdetailsModal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 flex items-center justify-center w-full p-4 overflow-x-hidden overflow-y-auto bg-gray-900 bg-opacity-50">
        <div class="relative w-full max-w-md bg-white rounded-lg shadow-lg">
            <!-- Modal content -->
            <div class="p-5">
                <!-- Modal Header -->
                <div class="flex items-center justify-between border-b pb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Account Details</h3>
                    <button id="closeModal" class="text-gray-500 hover:bg-gray-200 rounded-full p-1">
                        <svg class="w-5 h-5" fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <!-- Modal Body -->
                <div class="py-4 text-gray-800 text-sm flex flex-col gap-y-2">
                    <p><b>User account name: </b><span class="name"></span></p>
                    <p><b>Email: </b><span class="email"></span></p>
                    <p><b>Department: </b><span class="department"></span></p>
                    <p><b>Mobile number: </b><span class="mobilenum"></span></p>
                </div>
                <!-- Modal Footer -->
                <div class="flex justify-end border-t pt-4">
                    <button id="accountdetailsModalClose"
                        class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800">
                        Close</button>
                </div>
            </div>
        </div>
    </div>
    <div id="add-newaccount-form-modal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Create New Account</h3>
                <button type="button" id="close-newaccount-form"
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

            <div class="mt-4 overflow-y-auto">
                <form id="userForm" enctype="multipart/form-data">
                    @method('POST')
                    @csrf
                    <x-register-account />
                    <div class="w-full p-2 justify-end items-center flex">
                        <x-primary-button class="ms-4">
                            {{ __('Register') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
