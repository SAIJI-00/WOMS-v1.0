<form action="{{ route('service_requests.store') }}" method="POST" {{ $attributes->merge(['class']) }}
    class="max-h-full overflow-hidden flex flex-col bg-white border shadow-sm rounded-xl pointer-events-auto">
    <div class="flex justify-between items-center py-3 px-4 border-b">
        <h3 id="hs-scroll-inside-body-modal-label" class="font-bold text-gray-800">
            Submit New Service Request
        </h3>
        <button type="button"
            class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none"
            aria-label="Close" data-hs-overlay="#hs-scroll-inside-body-modal">
            <span class="sr-only">Close</span>
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M18 6 6 18"></path>
                <path d="m6 6 12 12"></path>
            </svg>
        </button>
    </div>
    <div class="p-4 overflow-y-auto">
        <div class="space-y-4">
            <div>
                @csrf
                <input type="hidden" name="user_id" id="user_id" value="{{ auth()->user()->id }}">
                <p class="text-red-600 bg-red-50 p-2 rounded-md text-sm text-justify">
                    <strong>NOTE:</strong> The requester must be aware that their request for administrative services follows a <strong>‘first-come, first-served scheduling’</strong> system and is subject to the availability of personnel and materials. They are also expected to evaluate the services rendered by responding to the <strong>GSU’s client satisfaction survey</strong> once the requested work is complete.
                </p>
                <div class="grid grid-cols-2 gap-1 w-full">
                    <div class="flex flex-col bg-white p-2 rounded-md">
                        <label for="date_need" class="block text-gray-700">Date Needed<span class="text-red-600">*</span></label>
                        <input type="date" name="date_need" id="date_need"
                            class="dateInput shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            required>
                    </div>
                    <div class="flex flex-col bg-white p-2 rounded-md">
                        <label for="time_need" class="block text-gray-700">Time Needed<span class="text-red-600">*</span></label>
                        <input type="time" name="time_need" id="time_need"
                            class="timeInput shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            required>
                        <p class="text-red-500 text-sm uppercase">(Hours:Minutes AM/PM)</p>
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
                    <x-customization-content-fetch :category="'description'" :trigger="'#descriptionTextarea1'" :name="'description'" :placeholder="'Please specify the description of the requested service..'" :required="true"/>
                    {{-- <textarea name="description" id="descriptionTextarea1"
                        class="textarea shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        maxlength="100" rows="3" required></textarea>
                    <p class="textarea-count-display w-full flex justify-end px-3"><span class="charCount">0</span>/100
                    </p> --}}
                </div>
                <div class="mb-4">
                    <label for="location" class="block text-gray-700">Location<span class="text-red-600">*</span></label>
                    <x-customization-content-fetch :category="'location'" :trigger="'#locationTextarea1'" :name="'location'" :placeholder="'Please specify the location of the requested service..'" :required="true"/>
                    {{-- <textarea name="location" id="locationTextarea1" maxlength="100" rows="3"
                        class="textarea shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required></textarea>
                    <p class="textarea-count-display w-full flex justify-end px-3"><span class="charCount">0</span>/100
                    </p> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t">
        <button type="button"
            class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none"
            data-hs-overlay="#hs-scroll-inside-body-modal">
            Close
        </button>
        <button type="submit"
            class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
            Submit
        </button>
    </div>
</form>
