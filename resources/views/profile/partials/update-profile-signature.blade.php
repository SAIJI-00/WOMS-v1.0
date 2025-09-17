<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('E-Signature') }}
        </h2>
        <p class="text-sm text-red-700 bg-red-100 p-2 rounded-sm">
            <span class="font-bold">Note:</span> After entering new details in the field, you must click the save button to update the information.
        </p>    
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your electronic signature.") }}
        </p>
    </header>

    <form method="POST" id="uploadForm" action="{{ route('signature.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6 grid grid-cols-1 sm:grid-cols-2 gap-x-2">
        @csrf
        @method('patch')
        <div>
            <input type="file" name="e_signature" id="e_signature" accept=".png" required>
            <x-input-error class="mt-2" :messages="$errors->get('e_signature')" />
            <p id="result" class="text-sm text-red-600 space-y-1"></p>
        </div> 
        <div class="flex sm:col-span-2 col-span-1">
            <x-primary-button>
                {{ __('Save') }}
            </x-primary-button>
            @if (session('status') === 'signature-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
                   class="text-base text-green-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
    
</section>
