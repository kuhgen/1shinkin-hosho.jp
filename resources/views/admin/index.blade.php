<x-app-layout>

    @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif
    <p>{{ Auth::guard('administrators')->user()->user_id }}</p>

</x-app-layout>
