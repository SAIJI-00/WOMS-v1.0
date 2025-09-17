<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div>
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (auth()->user()->user_type === 'admin')
                <input type="hidden" id="oic" value="true">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('Set Office Incharge') }}
                            </h2>
                        </header>
                        <table id="staffAccTbleAcpt" class="stripe hover mt-3"
                            style="width:100%; padding-top: 1em;  padding-bottom: 1em;">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Admin</th>
                                    <th>GSU</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be filled dynamically -->
                            </tbody>
                        </table>
                    </section>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-gray-900">
                        {{ __('Backup Data') }}
                    </h2>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
