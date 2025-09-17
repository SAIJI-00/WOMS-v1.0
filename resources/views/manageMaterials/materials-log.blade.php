<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Materials Log') }}
        </h2>
    </x-slot>
    <table id="WithdrawnMaterialsTable" class="table table-striped">
        <thead>
            <tr>
                <th>Withdraw By</th>
                <th>Material Name</th>
                <th>Deducted</th>
                <th>Units</th>
                <th>Withdraw At</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</x-app-layout>
