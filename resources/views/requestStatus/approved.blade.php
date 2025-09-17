<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold sm:text-xl text-sm leading-tight text-nowrap">
            {{ __('Approved Request') }}
        </h2>
    </x-slot>
    <input type="hidden" id="user_type" value="{{ Auth::user()->user_type }}">
    <div class="flex">
        <div class="flex bg-gray-100 hover:bg-gray-200 rounded-lg transition p-1 overflow-x-auto">
            <nav class="flex gap-x-1" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none active"
                    id="segment-item-1" aria-selected="true" data-hs-tab="#segment-1" aria-controls="segment-1"
                    role="tab">
                    Assigned Request <x-notification-indicator title="Assigned Work" location="in" />
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-2" aria-selected="false" data-hs-tab="#segment-2" aria-controls="segment-2"
                    role="tab">
                    In Progress <x-notification-indicator title="In Progress Work" location="in" />
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-3" aria-selected="false" data-hs-tab="#segment-3" aria-controls="segment-3"
                    role="tab">
                    Pending Work <x-notification-indicator title="Pending Work" location="in" />
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-4" aria-selected="false" data-hs-tab="#segment-4" aria-controls="segment-4"
                    role="tab">
                    Closed Work <x-notification-indicator title="Closed Work" location="in" />
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-5" aria-selected="false" data-hs-tab="#segment-5" aria-controls="segment-5"
                    role="tab">
                    Major/Repair Work <x-notification-indicator title="Major/Repair Work" location="in" />
                </button>
                @if (auth()->user()->user_type != 'requester')
                    <button type="button"
                        class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                        id="segment-item-6" aria-selected="false" data-hs-tab="#segment-6" aria-controls="segment-6"
                        role="tab">
                        Cancelled Request <x-notification-indicator title="Cancelled" location="in" />
                    </button>
                @endif
            </nav>
        </div>
    </div>

    <div class="mt-3">
        <div id="segment-1" role="tabpanel" aria-labelledby="segment-item-1">
            <table id="assignedreq-table-display" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Control Number</th>
                        <th>Assigned At</th>
                        <th>Assigned To</th>
                        <th>Selected Services</th>
                        <th>Priority Level</th>
                        <th>Work Complexity</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-2" class="hidden" role="tabpanel" aria-labelledby="segment-item-2">
            <table id="inprogress-table-display" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Control Number</th>
                        <th>Assessed At</th>
                        <th>Service</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-3" class="hidden" role="tabpanel" aria-labelledby="segment-item-3">
            <table id="pendingwork-table-display" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Control Number</th>
                        <th>Assessed At</th>
                        <th>Service</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-4" class="hidden" role="tabpanel" aria-labelledby="segment-item-4">
            <table id="closedwork-table-display" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Control Number</th>
                        <th>Assessed At</th>
                        <th>Service</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-5" class="hidden" role="tabpanel" aria-labelledby="segment-item-5">
            <table id="majorwork-table-display" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Control Number</th>
                        <th>Assessed At</th>
                        <th>Service</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        @if (auth()->user()->user_type != 'requester')
            <div id="segment-6" class="hidden" role="tabpanel" aria-labelledby="segment-item-6">

                <table id="servicerequestArchive" class="stripe hover"
                    style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                    <thead>
                        <tr>
                            <th>Control no.</th>
                            <th>Services</th>
                            <th>Request At</th>
                            <th>Cancelled At</th>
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
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 6 6 18"></path>
                                    <path d="m6 6 12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="mt-3 overflow-y-auto max-h-[30rem] h-full rs-modal-container">
                            <div class="pb-4 px-5">
                                <div class="grid grid-cols-2 gap-1 w-full">
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Request at:
                                        </b><span class="text-gray-800 requested_at"></span></div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Control no:
                                        </b><span class="text-gray-800 control_num"></span></div>
                                </div>
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Requester
                                        name:
                                    </b><span class="text-gray-800 name"></span></div>
                                <div class="grid grid-cols-2 gap-1 w-full">
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Department:
                                        </b><span class="text-gray-800 department"></span></div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Mobile
                                            Number:
                                        </b><span class="text-gray-800 mobilenum"></span></div>
                                </div>
                                <div class="grid grid-cols-2 gap-1 w-full">
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Date
                                            needed:
                                        </b><span class="text-gray-800 date_need"></span></div>
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Time
                                            needed:
                                        </b><span class="text-gray-800 time_need"></span></div>
                                </div>
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Service
                                        Request:
                                    </b><span class="text-gray-800 selected_services"></span></div>
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Purpose:
                                    </b><span class="text-gray-800 description"></span></div>
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Location:
                                    </b><span class="text-gray-800 location"></span></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @endif
    </div>

    <div id="approved-modal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Service Request Assessment</h3>
                <button type="button" id="close-approved-request-requester"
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
                        <div class="hs-accordion bg-white border -mt-px first:rounded-t-lg last:rounded-b-lg active"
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

                        <div class="hs-accordion bg-white border -mt-px first:rounded-t-lg last:rounded-b-lg active"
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

                        <div class="hs-accordion bg-white border -mt-px first:rounded-t-lg last:rounded-b-lg active"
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
                                <div class="hs-accordion-group ps-6 sub-pending-accordion"
                                    data-hs-accordion-always-open="">
                                    <div class="hs-accordion" id="hs-basic-nested-sub-heading-one">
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
                                                <table class="table w-full">
                                                    <thead>
                                                        <tr>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Description
                                                            </th>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Quantity</th>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Unit</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="neeedmaterials-approvedtab"></tbody>
                                                </table>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="hs-accordion" id="hs-basic-nested-sub-heading-two">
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
                                                            <th class="px-2 py-1 bg-green-600 text-white">Description
                                                            </th>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Quantity</th>
                                                            <th class="px-2 py-1 bg-green-600 text-white">Unit</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="neeedskilledpersonnel-approvedtab"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-y-auto text-sm max-h-[30rem] h-full request-request-service hidden">
                    <form action="{{ route('service_requests.store') }}" method="POST">
                        <div class="px-2">
                            <div class="">
                                <div>
                                    @csrf
                                    <input type="hidden" name="user_id" id="user_id"
                                        value="{{ auth()->user()->id }}">
                                    <p class="text-red-600 bg-red-50 p-2 rounded-md text-sm mb-2 text-justify">
                                        <strong>NOTE:</strong> The requester must be aware that their request for
                                        administrative services follows a <strong>‘first-come, first-served
                                            scheduling’</strong> system and is subject to the availability of personnel
                                        and materials. They are also expected to evaluate the services rendered by
                                        responding to the <strong>GSU’s client satisfaction survey</strong> once the
                                        requested work is complete.
                                    </p>
                                    <div class="grid grid-cols-2 gap-1 w-full">
                                        <div class="flex flex-col bg-white p-2 rounded-md">
                                            <label for="date_need" class="block text-gray-700">Date Needed<span
                                                    class="text-red-600">*</span></label>
                                            <input type="date" name="date_need" id="date_need"
                                                class="dateInput shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                                required>
                                        </div>
                                        <div class="flex flex-col bg-white p-2 rounded-md">
                                            <label for="time_need" class="block text-gray-700">Time Needed<span
                                                    class="text-red-600">*</span></label>
                                            <input type="time" name="time_need" id="time_need"
                                                class="timeInput shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                                required>
                                            <p class="text-red-500 text-sm">(Hours:Minutes AM/PM)</p>
                                        </div>
                                    </div>
                                    <x-service-detail-fetch />
                                    <div class="mb-4">
                                        <label for="other_service" class="block text-gray-700">Other Service (if not
                                            listed)</label>
                                        <textarea name="other_service" id="other_service"
                                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label for="description" class="block text-gray-700">Description<span class="text-red-600">*</span></label>
                                        <x-customization-content-fetch :category="'description'" :trigger="'#descriptionTextarea'" :name="'description'" :placeholder="'Please specify the description of the requested service..'" :required="true"/>
                                        {{-- <textarea name="description" id="descriptionTextarea"
                                            class="textarea shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                            maxlength="100" rows="3" required></textarea>
                                        <p class="textarea-count-display w-full flex justify-end px-3"><span
                                                class="charCount">0</span>/100</p> --}}
                                    </div>
                                    <div class="mb-4">
                                        <label for="location" class="block text-gray-700">Location<span class="text-red-600">*</span></label>
                                        <x-customization-content-fetch :category="'location'" :trigger="'#locationTextarea'" :name="'location'" :placeholder="'Please specify the location of the requested service..'" :required="true"/>
                                        {{-- <textarea name="location" id="locationTextarea" maxlength="100" rows="3"
                                            class="textarea shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                            required></textarea>
                                        <p class="textarea-count-display w-full flex justify-end px-3"><span
                                                class="charCount">0</span>/100</p> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t">
                            <button type="submit"
                                class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
                                Submit
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="index1">
    <input type="hidden" id="index2">
    <input type="hidden" id="index3">
    <input type="hidden" id="index4">
</x-app-layout>
