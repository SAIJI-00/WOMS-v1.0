<form id="cw-modalForm" {{ $attributes->merge(['class']) }}>
    @csrf
    @method('POST')
    <label for="">Closed work assessment</label>
    <input type="hidden" name="ara_id" id="cw-ara_id" class="ara_id">
    <input type="hidden" name="sr_id" id="cw-requester_id" class="sr_id">
    <div class="mb-4">
        <label for="dropdown1" class="block text-sm font-medium text-gray-700">Select/Type Closed Work Remarks</label>
        <x-customization-content-fetch :category="'closedworkR'" :trigger="'cwTextarea'" :name="'remarks'" :placeholder="'Type your remarks here...'" />
        {{-- <textarea name="remarks" rows="3" maxlength="100" id="cwTextarea"
            class="textarea cw-remarks mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600"
            placeholder="Enter your message"></textarea>
        <p class="textarea-count-display w-full flex justify-end px-3"><span class="charCount">0</span>/100</p> --}}
    </div>
    <div class="flex justify-end space-x-4">
        <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600"
            id="cwcloseassignedrequest">Close</button>
        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600"
            id="submitassignedrequest">Submit</button>
    </div>
</form>
