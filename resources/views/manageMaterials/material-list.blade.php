<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Material List') }}
        </h2>
    </x-slot>
    <table id="availableMaterialTable-personnel" class="table table-striped">
        <thead>
            <tr>
                <th>Material Name</th>
                <th>Stocks</th>
                <th>Unit</th>
                <th>Create At</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</x-app-layout>
