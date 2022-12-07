<x-app-layout>
    
    <x-slot name="title">住宅ローン保証料シミュレーション</x-slot>

    <div class="container">
        <div class="margin-vert-25px large-margin-vert-55px">
            <x-header-a text="住宅ローン保証料シミュレーション（一括払型）"></x-header-a>
            <p class="large-text-xlarge large-margin-vert-40px">保証金額と保証期間を入力し、返済方法を選択のうえ、計算をクリックしてください。<br>
                住宅ローン各プランの一括払型保証料を試算できます。</p>
        </div>

        <div class="margin-vert-60px large-margin-vert-100px margin-top-0px" id="calculator">
            <x-card type="tertiary">
                <x-header-b text="借入条件">
                    <span
                        style="background-color: #F3830A; color: #ffffff; width: 1.2em; display: inline-block; text-align: center; border-radius: 0.25em">1</span>&ensp;
                </x-header-b>
                <div class="margin-vert-15px large-margin-vert-30px large-margin-horizon-20px">

                    <div class="large-row-gutter-40px">
                        <div class="large-col-6of12">
                            <div class="margin-vert-20px large-margin-vert-0px">
                                <div
                                    class="display-flex align-items-center margin-vert-15px large-margin-vert-20px margin-top-0px large-margin-right-60px">
                                    <div><span class="large-text-xlarge text-weight-500">保証金額</span></div>
                                    <div class="margin-left-auto"> <input type="text"
                                            class="large-text-3xlarge text-weight-500 text-right" style="width: 7.0em;" v-model="guaranteedAmount" inputmode="numeric">
                                        <span
                                            class="large-text-xlarge text-weight-500 margin-horizon-10px large-margin-horizon-15px">万円</span>
                                    </div>
                                </div>

                                <transition name="fade">
                                    <div v-if="valid.guaranteedAmount">
                                        <p style="color: #e22b2b;">50万円～10,000万円の範囲でご入力ください</p>
                                    </div>
                                </transition>
                                <p class=" margin-vert-0px text-2xsmall large-text-small">※50万円～10,000万円の範囲でご入力ください。
                                </p>
                            </div>
                        </div>
                        <div class="large-col-6of12">
                            <div class="margin-vert-20px large-margin-vert-0px">
                                <div
                                    class="display-flex align-items-center margin-vert-15px large-margin-vert-20px margin-top-0px ">
                                    <div><span class="large-text-xlarge text-weight-500">保証期間</span></div>
                                    <div class="margin-left-auto"> <input type="text"
                                            class="large-text-3xlarge text-weight-500 text-center"
                                            style="width: 4.0em;" v-model="guaranteeYear" inputmode="numeric">
                                        <span
                                            class="large-text-xlarge text-weight-500 margin-horizon-10px large-margin-horizon-15px">年</span>
                                        <input type="text" class="large-text-3xlarge text-weight-500 text-center"
                                            style="width: 4.0em;" v-model="guaranteeMonth" inputmode="numeric"> <span
                                            class="large-text-xlarge text-weight-500 margin-horizon-10px large-margin-horizon-15px">ヶ月</span>
                                    </div>
                                </div>
                                <transition name="fade">
                                    <div v-if="valid.guaranteedPeriod">
                                        <p style="color: #e22b2b;">1年0ヵ月～40年0ヵ月の範囲でご入力ください。</p>
                                    </div>
                                </transition>
                                <p class="display-flex margin-vert-0px text-2xsmall large-text-small">
                                    <span>※</span>1年0ヵ月～40年0ヵ月の範囲でご入力ください。
                                </p>
                                <p class="display-flex margin-vert-0px text-2xsmall large-text-small">
                                    <span>※</span>保証期間は、貸付日（保証日）から貸付日の翌年同月末日までを1ヵ年として計算してください。
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <x-header-b text="返済方法">
                    <span
                        style="background-color: #F3830A; color: #ffffff; width: 1.2em; display: inline-block; text-align: center; border-radius: 0.25em">2</span>&ensp;
                </x-header-b>
                <div class="margin-vert-15px large-margin-vert-40px large-margin-horizon-20px">
                    <div class="row-gutter-20px large-row-gutter-20px">
                        <div class="col-6of12 large-col-3of12"> <input type="radio" name="plan"
                                id="radio1" value="元利均等返済" v-model="methodOfRepaying"><label for="radio1" class="large-text-large text-weight-500"><span
                                    class="radio"></span>元利均等返済</label> </div>
                        <div class="col-6of12 large-col-3of12"> <input type="radio" name="plan"
                                id="radio2" value="元金均等返済" v-model="methodOfRepaying"><label for="radio2" class="large-text-large text-weight-500"><span
                                    class="radio"></span>元金均等返済</label> </div>
                    </div>
                </div>
                <div class="margin-vert-30px large-margin-vert-40px text-center">
                    <x-button element='button' type="button" text="計算" v-on:click="calculate" button-type="primary" ></x-button>
                </div>
            </x-card>
            <div class="margin-vert-30px margin-bottom-20px large-margin-vert-30px large-margin-bottom-30px">
                <div class="simulation-arrow-down">
                    <img src="/static_assets/images/arrow_down.svg" alt="" srcset="">
                </div>
            </div>
            <x-card style="background-color: #FFFBE6;" id="simulationResult">
                <x-header-b text="シミュレーション結果"></x-header-b>

                <div class="margin-vert-20px large-margin-vert-40px">

                    <div class="simulation-result-table">
                        <div class="simulation-result-table-header">
                            <h3
                                class="text-small large-text-xlarge text-center text-weight-500 padding-vert-15px margin-vert-0px">
                                保証料</h3>
                        </div>
                        <div class="overflow-hidden">
                            <div
                                class="margin-vert-20px margin-horizon-20px large-margin-vert-40px large-margin-horizon-50px">

                                <template v-for="item in result" v-bind:key="item.plan">
                                    <div class="simulation-result-table-row">
                                        <span class="simulation-result-table-row-head"><span
                                                class="text-xsmall large-text-xlarge text-weight-500">@{{ item.plan }}</span></span>
                                        <span class="simulation-result-table-row-data"><span
                                                class="text-2xlarge large-text-8xlarge text-weight-600">@{{ item.fee }}</span><span
                                                class="text-xsmall large-text-xlarge text-weight-500 margin-horizon-10px">円</span></span>
                                    </div>
                                </template>

                            </div>
                        </div>
                    </div>
                    <p class="text-center text-2xsmall large-text-small">※適用プランの判定方法は保証業務取扱要領（住宅ローン編）をご確認ください。</p>
                </div>
                <div class="margin-vert-30px large-margin-vert-40px text-center">
                    <x-button element='button' text="リセット" button-type="tertiary" v-on:click="reset" ></x-button>
                </div>
            </x-card>
        </div>
        <div class="margin-vert-60px large-margin-vert-100px margin-top-0px text-center">
            <x-button href="{{ route('index', [ 'bankCode' => $bank_code ] ) }}" text="TOPへ戻る" button-type="quaternary" style="min-width: 0;"></x-button>
        </div>
    </div>
</x-app-layout>
