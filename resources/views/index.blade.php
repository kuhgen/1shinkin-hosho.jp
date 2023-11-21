<x-app-layout>
    

    {{-- @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif --}}

    <div class="bd-header">
        <div class="bd-header-content">
            <div class="margin-vert-30px large-margin-vert-90px">
                <div class="bd-headline">
                    <h1 class="bd-title">信用金庫専用<br>WEBページ</h1>
                    <div class="bd-title-bar"><span class="bd-title-bar-line"></span><span
                            class="bd-title-bar-line"></span><span class="bd-title-bar-line"></span></div>
                </div>
            </div>
        </div>
        <div class="bd-header-img-wrap"><img src="/static_assets/images/header_image.png" alt=""
                class="bd-header-img"></div>
    </div>

    <div class="bd-content">
        <div class="container">

            <div class="margin-vert-50px large-margin-vert-75px">
                <x-header-a text="デジタルブック"></x-header-a>
                <div class="margin-vert-20px large-margin-vert-40px">
                    <x-card>
                        <x-header-b text="保証業務取扱要領"></x-header-b>
                        <div class="margin-vert-20px large-margin-vert-40px">
                            <div class="large-display-flex">
                                <div class="large-margin-right-60px">
                                    <div class="display-flex margin-vert-20px margin-top-0px">
                                        <div
                                            class="max-width-60px large-max-width-100px margin-horizon-10px margin-right-20px large-margin-right-40px">
                                            <img src="/static_assets/images/book.png" alt="" srcset=""
                                                class="img-responsive">
                                        </div>
                                        <div class="flex-grow ">
                                            <p class="text-weight-500 text-xsmall large-text-large margin-vert-0px">
                                                保証業務取扱要領のデジタルブックを掲載しています。</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-auto margin-left-auto">
                                    <div class="text-center">
                                        <x-button href="{{ route('digitalbook.guideline', [ 'bankCode' => $bank_code ] ) }}" text="詳細はこちら">
                                            <x-slot:after><svg class="component-button-icon-svg"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">
                                                    <path
                                                        d="M63.38,3C30.03,3,3,30.03,3,63.38s27.03,60.38,60.38,60.38,60.38-27.03,60.38-60.38S96.73,3,63.38,3Zm22.47,64.73l-28.99,24.85c-.91,.78-2.03,1.17-3.14,1.17-1.36,0-2.71-.57-3.67-1.68-1.74-2.03-1.5-5.08,.52-6.81l24.71-21.19-24.7-21.16c-2.03-1.73-2.26-4.78-.53-6.81,1.74-2.03,4.78-2.26,6.81-.53l28.99,24.83c1.07,.92,1.69,2.26,1.69,3.67s-.61,2.75-1.68,3.67Z" />
                                                </svg></x-slot>
                                        </x-button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-card>
                </div>
                <div class="margin-vert-20px large-margin-vert-40px">
                    <x-card>
                        <x-header-b text="個人向けローン保証制度Q&A集等"></x-header-b>
                        <div class="margin-vert-20px large-margin-vert-40px">
                            <div class="large-display-flex">
                                <div class="large-margin-right-60px">
                                    <div class="display-flex margin-vert-20px margin-top-0px">
                                        <div
                                            class="max-width-60px large-max-width-100px margin-horizon-10px margin-right-20px large-margin-right-40px">
                                            <img src="/static_assets/images/book.png" alt="" srcset=""
                                                class="img-responsive">
                                        </div>
                                        <div class="flex-grow ">
                                            <p class="text-weight-500 text-xsmall large-text-large margin-vert-0px">
                                                個人向けローン保証制度Q&A集、消費者ローン代位弁済請求の手続のデジタルブックを掲載しています。</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-auto margin-left-auto">
                                    <div class="text-center">
                                        <x-button type href="{{ route('digitalbook.faq', [ 'bankCode' => $bank_code ] ) }}" text="詳細はこちら">
                                            <x-slot:after><svg class="component-button-icon-svg"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">
                                                    <path
                                                        d="M63.38,3C30.03,3,3,30.03,3,63.38s27.03,60.38,60.38,60.38,60.38-27.03,60.38-60.38S96.73,3,63.38,3Zm22.47,64.73l-28.99,24.85c-.91,.78-2.03,1.17-3.14,1.17-1.36,0-2.71-.57-3.67-1.68-1.74-2.03-1.5-5.08,.52-6.81l24.71-21.19-24.7-21.16c-2.03-1.73-2.26-4.78-.53-6.81,1.74-2.03,4.78-2.26,6.81-.53l28.99,24.83c1.07,.92,1.69,2.26,1.69,3.67s-.61,2.75-1.68,3.67Z" />
                                                </svg></x-slot>
                                        </x-button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-card>
                </div>
            </div>
            <!--
            <div class="margin-vert-50px large-margin-vert-75px">
                <x-header-a text="AIチャットサポート" type="fourth"></x-header-a>
                <div class="margin-vert-20px large-margin-vert-40px">
                    <x-card type="fourth">
                        <x-header-b text="AIチャットサポート"></x-header-b>
                        <div class="margin-vert-20px large-margin-vert-40px">
                            <div class="large-display-flex">
                                <div class="large-margin-right-60px">
                                    <div class="display-flex margin-vert-20px margin-top-0px">
                                        <div
                                            class="max-width-60px large-max-width-100px margin-horizon-10px  margin-right-20px large-margin-right-40px">
                                            <img src="/static_assets/images/chatbot.png" alt=""
                                                srcset="" class="img-responsive">
                                        </div>
                                        <div class="flex-grow">
                                            <p class="text-weight-500 text-xsmall large-text-large margin-vert-0px">
                                                消費者ローンの保証制度等について、チャットボットでお問合せいただけます。</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-auto margin-left-auto">
                                    <div class="text-center">
                                        <x-button button-type="sixth" href="{{ route('chatbot.index', ['bankCode' => $bank_code] ) }}"
                                            text="詳細はこちら">
                                            <x-slot:after><svg class="component-button-icon-svg"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">
                                                    <path
                                                        d="M63.38,3C30.03,3,3,30.03,3,63.38s27.03,60.38,60.38,60.38,60.38-27.03,60.38-60.38S96.73,3,63.38,3Zm22.47,64.73l-28.99,24.85c-.91,.78-2.03,1.17-3.14,1.17-1.36,0-2.71-.57-3.67-1.68-1.74-2.03-1.5-5.08,.52-6.81l24.71-21.19-24.7-21.16c-2.03-1.73-2.26-4.78-.53-6.81,1.74-2.03,4.78-2.26,6.81-.53l28.99,24.83c1.07,.92,1.69,2.26,1.69,3.67s-.61,2.75-1.68,3.67Z" />
                                                </svg></x-slot>
                                        </x-button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-card>
                </div>
            </div>
            -->
            <div class="margin-vert-50px large-margin-vert-75px">
                <x-header-a text="シミュレーション" type="secondary"></x-header-a>
                <div class="margin-vert-20px large-margin-vert-40px">
                    <x-card type="secondary">
                        <x-header-b text="住宅ローン保証料シミュレーション（一括払型）"></x-header-b>
                        <div class="margin-vert-20px large-margin-vert-40px">
                            <div class="large-display-flex">
                                <div class="large-margin-right-60px">
                                    <div class="display-flex margin-vert-20px margin-top-0px">
                                        <div
                                            class="max-width-60px large-max-width-100px margin-horizon-10px  margin-right-20px large-margin-right-40px">
                                            <img src="/static_assets/images/simulation.png" alt=""
                                                srcset="" class="img-responsive">
                                        </div>
                                        <div class="flex-grow">
                                            <p class="text-weight-500 text-xsmall large-text-large margin-vert-0px">
                                                住宅ローン実行時に徴求する一括払型の保証料を試算することができます。</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-auto margin-left-auto">
                                    <div class="text-center">
                                        <x-button button-type="secondary" href="{{ route('simulation.index', [ 'bankCode' => $bank_code ] ) }}"
                                            text="詳細はこちら">
                                            <x-slot:after><svg class="component-button-icon-svg"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">
                                                    <path
                                                        d="M63.38,3C30.03,3,3,30.03,3,63.38s27.03,60.38,60.38,60.38,60.38-27.03,60.38-60.38S96.73,3,63.38,3Zm22.47,64.73l-28.99,24.85c-.91,.78-2.03,1.17-3.14,1.17-1.36,0-2.71-.57-3.67-1.68-1.74-2.03-1.5-5.08,.52-6.81l24.71-21.19-24.7-21.16c-2.03-1.73-2.26-4.78-.53-6.81,1.74-2.03,4.78-2.26,6.81-.53l28.99,24.83c1.07,.92,1.69,2.26,1.69,3.67s-.61,2.75-1.68,3.67Z" />
                                                </svg></x-slot>
                                        </x-button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-card>
                </div>
            </div>

            <div class="margin-vert-50px large-margin-vert-75px">
                <x-header-a text="動画" type="third"></x-header-a>
                <div class="margin-vert-20px large-margin-vert-40px">
                    <x-card type="third">
                        <x-header-b text="動画コンテンツ一覧"></x-header-b>
                        <div class="margin-vert-20px large-margin-vert-40px">
                            <div class="large-display-flex">
                                <div class="large-margin-right-60px">
                                    <div class="display-flex margin-vert-20px margin-top-0px">
                                        <div
                                            class="max-width-60px large-max-width-100px margin-horizon-10px  margin-right-20px large-margin-right-40px">
                                            <img src="/static_assets/images/movie.png" alt=""
                                                srcset="" class="img-responsive">
                                        </div>
                                        <div class="flex-grow">
                                            <p class="text-weight-500 text-xsmall large-text-large margin-vert-0px">
                                                動画コンテンツをダウンロードすることができます。</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-auto margin-left-auto">
                                    <div class="text-center">
                                        <x-button button-type="fifth" href="{{ route('movie.index', [ 'bankCode' => $bank_code ] ) }}"
                                            text="詳細はこちら">
                                            <x-slot:after><svg class="component-button-icon-svg"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128">
                                                    <path
                                                        d="M63.38,3C30.03,3,3,30.03,3,63.38s27.03,60.38,60.38,60.38,60.38-27.03,60.38-60.38S96.73,3,63.38,3Zm22.47,64.73l-28.99,24.85c-.91,.78-2.03,1.17-3.14,1.17-1.36,0-2.71-.57-3.67-1.68-1.74-2.03-1.5-5.08,.52-6.81l24.71-21.19-24.7-21.16c-2.03-1.73-2.26-4.78-.53-6.81,1.74-2.03,4.78-2.26,6.81-.53l28.99,24.83c1.07,.92,1.69,2.26,1.69,3.67s-.61,2.75-1.68,3.67Z" />
                                                </svg></x-slot>
                                        </x-button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-card>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>