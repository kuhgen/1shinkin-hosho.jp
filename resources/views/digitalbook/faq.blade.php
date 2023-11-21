<x-app-layout>

    <x-slot name="title">個人向けローン保証制度Q&A集等</x-slot>

    <div class="container">
        <div class="margin-vert-25px large-margin-vert-50px">
            <x-header-a text="個人向けローン保証制度Q&A集等"></x-header-a>
            <p>画像をクリックするとデジタルブックが表示されます。</p>
        </div>
        <div class="margin-vert-50px large-margin-vert-100px">
            <h3 class="large-text-3xlarge margin-vert-20px large-margin-vert-35px">個人向けローン保証制度Q&A集</h3>
            <div class="row-gutter-0px large-row-gutter-50px">
                @php
                    $books = [
                        [
                            'title' => '消費者ローン・<br>フリーローン',
                            'thumbnail' => '1.png',
                            'href' => '/digitalbooks/book_shinkinhosho2310g_all/book/index.html',
                            'edition' => '2023年12月　一部改正',
                        ],
                        [
                            'title' => '住宅ローン',
                            'thumbnail' => '2.png',
                            'href' => '/digitalbooks/book_shinkinhosho2310h_all/book/index.html',
                            'edition' => '2023年12月　一部改正',
                        ],
                        [
                            'title' => '保証料の返戻、<br>保証料・保証残高の登録',
                            'thumbnail' => '3.png',
                            'href' => '/digitalbooks/book_shinkinhosho2302g_all/book/index.html',
                            'edition' => '平成31年2月　一部改正',
                        ],
                        [
                            'title' => '保証取扱上の留意事項',
                            'thumbnail' => '4.png',
                            'href' => '/digitalbooks/book_shinkinhosho2302f_all/book/index.html',
                            'edition' => '2020年4月　一部改正',
                        ],
                    ];
                @endphp
                @foreach ($books as $book)
                    <div class="col-12of12 large-col-6of12 margin-vert-20px large-margin-vert-40px margin-top-0px">
                        <x-card element='anchor' href="{{ $book['href'] }}" target="_blank">
                            <div class="display-flex">
                                <div class="margin-right-20px large-margin-right-40px"><span
                                        class="digitalbook-thumbnail"><img
                                            src="/static_assets/images/digitalbook/faq/{{ $book['thumbnail'] }}"
                                            alt="" srcset="" class="img-responsive"></span></div>
                                <div class="display-flex justify-content-space-between flex-direction-column flex-grow">
                                    <div class="display-flex align-items-center flex-grow">
                                        <p class="large-text-3xlarge text-weight-500">{!! $book['title'] !!}</p>
                                    </div>
                                    <div>
                                        <p
                                            class="text-xsmall large-text-small text-weight-500 margin-vert-0px text-right">
                                            {{ $book['edition'] }}</p>
                                    </div>

                                </div>
                            </div>
                        </x-card>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="margin-vert-50px large-margin-vert-100px">
            <h3 class="large-text-3xlarge margin-vert-20px large-margin-vert-35px">消費者ローン<br>代位弁済請求の手続</h3>
            <div class="row-gutter-0px large-row-gutter-50px">
                @php
                    $books = [
                        [
                            'title' => '消費者ローン<br>代位弁済請求の手続',
                            'thumbnail' => '5.png',
                            'href' => '/digitalbooks/book_shinkinhosho2302a_all/book/index.html',
                            'edition' => '2023年4月3日　第6版',
                        ],
                    ];
                @endphp
                @foreach ($books as $book)
                    <div class="col-12of12 large-col-6of12 margin-vert-20px large-margin-vert-40px margin-top-0px">
                        <x-card element='anchor' href="{{ $book['href'] }}" target="_blank">
                            <div class="display-flex">
                                <div class="margin-right-20px large-margin-right-40px"><span
                                        class="digitalbook-thumbnail"><img
                                            src="/static_assets/images/digitalbook/faq/{{ $book['thumbnail'] }}"
                                            alt="" srcset="" class="img-responsive"></span></div>
                                <div class="display-flex justify-content-space-between flex-direction-column flex-grow">
                                    <div class="display-flex align-items-center flex-grow">
                                        <p class="large-text-3xlarge text-weight-500">{!! $book['title'] !!}</p>
                                    </div>
                                    <div>
                                        <p
                                            class="text-xsmall large-text-small text-weight-500 margin-vert-0px text-right">
                                            {{ $book['edition'] }}</p>
                                    </div>

                                </div>
                            </div>
                        </x-card>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="margin-vert-60px large-margin-vert-100px margin-top-0px text-center">
            <x-button href="{{ route('index', [ 'bankCode' => $bank_code ] ) }}" text="TOPへ戻る" button-type="quaternary" style="min-width: 0;"></x-button>
        </div>
        
    </div>

</x-app-layout>
