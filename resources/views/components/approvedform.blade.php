<form id="modalForm-approved" action="{{ route('admin-request-assessment.store') }}" {{ $attributes->merge(['class']) }}>
    @csrf
    @method('POST')
    <h1 class="py-1 px-3 bg-white text-gray-800 text-base mb-2 rounded-md uppercase font-semibold">Approved Assessment
    </h1>
    <input type="hidden" name="type" value="approved">
    <input type="hidden" name="service_request_id" id="service_request_id" class="service_request_id">
    <input type="hidden" class="exetype" name="exetype">
    <x-personnel-fetch />
    <div class="mb-2 p-2 bg-white rounded-md">
        <select id="pleveldropdown" name="priority_level"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600">
            <option value="" disabled selected>Priority Level</option>
            <option value="Low Level">Low Level</option>
            <option value="Medium Level">Medium Level</option>
            <option value="High Level">High Level</option>
        </select>
    </div>
    <div class="mb-2 p-2 bg-white rounded-md">
        <select id="wcomplexitydropdown" name="work_complexity"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600">
            <option value="" disabled selected>Work Complexity</option>
            <option value="Simple (2days)">Simple (2days)</option>
            <option value="Medium (7 days)">Medium (7 days)</option>
            <option value="Complex (20 days)">Complex (20 days)</option>
        </select>
    </div>
    <div class="mb-2 p-2 bg-white rounded-md">
        <label for="dropdown1" class="block text-sm font-medium text-gray-700">Approve Remarks</label>
        <x-customization-content-fetch :category="'approvedR'" :trigger="'approvedTextarea'" :name="'remarks'" :placeholder="'Type your remarks here...'"/>
        {{-- <textarea name="remarks" rows="3" maxlength="100" id="approvedTextarea"
            class="textarea mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600"
            placeholder="Enter your message"></textarea>
        <p class="textarea-count-display w-full flex justify-end px-3"><span class="charCount">0</span>/100</p> --}}
    </div>
    <div class="sticky bottom-0 bg-white border-t p-2 flex justify-end space-x-2 z-10 rounded-md">
        <button type="button"
            class="px-4 py-2 bg-gray-100 text-gray-800 rounded-md hover:bg-gray-300 hover:text-gray-950"
            id="closeapproved">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-600"
            id="submitapproved">
            @if (auth()->user()->id === 1)
                Submit to Assigned Personnel
            @else
                Submit to Admin
            @endif
        </button>
    </div>
</form>

