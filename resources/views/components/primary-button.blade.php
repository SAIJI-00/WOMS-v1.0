<button {{ $attributes->merge(['type' => 'submit', 'class' => 'text-center px-4 py-2 bg-green-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600 focus:bg-green-300 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-300 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
