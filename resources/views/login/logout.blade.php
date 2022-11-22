<x-app-layout>
    
    <x-slot name="title">ログアウト</x-slot>

    <div class="container">
        <div class="margin-vert-60px margin-top-0px">

            @if (session('message'))
                <p class="large-text-large text-center text-weight-500">{{ session('message') }}</p>
            @endif
           
        </div>
    </div>
</x-app-layout>
