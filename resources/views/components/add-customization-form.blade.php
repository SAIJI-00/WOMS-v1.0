@props(['options' => [], 'selectedCategory' => null, 'type' => null]) {{-- Pass options and a selected value --}}

<form id="add-custom-form" {{ $attributes->merge(['class']) }}
    class="flex flex-col overflow-y-auto text-sm service-request-details border">
    @csrf
    @method('POST')
    <label for="add-custom-form" class="text-gray-700 text-base mb-4">Create</label>
    {{-- Hidden Input for Type --}}
    <input type="hidden" name="type" id="type" value="{{ $type }}">

    {{-- Dynamic Select Options --}}
    <select name="category" id="type-select" class="rounded-md w-full mb-4">
        <option value="" selected disabled>Select Category</option>
        @foreach ($options as $key => $label)
            <option value="{{ $key }}" {{ $key == $selectedCategory ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>

    {{-- Textarea for Remarks --}}
    <textarea name="content" id="remarks" cols="30" rows="3" maxlength="115" class="resize-none rounded-md"
        placeholder="Write new remark..."></textarea>

    {{-- Submit Button --}}
    <div class="flex justify-end w-full">
        <button type="submit" class="p-2 bg-green-600 hover:bg-green-700 text-white rounded-md uppercase">Save</button>
    </div>
</form>
