<form id="ipw-modalForm" {{ $attributes->merge(['class']) }}>
    @csrf
    @method('POST')
    <label for="">In progress work assessment</label>
    <input type="hidden" name="ara_id" id="ipw-ara_id" class="ara_id">
    <input type="hidden" name="sr_id" id="ipw-requester_id" class="sr_id">
    <input type="hidden" name="startpending" id="startpending">
    {{-- <div class="flex flex-row md:flex-col gap-1">
        <div class="mb-4">
            <label for="start" class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" name="start_date" id="startDate" class="ipw-startdate start_date dateInput">
        </div>
        <div class="mb-4">
            <label for="end" class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" name="end_date" id="endDate" class="ipw-enddate end_date dateInput">
        </div>
    </div> --}}
    <div class="mb-4">
        <label for="dropdown1" class="block text-sm font-medium text-gray-700">Select/Type In Progress Work Remarks (Optional)</label>
        <x-customization-content-fetch :category="'inprogressR'" :trigger="'ipwTextarea'" :name="'remarks'" :placeholder="'Type your remarks here...'" />
        {{-- <textarea name="remarks" rows="3" maxlength="100" id="ipwTextarea"
            class="textarea ipw-remarks mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600"
            placeholder="Enter your message"></textarea>
        <p class="textarea-count-display w-full flex justify-end px-3"><span class="charCount">0</span>/100</p> --}}
    </div>
    <div class="flex justify-end space-x-4">
        <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600"
            id="ipwcloseassignedrequest">Close</button>
        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600"
            id="submitassignedrequest">Submit</button>
    </div>
</form>
