<x-app-layout>

    <x-slot name="title">住宅ローン保証料シミュレーション</x-slot>

    <div class="container">
        <div class="margin-vert-25px large-margin-vert-55px">
            <x-header-a text="住宅ローン保証料シミュレーション（一括払型）"></x-header-a>
            <p class="large-text-xlarge large-margin-vert-40px">保証金額と保証期間を入力し、返済方法を選択のうえ、計算をクリックしてください。<br>
                住宅ローン各プランの一括払型保証料を試算できます。<br><span class="text-xsmall large-text-medium">※つなぎ融資の保証料は試算できません。</span></p>
        </div>

        <div class="margin-vert-60px large-margin-vert-100px margin-top-0px" id="calculator">
            <x-card type="tertiary">
                <x-header-b text="借入条件">
                    <span
                        style="background-color: #F3830A; color: #ffffff; width: 1.2em; display: inline-block; text-align: center; border-radius: 0.25em">1</span>&ensp;
                </x-header-b>


                <div class="margin-vert-15px large-margin-vert-30px large-margin-horizon-20px">

                    <div class="large-row-gutter-0px">
                        <div class="large-col-6of12">
                            <div class="margin-vert-20px large-margin-vert-0px">
                                <div
                                    class="display-flex align-items-center margin-vert-15px large-margin-vert-20px margin-top-0px large-margin-right-60px">
                                    <div><span class="large-text-xlarge text-weight-500">保証金額</span></div>
                                    <div class="margin-left-auto"> <input type="text"
                                            class="large-text-3xlarge text-weight-500 text-right" style="width: 7.0em;"
                                            v-model="guaranteedAmount" inputmode="numeric">
                                        <span
                                            class="large-text-xlarge text-weight-500 margin-horizon-10px large-margin-horizon-15px">万円</span>
                                    </div>
                                </div>

                                <transition name="fade">
                                    <div v-if="isValid.guaranteedAmount === false && guaranteedAmount !== null">
                                        <p style="color: #e22b2b;">50万円～20,000万円の範囲でご入力ください。</p>
                                    </div>
                                </transition>
                                <p class=" margin-vert-0px text-2xsmall large-text-small">※50万円～20,000万円の範囲でご入力ください。
                                </p>
                            </div>
                        </div>
                        <div class="large-col-6of12">


                            <div class="margin-vert-20px large-margin-vert-0px">
                                <div
                                    class="display-flex align-items-center margin-vert-15px large-margin-vert-20px margin-top-0px medium-height-60px">
                                    <div><span class="large-text-xlarge text-weight-500">保証期間</span></div>
                                </div>
                            </div>

                            <p class="large-text-xlarge "><span class="text-color-f3830a large-text-large">❶</span>または<span class="text-color-f3830a large-text-large">❷</span>のいずれかをご入力ください。</p>

                            <div class="margin-vert-20px large-margin-vert-40px">
                                <p class=" text-weight-500"><span class="text-color-f3830a large-text-large">❶</span> 実行年月と最終返済年月から保証期間を計算</p>
                                <div class="large-margin-left-20px">
                                    <div
                                        class="display-flex align-items-center margin-vert-15px large-margin-vert-20px margin-top-0px ">
                                        <div><span class="large-text-large text-weight-500">実行年月</span></div>
                                        <div class="margin-left-auto display-flex align-items-center"><span class="large-text-small white-space-nowrap text-weight-500">西暦</span>&ensp;<input type="text"
                                                class="large-text-3xlarge text-weight-500 text-center"
                                                style="width: 4.0em;" v-model="executionYear" inputmode="numeric" v-on:input="resetInputedGuarantee" >
                                            <span
                                                class="large-text-medium text-weight-500 margin-horizon-10px large-margin-horizon-15px">年</span>
                                            <input type="text" class="large-text-3xlarge text-weight-500 text-center"
                                                style="width: 4.0em;" v-model="executionMonth" inputmode="numeric" v-on:input="resetInputedGuarantee" >
                                            <span
                                                class="large-text-medium text-weight-500 margin-horizon-10px large-margin-horizon-15px">月</span>
                                        </div>
                                    </div>
                                    <transition name="fade">
                                        <div>
                                            <div v-if="isValid.executionYear === false && executionYear !== null">
                                                <p style="color: #e22b2b;">4桁の数字をご入力ください。</p>
                                            </div>
                                            <div v-if="isValid.executionMonth === false && executionMonth !== null">
                                                <p style="color: #e22b2b;">1月～12月の範囲でご入力ください。</p>
                                            </div>
                                        </div>
                                    </transition>

                                    <div
                                        class="display-flex align-items-center margin-vert-15px large-margin-vert-20px margin-top-0px ">
                                        <div><span class="large-text-large text-weight-500">最終返済年月</span></div>
                                        <div class="margin-left-auto display-flex align-items-center"><span class="large-text-small white-space-nowrap text-weight-500">西暦</span>&ensp;<input type="text"
                                                class="large-text-3xlarge text-weight-500 text-center"
                                                style="width: 4.0em;" v-model="lastRepaymentYear" inputmode="numeric" v-on:input="resetInputedGuarantee">
                                            <span
                                                class="large-text-medium text-weight-500 margin-horizon-10px large-margin-horizon-15px">年</span>
                                            <input type="text" class="large-text-3xlarge text-weight-500 text-center"
                                                style="width: 4.0em;" v-model="lastRepaymentMonth" inputmode="numeric" v-on:input="resetInputedGuarantee">
                                            <span
                                                class="large-text-medium text-weight-500 margin-horizon-10px large-margin-horizon-15px">月</span>
                                        </div>
                                    </div>
                                    <transition name="fade">
                                        <div>
                                            <div v-if="isValid.lastRepaymentYear == false && lastRepaymentYear !== null">
                                                <p style="color: #e22b2b;">4桁の数字をご入力ください。</p>
                                            </div>
                                            <div v-if="isValid.lastRepaymentMonth == false && lastRepaymentMonth !== null">
                                                <p style="color: #e22b2b;">1月～12月の範囲でご入力ください。</p>
                                            </div>
                                        </div>
                                    </transition>
                                    <transition name="fade">
                                        <div>
                                            <div v-if="isValid.guaranteedPeriodByMethod1 === false">
                                                <p style="color: #e22b2b;">@{{inValidMessage.guaranteedPeriodByMethod1}}</p>
                                            </div>
                                        </div>
                                    </transition>
                                </div>
                            </div>


                            <div class="margin-vert-20px large-margin-vert-40px">
                                <p class=" text-weight-500"><span class="text-color-f3830a large-text-large">❷</span> 保証期間を直接入力</p>
                                <div class="large-margin-left-20px">
                                    <div
                                        class="display-flex align-items-center margin-vert-15px large-margin-vert-20px margin-top-0px ">
                                        <div><span class="large-text-large text-weight-500">保証期間</span></div>
                                        <div class="margin-left-auto"> <input type="text"
                                                class="large-text-3xlarge text-weight-500 text-center"
                                                style="width: 4.0em;" v-model="inputedGuaranteeYear" inputmode="numeric" v-on:input="resetExecution">
                                            <span
                                                class="large-text-medium text-weight-500 margin-horizon-10px large-margin-horizon-15px">年</span>
                                            <input type="text" class="large-text-3xlarge text-weight-500 text-center"
                                                style="width: 4.0em;" v-model="inputedGuaranteeMonth" inputmode="numeric" v-on:input="resetExecution"><span
                                                class="large-text-medium text-weight-500 margin-horizon-10px large-margin-horizon-15px">ヵ月</span>
                                        </div>
                                    </div>
                                    <transition name="fade">
                                        <div v-if="isValid.guaranteedPeriodByMethod2 === false">
                                            <p style="color: #e22b2b;">1年0ヵ月～50年0ヵ月の範囲でご入力ください。</p>
                                        </div>
                                    </transition>
                                    <p class="display-flex margin-vert-0px text-2xsmall large-text-small">
                                        <span>※</span>1年0ヵ月～50年0ヵ月の範囲でご入力ください。
                                    </p>
                                    <p class="display-flex margin-vert-0px text-2xsmall large-text-small">
                                        <span>※</span>保証期間は、貸付日（保証日）から貸付日の翌年同月末日までを1ヵ年として計算してください。
                                    </p>
                                </div>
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
                        <div class="col-6of12 large-col-3of12"> <input type="radio" name="plan" id="radio1"
                                value="元利均等返済" v-model="methodOfRepaying"><label for="radio1"
                                class="large-text-large text-weight-500"><span class="radio"></span>元利均等返済</label>
                        </div>
                        <div class="col-6of12 large-col-3of12"> <input type="radio" name="plan" id="radio2"
                                value="元金均等返済" v-model="methodOfRepaying"><label for="radio2"
                                class="large-text-large text-weight-500"><span class="radio"></span>元金均等返済</label>
                        </div>
                    </div>
                </div>
                <div class="margin-vert-30px large-margin-vert-40px text-center">
                    <x-button element='button' type="button" text="計算" v-on:click="calculate"
                        button-type="primary"></x-button>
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

                    <div class="large-row-gutter-20px">

                        <div class="large-col-7of12">

                            <div class="simulation-result-table" style="flex: 0 0 60%;">
                                <div class="simulation-result-table-header">
                                    <h3
                                        class="text-small large-text-xlarge text-center text-weight-500 padding-vert-15px margin-vert-0px">
                                        保証料</h3>
                                </div>
                                <div class="overflow-hidden">
                                    <div
                                        class="margin-vert-20px margin-horizon-20px large-margin-vert-40px large-margin-horizon-50px">
                                        <div>
                                            <template v-for="item in result" v-bind:key="item.plan">
                                                <div class="simulation-result-table-row">
                                                    <span class="simulation-result-table-row-head"><span
                                                            class="text-xsmall large-text-xlarge text-weight-500">@{{ item.plan }}</span></span>
                                                    <span class="simulation-result-table-row-data">
                                                        <template v-if="item.plan === '住宅プランE' && calculatedGuaranteedAmount > 10000">
                                                            <div class="text-xsmall large-text-large text-weight-500 margin-horizon-10px margin-top-10px margin-bottom-10px">シミュレーション対象外</div>
                                                        </template>
                                                        <template v-else>
                                                            <span
                                                                class="text-2xlarge large-text-8xlarge text-weight-600">@{{ item.fee }}</span><span
                                                                class="text-xsmall large-text-xlarge text-weight-500 margin-horizon-10px">円</span>
                                                            </span>
                                                        </template>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="large-col-5of12">
                            <div class="simulation-result-table margin-top-20px large-margin-top-0px" style="max-width: 360px;">
                                <div class="simulation-result-table-header">
                                    <h3
                                        class="text-small large-text-xlarge text-center text-weight-500 padding-vert-15px margin-vert-0px">
                                        入力内容</h3>
                                </div>
                                <div class="overflow-hidden">
                                    <div
                                        class="margin-vert-20px margin-horizon-20px large-margin-vert-40px large-margin-horizon-50px">
                                        <div>
                                            <div class="simulation-result-table-row">
                                                <span class="simulation-result-table-row-head"><span
                                                        class="text-xsmall large-text-xlarge text-weight-500">保証金額</span></span>
                                                <span class="simulation-result-table-row-data"><span
                                                        class="text-2xlarge large-text-8xlarge text-weight-600"></span><span
                                                        class="text-xsmall large-text-xlarge text-weight-500 margin-horizon-10px">@{{ calculatedGuaranteedAmount }}万円</span></span>
                                            </div>
                                            <div class="simulation-result-table-row">
                                                <span class="simulation-result-table-row-head"><span
                                                        class="text-xsmall large-text-xlarge text-weight-500">保証期間</span></span>
                                                <span class="simulation-result-table-row-data"><span
                                                        class="text-2xlarge large-text-8xlarge text-weight-600"></span><span
                                                        class="text-xsmall large-text-xlarge text-weight-500 margin-horizon-10px">@{{ calculatedGuaranteeYear }}年
                                                        @{{ calculatedGuaranteeMonth }}ヵ月</span></span>
                                            </div>
                                            <div class="simulation-result-table-row">
                                                <span class="simulation-result-table-row-head"><span
                                                        class="text-xsmall large-text-xlarge text-weight-500">返済方法</span></span>
                                                <span class="simulation-result-table-row-data"><span
                                                        class="text-2xlarge large-text-8xlarge text-weight-600"></span><span
                                                        class="text-xsmall large-text-xlarge text-weight-500 margin-horizon-10px">@{{ calculatedMethodOfRepaying }}</span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <p class="text-center text-2xsmall large-text-small">※借入条件に入力した保証金額が10,000万円を超える場合は、住宅プランEに「シミュレーション対象外」と表示します。<br>
                        ※適用プランの判定方法は保証業務取扱要領（住宅ローン編）をご確認ください。
                    </p>
                </div>
                <div class="margin-vert-30px large-margin-vert-40px text-center">
                    <x-button element='button' text="リセット" button-type="tertiary" v-on:click="reset"></x-button>
                </div>
            </x-card>
        </div>
        <div class="margin-vert-60px large-margin-vert-100px margin-top-0px text-center">
            <x-button href="{{ route('index', ['bankCode' => $bank_code]) }}" text="TOPへ戻る"
                button-type="quaternary" style="min-width: 0;"></x-button>
        </div>
    </div>
</x-app-layout>
