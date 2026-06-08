<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

   @if(auth()->user()->hasRole('admin'))
    <h1>Admin Dashboard</h1>
@endif
</x-app-layout>
