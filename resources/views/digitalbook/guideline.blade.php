<x-app-layout>

    <x-slot name="title">保証業務取扱要領</x-slot>

    <div class="container">

        <div class="margin-vert-25px large-margin-vert-50px">
            <x-header-a text="保証業務取扱要領"></x-header-a>
            <p>画像をクリックするとデジタルブックが表示されます。</p>
        </div>
        <div class="margin-vert-50px large-margin-vert-100px">
            <div class="row-gutter-0px large-row-gutter-50px">
                @php
                    $books = [
                        [
                            'title' => '消費者ローン編',
                            'thumbnail' => '1.png',
                            'href' => '/digitalbooks/book_shinkinhosho2408a_all/book/index.html',
                            'edition' => '2024年9月2日　第31版',
                        ],
                        [
                            'title' => 'フリーローン編',
                            'thumbnail' => '2.png',
                            'href' => '/digitalbooks/book_shinkinhosho2408b_all/book/index.html',
                            'edition' => '2024年9月2日　第8版',
                        ],
                        [
                            'title' => '消費者ローン編・<br>フリーローン編　別冊<br>職域ローン編',
                            'thumbnail' => '3.png',
                            'href' => '/digitalbooks/book_shinkinhosho2310c_all/book/index.html',
                            'edition' => '2023年12月1日　第3版',
                        ],
                        [
                            'title' => '災害対応編',
                            'thumbnail' => 'book_shinkinhosho2410a_all.png',
                            'href' => '/digitalbooks/book_shinkinhosho2410a_all/book/index.html',
                            'edition' => '2024年10月15日　第1版',
                        ],
                        [
                            'title' => '住宅ローン編',
                            'thumbnail' => '4.png',
                            'href' => '/digitalbooks/book_shinkinhosho2408c_all/book/index.html',
                            'edition' => '2024年9月2日　第17版',
                        ],
                        [
                            'title' => '住宅ローン編　別冊　<br>つなぎ融資編',
                            'thumbnail' => '8.png',
                            'href' => '/digitalbooks/book_shinkinhosho2408d_all/book/index.html',
                            'edition' => '2024年9月2日　第11版',
                        ],
                        [
                            'title' => 'システム編',
                            'thumbnail' => '6.png',
                            'href' => '/digitalbooks/book_shinkinhosho2310e_all/book/index.html',
                            'edition' => '2023年12月1日　第14版',
                        ],
                        [
                            'title' => 'システム編　別冊<br>搬送・伝送処理編',
                            'thumbnail' => '7.png',
                            'href' => '/digitalbooks/book_shinkinhosho2310f_all/book/index.html',
                            'edition' => '2023年12月1日　第6版',
                        ],
                        [
                            'title' => '個人情報取扱編',
                            'thumbnail' => '5.png',
                            'href' => '/digitalbooks/book_shinkinhosho2302b_all/book/index.html',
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
                                            src="/static_assets/images/digitalbook/guideline/{{ $book['thumbnail'] }}"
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
