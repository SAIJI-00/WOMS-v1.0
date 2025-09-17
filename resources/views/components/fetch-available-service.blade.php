<div class="mb-2 p-2 bg-white rounded-md">
    <select id="available-services" name="services_id"
        class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600">
        <option value="" disabled selected> Available Services</option>
        @foreach ($availabelService as $availabelServices)
            <option value="{{ $availabelServices->id }}">{{ $availabelServices->service_name}}</option>
        @endforeach
    </select>
</div>