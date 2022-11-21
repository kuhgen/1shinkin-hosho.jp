<x-admin-layout>

    @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif

</x-admin-layout>
