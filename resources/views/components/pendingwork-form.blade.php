<form id="pw-modalForm" {{ $attributes->merge(['class']) }}>
    @csrf
    @method('POST')
    <label for="">Pending work assessment</label>
    <input type="hidden" name="ara_id" id="pw-ara_id" class="ara_id">
    <input type="hidden" name="sr_id" id="pw-requester_id" class="sr_id">
    <input type="hidden" name="markstartpending" id="markstartpending" class="markstartpending">
    <div class="flex flex-row gap-2">
        <div class="mb-4">
            <label for="start" class="block text-sm font-medium text-gray-700">Target Start Date</label>
            <input type="date" name="start_date" id="startDate" class="pw-startdate start_date dateInput">
        </div>
        <div class="mb-4">
            <label for="end" class="block text-sm font-medium text-gray-700">Target End Date</label>
            <input type="date" name="end_date" id="endDate" class="pw-enddate end_date dateInput">
        </div>
    </div>
    <div class="mb-4">
        <label for="end" class="block text-sm font-medium text-gray-700">Need Type</label>
        <select name="need_type" id="need_type" class="pw-needtype">
            <option value="" selected disabled>Select need type</option>
            <option value="materials">Materials</option>
            <option value="skilledpersonnels">Skilled Personnels</option>
        </select>
    </div>
    <div class="mb-4">
        <label for="description" class="pw-qty block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" id="description" cols="30" rows="3" class="pw-description"></textarea>
    </div>
    <div class="mb-4">
        <label for="qty" class="block text-sm font-medium text-gray-700">Quantity</label>
        <input type="number" name="quantity" id="quantity" class="pw-qty">
    </div>
    <div class="mb-4">
        <label for="unit" class="block text-sm font-medium text-gray-700">Unit</label>
        <input type="text" name="unit" id="unit" class="pw-unit">
    </div>
    <button class="bg-green-600 hover:bg-green-700 p-2 rounded-md mb-1 text-white" type="button" id="needsBtn">Add to the table</button>
    <div class="mb-4">
        <table class="table w-full">
            <thead>
                <tr>
                    <th class="px-2 py-1 bg-green-600 text-white">Description</th>
                    <th class="px-2 py-1 bg-green-600 text-white">Quantity</th>
                    <th class="px-2 py-1 bg-green-600 text-white">Unit</th>
                    <th class="px-2 py-1 bg-green-600 text-white">Action</th>
                </tr>
            </thead>
            <tbody id="neeedmaterials"></tbody>
        </table>
    </div>
    <div class="mb-4">
        <table class="table w-full">
            <thead>
                <tr>
                    <th class="px-2 py-1 bg-green-600 text-white">Description</th>
                    <th class="px-2 py-1 bg-green-600 text-white">Quantity</th>
                    <th class="px-2 py-1 bg-green-600 text-white">Unit</th>
                    <th class="px-2 py-1 bg-green-600 text-white">Action</th>
                </tr>
            </thead>
            <tbody id="neeedskilledpersonnel"></tbody>
        </table>
    </div>
    <div class="mb-4">
        <label for="dropdown1" class="block text-sm font-medium text-gray-700">Select/Type Pending Work Remarks</label>
        <x-customization-content-fetch :category="'majorworkR'" :trigger="'pwTextarea'" :name="'remarks'" :placeholder="'Type your remarks here...'" />
        {{-- <textarea name="remarks" rows="3" maxlength="100" id="pwTextarea"
            class="textarea pw-remarks mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600"
            placeholder="Enter your message"></textarea>
        <p class="textarea-count-display w-full flex justify-end px-3"><span class="charCount">0</span>/100</p> --}}
    </div>
    <div class="flex justify-end space-x-4 bg-white">
        <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600"
            id="pwcloseassignedrequest">Close</button>
        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600"
            id="submitassignedrequest">Submit</button>
    </div>
</form>
