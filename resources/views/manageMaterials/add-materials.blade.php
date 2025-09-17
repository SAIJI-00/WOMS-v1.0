<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Add Materials') }}
        </h2>
    </x-slot>
    <div class="flex gap-2 w-full justify-end">
        <button type="button" id="materialmodaltrigger"
            class="flex flex-row justify-center items-center gap-1 border bg-gray-300 hover:bg-gray-400 text-gray-800 p-2 uppercase rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-gray-700">
                <path fill-rule="evenodd"
                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z"
                    clip-rule="evenodd" />
            </svg>
            Add Materials</button>
    </div>
    <table id="availableMaterialTable" class="table table-striped">
        <thead>
            <tr>
                <th>Material Name</th>
                <th>Stocks</th>
                <th>Unit</th>
                <th>Create At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <div id="add-material-modal" class="fixed flex inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-4xl w-full">
            <div class="flex justify-between items-center border-b pb-4">
                <h3 class="text-xl font-semibold" id="modal-title">Add New Material</h3>
            </div>
            <div>
                <x-material-form />
                <x-material-edit-form />
            </div>
        </div>
    </div>
</x-app-layout>
