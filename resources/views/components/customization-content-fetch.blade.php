@props([
    'trigger' => '',
    'placeholder' => '',
    'name' => '',
    'required' => false,
])

<div
    x-data="{
        search: '',
        filtered: [],
        showSuggestions: false,
        contents: @js($contents),
        maxChars: 100,
        warningLimit: 80,
        selectSuggestion(content) {
            this.search = content;
            this.showSuggestions = false;
        },
        updateFiltered() {
            const query = this.search.toLowerCase();
            this.filtered = this.contents.filter(item =>
                item.content.toLowerCase().includes(query)
            );
            this.showSuggestions = this.filtered.length > 0 && query.length > 0;
        }
    }"
    class="relative w-full"
>
    <!-- Textarea with conditional red border -->
    <textarea
        name="{{ $name }}"
        id="{{ $trigger }}"
        x-model="search"
        @input="updateFiltered"
        :maxlength="maxChars"
        rows="4"
        :class="search.length >= warningLimit 
                ? 'mt-1 block w-full border-red-500 focus:ring-red-500 focus:border-red-500 rounded-md shadow-sm' 
                : 'mt-1 block w-full border-gray-300 focus:ring-green-500 focus:border-green-500 rounded-md shadow-sm'"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
    ></textarea>

    <!-- Scrollable suggestions -->
    <ul
        x-show="showSuggestions"
        @click.outside="showSuggestions = false"
        class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-40 overflow-y-auto"
    >
        <template x-for="(content, index) in filtered" :key="index">
            <li
                @click="selectSuggestion(content.content)"
                class="px-4 py-2 cursor-pointer hover:bg-green-100"
                x-text="content.content"
            ></li>
        </template>
    </ul>

    <!-- Character counter with warning -->
    <div class="mt-1 text-sm text-right">
        <span
            :class="search.length >= warningLimit ? 'text-red-600 font-semibold' : 'text-gray-600'"
            x-text="`${search.length} / ${maxChars} characters`"
        ></span>
    </div>
</div>
