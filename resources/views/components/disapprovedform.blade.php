<form id="modalForm-disapproved" action="{{ route('admin-request-assessment.store') }}" method="POST"
    {{ $attributes->merge(['class']) }}>
    @csrf
    @method('POST')
    <h1 class="py-1 px-3 bg-white text-gray-800 text-base mb-2 rounded-md uppercase font-semibold">Disapproved Assessment
    </h1>
    <input type="hidden" name="type" value="disapproved">
    <input type="hidden" name="service_request_id" id="service_request_id" class="service_request_id">
    <input type="hidden" class="exetype" name="exetype">
    <div class="mb-4 p-2 bg-white rounded-md">
        <x-customization-content-fetch :category="'disapprovedR'" :trigger="'disapprovedTextarea'" :name="'remarks'" :placeholder="'Type your remarks here...'"/>
        {{-- <textarea name="remarks" rows="3" maxlength="100" id="disapprovedTextarea"
            class="textarea mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            placeholder="Enter your message"></textarea>
        <p class="textarea-count-display w-full flex justify-end px-3"><span class="charCount">0</span>/100</p> --}}
    </div>
    <div class="sticky bottom-0 bg-white border-t p-2 flex justify-end space-x-2 z-10 rounded-md">
        <button type="button"
            class="px-4 py-2 bg-gray-100 text-gray-800 rounded-md hover:bg-gray-300 hover:text-gray-950"
            id="closedisapproved">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-600"
            id="submitdisapproved">
            @if (auth()->user()->id === 1)
                Accept GSU Assessment
            @else
                Submit to Admin
            @endif
        </button>
    </div>
</form>
