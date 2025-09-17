<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Task Management') }}
        </h2>
    </x-slot>
    @if (Auth::user()->user_type == 'personnel')
        @include('task.personnelTask')
    @elseif (Auth::user()->user_type == 'admin')
        @include('task.adminTask')
    @elseif (Auth::user()->user_type == 'requester')
        @include('task.requesterTask')
    @elseif (Auth::user()->user_type == 'staff')
        @include('task.staffTask')
    @endif
</x-app-layout>
