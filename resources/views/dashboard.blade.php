<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            <form id="filterForm">
                <label for="startDateChart">Start Date:</label>
                <input type="date" id="startDateChart" name="startDate">
                <label for="endDateChart">End Date:</label>
                <input type="date" id="endDateChart" name="endDate">
                <label for="timeLineChart">Time Line:</label>
                <select id="timeLineChart" name="timeLine">
                    <option value="day">Day</option>
                    <option value="month">Month</option>
                    <option value="year">Year</option>
                </select>
                <button type="submit"
                    class="bg-nav-normal hover:bg-nav-hovered p-2 rounded-md text-white uppercase">Filter</button>
            </form>
        </div>
    </div>
    @if (auth()->user()->user_type === 'staff' || auth()->user()->user_type === 'admin')
        <h1 class="text-base uppercase text-gray-800 font-semibold rounded-md">
            Total accounts each users
        </h1>

        <!-- Card Grid -->
        <div class="grid grid-cols-4 lg:items-center rounded-xl gap-2">
            <!-- Card -->
            <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6 text-green-800">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
                <div class="flex flex-col">
                    <h4 class="text-gray-800 mb-1">Admin</h4>
                    <div class="flex gap-x-1">
                        <p class="text-green-800 font-semibold text-3xl admin-accept count">
                            00
                        </p>
                    </div>
                    <div class="flex flex-row gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-4 text-red-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <p class="text-red-600 text-sm">Pending: <span class="admin-pending count">00</span></p>
                    </div>
                </div>
            </div>
            <!-- End Card -->

            <!-- Card -->
            <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6 text-green-800">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
                <div class="flex flex-col">
                    <h4 class="text-gray-800 mb-1">Staff</h4>
                    <div class="flex gap-x-1">
                        <p class="text-green-800 font-semibold text-3xl staff-accept count">
                            00
                        </p>
                    </div>
                    <div class="flex flex-row gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-4 text-red-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <p class="text-red-600 text-sm">Pending: <span class="staff-pending count">00</span></p>
                    </div>
                </div>
            </div>
            <!-- End Card -->

            <!-- Card -->
            <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6 text-green-800">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
                <div class="flex flex-col">
                    <h4 class="text-gray-800 mb-1">Personnel</h4>
                    <div class="flex gap-x-1">
                        <p class="text-green-800 font-semibold text-3xl personnel-accept count">
                            00
                        </p>
                    </div>
                    <div class="flex flex-row gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-4 text-red-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <p class="text-red-600 text-sm">Pending: <span class="personnel-pending count">00</span></p>
                    </div>
                </div>
            </div>
            <!-- End Card -->

            <!-- Card -->
            <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6 text-green-800">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
                <div class="flex flex-col">
                    <h4 class="text-gray-800 mb-1">Requester</h4>
                    <div class="flex gap-x-1">
                        <p class="text-green-800 font-semibold text-3xl requester-accept count">
                            00
                        </p>
                    </div>
                    <div class="flex flex-row gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-4 text-red-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <p class="text-red-600 text-sm">Pending: <span class="requester-pending count">00</span></p>
                    </div>
                </div>
            </div>
            <!-- End Card -->

        </div>
        <!-- End Card Grid -->
    @endif
    @if (auth()->user()->user_type === 'personnel')
        <!-- Card Grid -->
        <div class="grid grid-cols-4 lg:items-center rounded-xl gap-2">
            <!-- Card -->
            <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6 text-green-800">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
                <div class="flex flex-col">
                    <h4 class="text-gray-800 mb-1">Unevaluated/Assigned Work</h4>
                    <div class="flex gap-x-1">
                        <p class="text-green-800 font-semibold text-3xl count unevaluated-request">
                            00
                        </p>
                    </div>
                </div>
            </div>
            <!-- End Card -->

            <!-- Card -->
            <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6 text-green-800">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
                <div class="flex flex-col">
                    <h4 class="text-gray-800 mb-1">Evaluated Work</h4>
                    <div class="flex gap-x-1">
                        <p class="text-green-800 font-semibold text-3xl count evaluated-request">
                            00
                        </p>
                    </div>
                </div>
            </div>
            <!-- End Card -->

            <!-- Card -->
            <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6 text-blue-800">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                <div class="flex flex-col">
                    <h4 class="text-gray-800 mb-1">In Progress Work</h4>
                    <div class="flex gap-x-1">
                        <p
                            class="text-blue-800 font-semibold text-3xl personnel-assessment-count personnel-assessment-inprogess">
                            00
                        </p>
                    </div>
                </div>
            </div>
            <!-- End Card -->

            <!-- Card -->
            <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6 text-yellow-700">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <div class="flex flex-col">
                    <h4 class="text-gray-800 mb-1">Pending Work</h4>
                    <div class="flex gap-x-1">
                        <p
                            class="text-yellow-700 font-semibold text-3xl personnel-assessment-count personnel-assessment-pending">
                            00
                        </p>
                    </div>
                </div>
            </div>
            <!-- End Card -->

        </div>
        <!-- End Card Grid -->
    @endif

    @if (auth()->user()->user_type !== 'personnel')
        <h1 class="text-base uppercase text-gray-800 font-semibold rounded-md">
            Request Assessment (Admin)
        </h1>

        <div class="grid grid-cols-4 w-full gap-2">
            <!-- Card Grid -->
            <div class="grid grid-rows-3 lg:items-center rounded-xl gap-2">
                <!-- Card -->
                <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 text-yellow-700">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <div class="flex flex-col">
                        <h4 class="text-yellow-800 mb-1">Pending Request</h4>
                        <div class="flex gap-x-1">
                            <p
                                class="text-yellow-800 font-semibold text-3xl service-request-count service-request-pending">
                                00
                            </p>
                        </div>
                    </div>
                </div>
                <!-- End Card -->

                <!-- Card -->
                <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 text-green-800">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>

                    <div class="flex flex-col">
                        <h4 class="text-green-800">Approved Request</h4>
                        <div class="text-xs text-green-800 mb-1">/ Assigned Request</div>
                        <div class="flex gap-x-1">
                            <p
                                class="text-green-800 font-semibold text-3xl service-request-count service-request-approved">
                                00
                            </p>
                        </div>
                    </div>
                </div>
                <!-- End Card -->

                <!-- Card -->
                <div class="flex flex-row gap-2 p-4 bg-white rounded-md shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 text-red-800">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>

                    <div class="flex flex-col">
                        <h4 class="text-red-800 mb-1">Disapproved Request</h4>
                        <div class="flex gap-x-1">
                            <p
                                class="text-red-800 font-semibold text-3xl service-request-count service-request-disapproved">
                                00
                            </p>
                        </div>
                    </div>
                </div>
                <!-- End Card -->
            </div>
            <!-- End Card Grid -->
            <div id="chartContainer" class="bg-white w-full col-span-3">
                <!-- Apex chart will be rendered here -->
            </div>
        </div>
    @endif

    <h1 class="text-base uppercase text-gray-800 font-semibold rounded-md">
        Request Assessment (Personnel)
    </h1>

    <div class="grid grid-cols-3 gap-2">
        <div class="flex flex-col w-full gap-2 col-span-2">
            <!-- Card Grid -->
            <div class="grid grid-cols-4 lg:items-center rounded-xl gap-2">
                @if (auth()->user()->user_type !== 'personnel')
                    <div class="flex flex-row gap-2 p-2 bg-white rounded-md shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-5 text-blue-800">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <div class="flex flex-col">
                            <h4 class="text-blue-800 mb-1 text-sm">In Progress Work</h4>
                            <div class="flex gap-x-1">
                                <p
                                    class="text-blue-800 font-semibold text-xl personnel-assessment-count personnel-assessment-inprogess">
                                    00
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-row gap-2 p-2 bg-white rounded-md shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <div class="flex flex-col">
                            <h4 class="text-yellow-800 mb-1 text-sm">Pending Work</h4>
                            <div class="flex gap-x-1">
                                <p
                                    class="text-yellow-800 font-semibold text-xl personnel-assessment-count personnel-assessment-pending">
                                    00
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="flex flex-row gap-2 p-2 bg-white rounded-md shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 text-red-600">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>

                    <div class="flex flex-col">
                        <h4 class="text-red-800 mb-1 text-sm">Closed Work</h4>
                        <div class="flex gap-x-1">
                            <p
                                class="text-red-800 font-semibold text-xl personnel-assessment-count personnel-assessment-close">
                                00
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-row gap-2 p-2 bg-white rounded-md shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 text-orange-800">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>

                    <div class="flex flex-col">
                        <h4 class="text-orange-800 mb-1 text-sm">Major/Repair Work</h4>
                        <div class="flex gap-x-1">
                            <p
                                class="text-orange-800 font-semibold text-xl personnel-assessment-count personnel-assessment-major">
                                00
                            </p>
                        </div>
                    </div>
                </div>

            </div>
            <!-- End Card Grid -->
            <div id="chartContainer3" class="bg-white w-full h-full">
                <!-- Apex chart will be rendered here -->
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <!-- Card Grid -->
            <div class="grid grid-cols-3 lg:items-center rounded-xl gap-1 bg-white p-1">

                <div class="flex flex-col gap-1 p-2 rounded-md shadow-sm pr-3 w-full">
                    <h4 class="text-blue-800 text-sm">Early</h4>
                    <div class="flex gap-x-1 bg-blue-100 rounded-md p-1">
                        <p class="text-blue-800 font-semibold pl-3 e">
                            00
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-1 p-2 rounded-md shadow-sm pr-3 w-full">
                    <h4 class="text-green-800 text-sm">On Time</h4>
                    <div class="flex gap-x-1 bg-green-100 rounded-md p-1">
                        <p class="text-green-800 font-semibold pl-3 o">
                            00
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-1 p-2 rounded-md shadow-sm pr-3 w-full">
                    <h4 class="text-red-800 text-sm">Late</h4>
                    <div class="flex gap-x-1 bg-red-100 rounded-md p-1">
                        <p class="text-red-800 font-semibold pl-3 l">
                            00
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-1 p-2 rounded-md shadow-sm pr-3 w-full col-span-3">
                    <h4 class="text-gray-800 text-sm">Total Completed Work</h4>
                    <div class="flex gap-x-1 bg-gray-100 rounded-md p-1">
                        <p class="text-gray-800 font-semibold pl-3 t">
                            00
                        </p>
                    </div>
                </div>
            </div>
            <!-- End Card Grid -->
            <div id="chartContainer1" class="bg-white p-2">
                <!-- Apex chart will be rendered here -->
            </div>
        </div>
    </div>
    <div class="w-full bg-white rounded-md p-3">
        <h2 class="text-base text-gray-800 font-semibold rounded-md mb-3">
            Service Rank and Totals
        </h2>
        <!-- Add overflow control here -->
        <table id="service-count-table" class="stripe hover"
            style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Totals</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

</x-app-layout>
