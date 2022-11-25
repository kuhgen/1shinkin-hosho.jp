<x-app-layout>
    
    <x-slot name="title">ログイン</x-slot>

    <div class="container">
        <div class="margin-vert-60px margin-top-0px">

            {{-- @if (session('message'))
                <p class="large-text-large text-center text-weight-500">{{ session('message') }}</p>
            @endif --}}
            <p class="large-text-large text-center text-weight-500">しんきん保証基金のホームページに<br class="large-display-none">アクセスいただきありがとうございます。<br>
                ユーザーID・パスワードを入力し、<br class="large-display-none">ログインしてください。</p>
            <p class="display-block text-xsmall large-text-small line-height-xtight text-center text-weight-500">
                ※ユーザーID・パスワードをお忘れの方は、自金庫の<br class="large-display-none">消費者ローンご担当部門までご確認ください。</p>
            <div class="margin-vert-30px large-margin-vert-60px">
                <x-card type="tertiary">
                    <h1 class="text-center text-medium large-text-4xlarge margin-vert-15px large-margin-vert-30px">
                        信用金庫専用WEBページ</h1>

                    @error('login')
                        <p class="text-center text-color-ff4141">{{ $message }}</p>
                    @enderror

                    <form method="POST" action="{{route('login')}}">
                        @csrf

                    <div class="large-max-width-600px margin-horizon-auto">
                        <div class="margin-vert-20px large-margin-vert-20px">
                            <label
                                class="large-text-xlarge text-weight-500 margin-vert-10px large-margin-vert-10px display-block">ユーザーID</label>
                            <input type="text" class="large-text-3xlarge text-weight-500 width-full"
                                placeholder="ユーザーID" name="user_id" value="{{ old('user_id') }}">
                                @error('user_id')
                                    <p>{{ $message }}</p>
                                @enderror
                        </div>
                        <div class="margin-vert-20px large-margin-vert-20px">

                            <label
                                class="large-text-xlarge text-weight-500 margin-vert-10px large-margin-vert-10px display-block">パスワード</label>
                            <input class="large-text-3xlarge text-weight-500 width-full"
                                placeholder="パスワード" type="password" name="password" value="{{ old('password') }}">
                                @error('password')
                                    <p>{{ $message }}</p>
                                @enderror
                        </div>
                    </div>
                    <div class="margin-vert-20px large-margin-vert-40px text-center">
                        <div class="large-max-width-300px margin-horizon-auto">
                            <x-button type="submit" element='button' text="ログイン" class="width-full">
                                <x-slot:after><svg class="component-button-icon-svg" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 128 128">
                                        <path
                                            d="M63.38,3C30.03,3,3,30.03,3,63.38s27.03,60.38,60.38,60.38,60.38-27.03,60.38-60.38S96.73,3,63.38,3Zm22.47,64.73l-28.99,24.85c-.91,.78-2.03,1.17-3.14,1.17-1.36,0-2.71-.57-3.67-1.68-1.74-2.03-1.5-5.08,.52-6.81l24.71-21.19-24.7-21.16c-2.03-1.73-2.26-4.78-.53-6.81,1.74-2.03,4.78-2.26,6.81-.53l28.99,24.83c1.07,.92,1.69,2.26,1.69,3.67s-.61,2.75-1.68,3.67Z" />
                                    </svg></x-slot>
                            </x-button>
                        </div>
                    </div>

                    </form>

                </x-card>
            </div>
        </div>
    </div>
</x-app-layout>
