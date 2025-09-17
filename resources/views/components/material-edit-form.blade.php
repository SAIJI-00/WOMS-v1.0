<form id="material-edit-modalForm" {{ $attributes->merge(['class']) }}>
    @csrf
    @method('PUT')
    <label for="material_name">Material Name</label>
    <input type="hidden" id="material_id" name="material_id" class="material_id form-input w-full mb-4">
    <input type="text" id="material_name" name="material_name" class="material_name form-input w-full mb-4" required>

    <label for="material_stocks">Stocks</label>
    <input type="number" id="material_stocks" name="material_stocks" class="material_stocks form-input w-full mb-4" required>

    <label for="material_unit">Unit</label>
    <input type="text" id="material_unit" name="material_unit" class="material_unit form-input w-full mb-4" required>

    <div class="flex justify-end mt-4">
        <button type="button" id="close-edit-material-modal" class="bg-gray-600 hover:bg-gray-700 text-white p-3 mr-2">Close</button>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white p-3">Submit</button>
    </div>
</form>