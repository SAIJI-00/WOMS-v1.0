<x-app-layout>
<h2 {{ $attributes->merge(['class' => 'font-semibold text-xl text-gray-800 leading-tight uppercase']) }}>
    @auth
        @if (Route::has('dashboard'))
            {{ __('Dashboard') }}
        @elseif(Route::has('pending-requests'))
            {{ __('Pending Request') }}
        @endif
    @endauth
</h2>
<x-app-layout>