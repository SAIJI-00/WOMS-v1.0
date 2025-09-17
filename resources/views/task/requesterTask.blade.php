<section>
    <div class="flex">
        <div class="flex bg-gray-100 hover:bg-gray-200 rounded-lg transition p-1 overflow-x-auto">
            <nav class="flex gap-x-1" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none active"
                    id="segment-item-1" aria-selected="true" data-hs-tab="#segment-1" aria-controls="segment-1"
                    role="tab">
                    Pending Request
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-2" aria-selected="false" data-hs-tab="#segment-2" aria-controls="segment-2"
                    role="tab">
                    Verified Request
                </button>
            </nav>
        </div>
    </div>

    <div class="mt-3">
        <div id="segment-1" role="tabpanel" aria-labelledby="segment-item-1">
            <table id="pendingRequests-requester" class="stripe hover"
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
        </div>
        <div id="segment-2" class="hidden" role="tabpanel" aria-labelledby="segment-item-2">
            <table id="verified-request" class="stripe hover"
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
    </div>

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
                {{-- <div class="border overflow-y-auto text-sm request-request-service hidden">
                    <form action="{{ route('service_requests.store') }}" method="POST">
                        <div class="p-4 overflow-y-auto">
                            <div class="space-y-4">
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
                                    <div class="grid grid-cols-2 gap-2 mb-4">
                                        <div>
                                            <label for="date_need" class="block text-gray-700">Date Needed<span class="text-red-600">*</span></label>
                                            <input type="date" name="date_need" id="date_need"
                                                class="dateInput shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                                required>
                                        </div>
                                        <div>
                                            <label for="time_need" class="block text-gray-700">Time Needed <span class="text-red-500 text-sm">(Hours:Minutes AM/PM)</span><span class="text-red-600">*</span></label>
                                            <input type="time" name="time_need" id="time_need"
                                                class="timeInput shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                                required>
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
                                        <label for="description" class="block text-gray-700">Select/Type Description <span class="text-red-600">*</span></label>
                                        <x-customization-content-fetch :category="'description'" :trigger="'#descriptionTextarea'"
                                            :placeholder="'Select Description'" />
                                        <textarea name="description" id="descriptionTextarea"
                                            class="textarea shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                            maxlength="100" rows="3" required></textarea>
                                        <p class="textarea-count-display w-full flex justify-end px-3"><span
                                                class="charCount">0</span>/100</p>
                                    </div>
                                    <div class="mb-4">
                                        <label for="location" class="block text-gray-700">Select/Type location <span class="text-red-600">*</span></label>
                                        <x-customization-content-fetch :category="'location'" :trigger="'#locationTextarea'"
                                            :placeholder="'Select Location'" />
                                        <textarea name="location" id="locationTextarea" maxlength="100" rows="3"
                                            class="textarea shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                            required></textarea>
                                        <p class="textarea-count-display w-full flex justify-end px-3"><span
                                                class="charCount">0</span>/100</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t">
                            <button type="submit"
                                class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
                                Submit
                            </button>
                        </div>
                    </form>

                </div> --}}
            </div>
        </div>
    </div>

    <div id="signed-modal" class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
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
                                    <div class="flex flex-col bg-white p-2 rounded-md"><b
                                            class="text-gray-900">Remarks: </b><span
                                            class="text-gray-800 perRemarks"></span></div>
                                </div>
                                <div class="hs-accordion-group ps-6 sub-pending-accordion hidden"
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
</section>
