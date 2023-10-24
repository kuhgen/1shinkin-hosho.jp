<x-app-layout>

    <x-slot name="title">動画コンテンツ一覧</x-slot>

    <div class="container">
        <div class="margin-vert-25px large-margin-vert-50px">
            <x-header-a text="動画コンテンツ一覧"></x-header-a>
            <p>動画コンテンツをダウンロードすることができます。</p>
        </div>

        <div class="margin-vert-50px large-margin-vert-100px margin-top-0px">

            <div class="margin-vert-20px large-margin-vert-40px">
                <x-card type="third">
                    <div class="margin-vert-20px large-margin-vert-40px">
                        <div class="large-display-flex">
                            <div class="large-margin-right-60px">
                                <div class="display-flex margin-vert-20px margin-top-0px">
                                    <div
                                        class="max-width-60px large-max-width-250px margin-horizon-10px  margin-right-20px large-margin-right-40px">
                                        <div class="movie-thumbnail">
                                            <img src="/static_assets/images/movie/thumbnail_01.png" alt=""
                                                srcset="" class="img-responsive">
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <p class="large-text-3xlarge text-weight-500 margin-vert-0px">
                                            2023年12月　住宅ローン保証制度改正のポイント</p>
                                        <p class="text-weight-500 text-xsmall large-text-large margin-vert-10px large-margin-vert-20px">
                                            住宅ローン保証制度改正と住宅ローン利用者専用ローン（住宅サポートローン・住宅サポートローンワイド）の新設にかかる説明動画です。＜15分54秒＞</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex-auto margin-left-auto">
                            <div class="text-right">
                                <x-button button-type="fifth" data-download data-size="61.8MB" data- href="/static_assets/video/202312hoshoseidokaiseidouga.mp4" download="2023年12月保証制度改正動画"
                                    text="ダウンロードする">
                                    <x-slot:after>
                                        <svg class="component-button-icon-svg" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 128 128">
                                            <path
                                                d="m64,.64C29.21.64,1,28.85,1,63.64s28.21,63,63,63,63-28.21,63-63S98.79.64,64,.64Zm-17.81,50.65c1.57-1.56,4.1-1.55,5.66,0l8.56,8.59v-30.13c0-2.21,1.79-4,4-4s4,1.79,4,4v30.22l8.57-8.67c1.55-1.57,4.08-1.58,5.66-.03,1.57,1.55,1.59,4.09.03,5.66l-15.34,15.52c-.75.76-1.62,1.08-2.85,1.19-1.06,0-2.08-.42-2.83-1.18l-15.46-15.52c-1.56-1.57-1.56-4.1,0-5.66Zm52.08,35.6c0,2.21-1.79,4-4,4h-60.55c-2.21,0-4-1.79-4-4v-18.59c0-2.21,1.79-4,4-4s4,1.79,4,4v14.58h52.55v-14.58c0-2.21,1.79-4,4-4s4,1.79,4,4v18.59Z" />
                                        </svg>
                                    </x-slot>
                                </x-button>
                            </div>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        <div class="margin-vert-60px large-margin-vert-100px margin-top-0px text-center">
            <x-button href="{{ route('index', ['bankCode' => $bank_code]) }}" text="TOPへ戻る" button-type="quaternary"
                style="min-width: 0;"></x-button>
        </div>

    </div>

</x-app-layout>
