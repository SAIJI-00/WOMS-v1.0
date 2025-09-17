<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Summary Report') }}
        </h2>
    </x-slot>
    <div class="flex gap-2 w-full justify-start">
        <button id="filter-summary-button"
            class="flex flex-row justify-center items-center gap-1 border bg-green-600 hover:bg-green-700 text-white p-2 uppercase rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-5 text-white">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
            </svg>
            Filter</button>
    </div>
    <table id="report-table" class="stripe hover" style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
        <thead>
            <th>Control no</th>
            <th>Assigned Month</th>
            <th>Department</th>
            <th>Assigned Personnel</th>
            <th>Service Type</th>
            <th>Assessment Date</th>
            <th>Work Status</th>
            <th>Completed Status</th>
        </thead>
        <tbody>
        </tbody>
    </table>

    <div id="summary-modal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-2xl w-full max-h-screen flex flex-col">
            <!-- Modal Header -->
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Summary Report Filter</h3>
                <button type="button" id="close-summary-report"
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

            <!-- Modal Content -->
            <div class="">
                <div class="border overflow-y-auto text-sm max-h-[30rem] h-full">
                    <div class="grid gap-4 mb-4 grid-cols-1 sm:grid-cols-3">
                        <div class="col-span-1">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">
                                Assigned Month</label>
                            <input type="month" name="month-filter" id="month-filter"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                required="">
                        </div>
                        <div class="col-span-1">
                            <label for="departselection"
                                class="block mb-2 text-sm font-medium text-gray-900">Department</label>
                            <select id="departselection"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5">
                                <option selected="" value="">Select Option</option>
                                <option value="ic">IC</option>
                                <option value="ileeg">ILEEG</option>
                                <option value="iaas">IAAS</option>
                                <option value="ited">ITED</option>
                            </select>
                        </div>
                        {{-- compenent label Assigned Personnel --}}
                        <div class="col-span-1">
                            <label for="assignedPerosnnel"
                                class="text-sm font-medium text-gray-900">Assigned Personnel</label>
                            <x-personnel-fetch />
                        </div>
                        {{-- component label Service Type --}}
                        <div class="col-span-1 sm:col-span-2">
                            <label for="availableServices"
                                class="text-sm font-medium text-gray-900">Available Services</label>
                            <x-fetch-available-service />
                        </div>

                        <div class="col-span-1 sm:col-span-3 acccontainer">
                            <label for="label" class="block mb-2 text-md font-semibold text-gray-900">Assigned
                                Work</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="col-span-1">
                                    <label for="monthAAC" class="block mb-2 text-sm font-medium text-gray-900">
                                        Assessment Month</label>
                                    <input type="month" name="monthAAC" id="monthAAC"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                        required="">
                                </div>

                                <div class="col-span-1">
                                    <label for="summarystatus" class="block mb-2 text-sm font-medium text-gray-900">Work
                                        Status</label>
                                    <select id="summarystatus"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5">
                                        <option selected="" value="">Select Option</option>
                                        <option value="inprogresswork">In Progress Works</option>
                                        <option value="completedwork">Completed Works</option>
                                        <option value="pendingwork">Pending Works</option>
                                        <option value="closed">Closed Works</option>
                                        <option value="major">Major Works</option>
                                    </select>
                                </div>

                                <div class="summarycwStatus col-span-1 hidden">
                                    <label for="summarycwStatus"
                                        class="block mb-2 text-sm font-medium text-gray-900">Completed
                                        Date</label>
                                        <input type="month" name="monthCD" id="monthCD"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                                        required="">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="flex flex-row gap-3">
                        <button id="filterBTN"
                            class="text-white inline-flex items-center bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center gap-2">
                            Filter out
                        </button>
                        <button id="filterClear"
                            class="text-gray-800 inline-flex items-center border bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center gap-2">
                            Clear filter
                        </button>
                    </div>

                </div>
            </div>
        </div>
</x-app-layout>
