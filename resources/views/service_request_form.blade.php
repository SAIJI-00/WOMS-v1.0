<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl leading-tight">
            {{ __('Service Request Form') }}
        </h2>
    </x-slot>
    <div class="container mx-auto mt-5">
        <form action="{{ route('service_requests.store') }}" method="POST">
            @csrf
            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
            <div class="mb-4">
                <label for="date_need" class="block text-gray-700">Date Needed</label>
                <input type="date" name="date_need" id="date_need" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="mb-4">
                <label for="time_need" class="block text-gray-700">Time Needed</label>
                <input type="time" name="time_need" id="time_need" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="mb-4">
                <label for="service_details" class="block text-gray-700">Service Details</label>
                @foreach($serviceDetails as $serviceDetail)
                    <div class="flex items-center mb-2">
                        <input type="checkbox" name="service_details[]" value="{{ $serviceDetail->id }}" class="mr-2">
                        <label for="service_detail_{{ $serviceDetail->id }}" class="text-gray-700">{{ $serviceDetail->service_name }}</label>
                    </div>
                @endforeach
            </div>
            <div class="mb-4">
                <label for="other_service" class="block text-gray-700">Other Service (if not listed)</label>
                <textarea name="other_service" id="other_service" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700">Description</label>
                <textarea name="description" id="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
            </div>
            <div class="mb-4">
                <label for="location" class="block text-gray-700">location</label>
                <textarea name="location" id="location" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Submit
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

