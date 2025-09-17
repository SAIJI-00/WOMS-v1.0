<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Customized Remarks') }}
        </h2>
    </x-slot>
    <div class="flex gap-2 w-full justify-end">
        <button id="add-custom-button"
            class="flex flex-row justify-center items-center gap-1 border bg-gray-300 hover:bg-gray-400 text-gray-800 p-2 uppercase rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-gray-700">
                <path fill-rule="evenodd"
                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z"
                    clip-rule="evenodd" />
            </svg>
            Create Customize defaults</button>
    </div>
    <div class="flex">
        <div class="flex bg-gray-100 hover:bg-gray-200 rounded-lg transition p-1 overflow-x-auto">
            <nav class="flex gap-x-1" aria-label="Tabs" role="tablist" aria-orientation="horizontal">
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none active"
                    id="segment-item-1" aria-selected="true" data-hs-tab="#segment-1" aria-controls="segment-1"
                    role="tab">
                    Approved Remarks
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-2" aria-selected="false" data-hs-tab="#segment-2" aria-controls="segment-2"
                    role="tab">
                    Disapproved Remarks
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-3" aria-selected="false" data-hs-tab="#segment-3" aria-controls="segment-3"
                    role="tab">
                    In Progress Work Remarks
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-4" aria-selected="false" data-hs-tab="#segment-4" aria-controls="segment-4"
                    role="tab">
                    Completed Work Remarks
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-5" aria-selected="false" data-hs-tab="#segment-5" aria-controls="segment-5"
                    role="tab">
                    Pending Work Remarks
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-6" aria-selected="false" data-hs-tab="#segment-6" aria-controls="segment-6"
                    role="tab">
                    Closed Work Remarks
                </button>
                <button type="button"
                    class="hs-tab-active:bg-nav-hovered hs-tab-active:text-white hs-tab-active: hs-tab-active: py-3 px-4 inline-flex items-center gap-x-2 bg-transparent text-sm text-gray-500 whitespace-nowrap hover:text-gray-700 focus:outline-none focus:text-gray-700 font-medium rounded-lg hover:hover:text-green-600 disabled:opacity-50 disabled:pointer-events-none"
                    id="segment-item-7" aria-selected="false" data-hs-tab="#segment-7" aria-controls="segment-7"
                    role="tab">
                    Major/Repair Work Remarks
                </button>
            </nav>
        </div>
    </div>

    <div class="mt-3">
        <div id="segment-1" role="tabpanel" aria-labelledby="segment-item-1">
            <table id="customizationtable-approved" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Created At</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-2" class="hidden" role="tabpanel" aria-labelledby="segment-item-2">
            <table id="customizationtable-disapproved" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Created At</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-3" class="hidden" role="tabpanel" aria-labelledby="segment-item-3">
            <table id="customizationtable-ipw" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Created At</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-4" class="hidden" role="tabpanel" aria-labelledby="segment-item-4">
            <table id="customizationtable-clw" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Created At</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-5" class="hidden" role="tabpanel" aria-labelledby="segment-item-5">
            <table id="customizationtable-pw" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Created At</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-6" class="hidden" role="tabpanel" aria-labelledby="segment-item-6">
            <table id="customizationtable-cw" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Created At</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div id="segment-7" class="hidden" role="tabpanel" aria-labelledby="segment-item-7">
            <table id="customizationtable-mw" class="stripe hover"
                style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                <thead>
                    <tr>
                        <th>Created At</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div id="customized-remark-modal"
        class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold">Edit Customized Remark</h3>
                <button type="button" id="close-customized-remark"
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
                <form id="edit-custom-form"
                    class="flex flex-col gap-2 overflow-y-auto text-sm service-request-details">
                    @csrf
                    @method('POST')
                    <label for="add-custom-form" class="text-gray-700 text-base mb-4">Update</label>
                    <input type="hidden" name="id" id="custom_id">
                    <textarea name="content" id="remarks" cols="30" rows="3" maxlength="115"
                        class="resize-none rounded-md" placeholder="write updated remark..."></textarea>
                    <div class="flex justify-end w-full">
                        <button type="submit"
                            class="p-2 bg-green-600 hover:bg-green-700 text-white rounded-md uppercase">Update</button>
                    </div>
                </form>
                <x-add-customization-form class="add-custom hidden" :type="'requestremark'" :options="[
                    'approvedR' => 'Approved Remarks',
                    'disapprovedR' => 'Disapproved Remarks',
                    'inprogressR' => 'In Progress Work Remarks',
                    'completedworkR' => 'Completed Work Remarks',
                    'pendingworkR' => 'Pending Work Remarks',
                    'closedworkR' => 'Closed Work Remarks',
                    'majorworkR' => 'Major/Repair Remarks',
                ]" />
            </div>
        </div>
    </div>
</x-app-layout>
