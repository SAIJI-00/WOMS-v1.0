<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Manage Service') }}
        </h2>
    </x-slot>
    <div class="flex gap-2 w-full justify-end">
        <button id="add-addservice-button"
            class="flex flex-row justify-center items-center gap-1 border bg-gray-300 hover:bg-gray-400 text-gray-800 p-2 uppercase rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-gray-700">
                <path fill-rule="evenodd"
                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z"
                    clip-rule="evenodd" />
            </svg>
            Create New Service</button>
    </div>
    <table id="serviceTable" class="stripe hover" style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
        <thead>
            <tr>
                <th>Service name</th>
                <th>Description</th>
                <th>Create At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data will be filled dynamically -->
        </tbody>
    </table>
    <div id="add-service-form-modal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Manage Services</h3>
                <button type="button" id="close-service-form"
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
            <div class="mt-4 overflow-y-auto">
                <form id="add-service-form" class="flex flex-col gap-2 overflow-y-auto text-sm service-request-details">
                    @csrf
                    @method('POST')
                    <label for="add-service-form" class="label-service text-gray-700 text-base mb-4"></label>
                    <input type="hidden" name="id" id="service_id">
                    <input type="text" name="service_name" id="service_name" placeholder="Service Name.">
                    <textarea name="service_description" id="service_description" cols="30" rows="3" maxlength="115"
                        class="resize-none rounded-md" placeholder="Write service description..."></textarea>
                    <div class="flex justify-end w-full">
                        <button type="submit"
                            class="p-2 bg-green-600 hover:bg-green-700 text-white rounded-md uppercase">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
