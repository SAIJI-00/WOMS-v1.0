<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Pending Request') }}
        </h2>
    </x-slot>
    <input type="hidden" id="user_type" value="{{ Auth::user()->user_type }}">
    <table id="pendingRequests-staff" class="stripe hover" style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
        <thead>
            <tr>
                <th>Control Number</th>
                <th>Created At</th>
                <th>Full Name</th>
                <th>Selected Services</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
    <div id="pending-request-requester-modal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Service Request Assessment</h3>
                <button type="button" id="close-pending-request-requester"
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
</x-app-layout>
