<section>
    <div class="flex">
        <div class="flex bg-gray-100 hover:bg-gray-200 rounded-lg transition p-1 overflow-x-auto">
            <nav class="flex gap-x-1" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered relative hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none active"
                    id="segment-item-1" aria-selected="true" data-hs-tab="#segment-1" aria-controls="segment-1"
                    role="tab">
                    Pending Service Request 
                    @switch(auth()->user()->id)
                        @case(1)
                        <x-notification-indicator title="New GSU Evaluated Request" location="out" />
                        @break
                        @case(2)
                        <x-notification-indicator title="New Service Request" location="out" />
                        @break
                    @endswitch
                </button>
                {{-- @switch(auth()->user()->id)
                    @case(1) --}}
                        <button type="button"
                            class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                            id="segment-item-2" aria-selected="false" data-hs-tab="#segment-2" aria-controls="segment-2"
                            role="tab">
                            Noted Service Request
                        </button>
                    {{-- @break

                    @case(2) --}}
                        <button type="button"
                            class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                            id="segment-item-2" aria-selected="false" data-hs-tab="#segment-2" aria-controls="segment-2"
                            role="tab">
                            Reviewed Service Request
                        </button>
                    {{-- @break
                @endswitch --}}
            </nav>
        </div>
    </div>
    <input type="hidden" id="adid" value="2">
    <div class="mt-3">
        <div id="segment-1" role="tabpanel" aria-labelledby="segment-item-1">
            {{-- @switch(auth()->user()->id)
                @case(1) --}}
                    <h1 class="font-semibold text-green-900 text-xl mb-2">Approved Status</h1>
                    <table id="approvedAdminRequests" class="stripe hover"
                        style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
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
                    <h1 class="font-semibold text-green-900 text-xl mb-2">Disapproved Status</h1>
                    <table id="disapprovedAdminRequests" class="stripe hover"
                        style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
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
                {{-- @break

                @case(2) --}}
                    <table id="pendingRequests" class="stripe hover"
                        style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                        <thead>
                            <tr>
                                <th>Control Number</th>
                                <th>Created At</th>
                                <th>Full Name</th>
                                <th>Selected Services</th>
                                <th>Approved/Disapproved</th>
                            </tr>
                        </thead>
                    </table>
                {{-- @break
            @endswitch --}}

            <div id="pending-request-modal"
                class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
                <div class="bg-white rounded-lg p-6 max-w-3xl w-full">
                    <div class="flex justify-between items-center border-b pb-4">
                        <h3 class="text-xl font-semibold">Service Request Assessment</h3>
                    </div>
                    <div class="text-sm mt-4 grid grid-cols-2 overflow-y-auto bg-gray-200 p-2">
                        <div class="overflow-y-auto max-h-[30rem] h-full px-2">
                            <div class="grid grid-cols-2 gap-1 w-full mb-1">
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Request at:
                                    </b><span class="requested_at text-gray-800"></span></div>
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Control no:
                                    </b><span class="control_num text-gray-800"></span></div>
                            </div>
                            <div class="flex flex-col bg-white p-2 rounded-md mb-1"><b class="text-gray-900">Requester
                                    name: </b><span class="name"></span></div>
                            <div class="grid grid-cols-2 gap-1 w-full mb-1">
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Department:
                                    </b><span class="department text-gray-800"></span></div>
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Mobile
                                        Number: </b><span class="mobilenum text-gray-800"></span></div>
                            </div>
                            <div class="grid grid-cols-2 gap-1 w-full mb-1">
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Date needed:
                                    </b><span class="date_need text-gray-800"></span></div>
                                <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Time needed:
                                    </b><span class="time_need text-gray-800"></span></div>
                            </div>
                            <div class="flex flex-col bg-white p-2 rounded-md mb-1"><b class="text-gray-900">Service
                                    Request: </b><span class="selected_services text-gray-800"></span></div>
                            <div class="flex flex-col bg-white p-2 rounded-md mb-1"><b class="text-gray-900">Purpose:
                                </b><span class="description text-gray-800"></span></div>
                            <div class="flex flex-col bg-white p-2 rounded-md mb-1"><b class="text-gray-900">Location:
                                </b><span class="location text-gray-800"></span></div>
                        </div>
                        <div class="overflow-y-auto max-h-[30rem] h-full px-2">
                            <x-approvedform class="approved text-sm hidden" />
                            <x-disapprovedform class="disapproved text-sm hidden" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- @switch(auth()->user()->id)
            @case(1) --}}
                <div id="segment-2" class="hidden" role="tabpanel" aria-labelledby="segment-item-2">
                    <table id="noted-request" class="stripe hover" style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                        <thead>
                            <tr>
                                <th>Control Number</th>
                                <th>Assess At</th>
                                <th>Selected Services</th>
                                <th>Work Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            {{-- @break

            @case(2) --}}
                <div id="segment-2" class="hidden" role="tabpanel" aria-labelledby="segment-item-2">
                    <table id="reviewed-request" class="stripe hover"
                        style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                        <thead>
                            <tr>
                                <th>Control Number</th>
                                <th>Assess At</th>
                                <th>Selected Services</th>
                                <th>Work Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            {{-- @break
        @endswitch --}}
    </div>
    <div id="signed-modal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Service Request Assessment</h3>
                <button type="button" id="close-signed"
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
                <div class="border overflow-y-auto text-sm service-request-details max-h-[30rem] h-full">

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
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b class="text-gray-900">Date
                                            Assess: </b><span class="text-gray-800 admindateassess"></span></div>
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
                                    <div class="flex flex-col bg-white p-2 rounded-md">
                                        <b class="text-gray-900">Remarks: </b>
                                        <span class="text-gray-800 perRemarks"></span>
                                    </div>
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
                                <div class="hs-accordion-group ps-6 sub-complete-accordion hidden"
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
                                                <table id="ipw-withdrawnmaterials" class="stripe hover"
                                                    style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Stocks</th>
                                                            <th>Unit</th>
                                                            <th class="hidden">Action</th>
                                                        </tr>
                                                    </thead>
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
                                            Documentation Images
                                        </button>
                                        <div id="hs-basic-nested-sub-collapse-two"
                                            class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                            role="region" aria-labelledby="hs-basic-nested-sub-heading-two">
                                            <div class="pb-4 px-5">
                                                <div>
                                                    <label for="before_images"
                                                        class="block font-semibold">Before</label>
                                                    <div id="imageGallery-before"
                                                        class="image-gallery-before grid grid-cols-3 gap-2 bg-white p-3">
                                                        <!-- Images for the "before" work phase will be inserted here -->
                                                    </div>
                                                    <label for="after_images"
                                                        class="block font-semibold mt-4">After</label>
                                                    <div id="imageGallery-after"
                                                        class="image-gallery-after grid grid-cols-3 gap-2 bg-white p-3">
                                                        <!-- Images for the "after" work phase will be inserted here -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
