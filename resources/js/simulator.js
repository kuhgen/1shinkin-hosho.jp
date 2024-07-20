import { createApp } from "vue/dist/vue.esm-bundler";
import Calculator from "./calculator";
import Smoothscroll from './smoothscroll';

/**
 * 半角全角数字以外の入力を除去する
 */
function filterDegitString(value){
    if(typeof value === 'string'){
        const regx = /[^0-9０-９]/g;
        if(regx.test(value)){
            return value.replace(regx, (str) => {
                return '';
            })
        }
        return value;
    }
    return value;
}
/**
 * 全角数字を半角に変換する
 */
function convertHankaku(value) {
    const regx = /[０-９]/g;
    if (regx.test(value)) {
        return value.replace(regx, (str) => {
            return String.fromCharCode(str.charCodeAt(0) - 65248);
        });
    }
    return value;
}
/**
 * 0の場合は0を返す。カラ文字列の場合はカラ文字列を返す。先頭の連続した0を削除してカラ文字列の場合は0を返す。
 */
function suppressZero(value){
    if(value === '0'){
        return '0';
    }
    if(value === ''){
        return '';
    }
    if( typeof value === 'string' ){
        let ret = value.replace(/^0+/, '');
        if(ret === ''){
            ret = '0';
        }
        return ret;
    }
    return value;
}

//四桁までしか入力出来ないようにする
function truncateToFourDigits(value) {
    if (typeof value === 'string' && value.length > 4) {
        return value.substring(0, 4);
    }
    return value;
}

//1から12までの数字かどうかを判定する
function isValidMonth(value){
    const month = Number(value);
    if( month >= 1 && month <= 12 ){
        return true;
    }
    return false;
}
//4桁の数字かどうかを判定する
function isValidYear(value){
    if( value !== "" && value !== null ){
        const year = value.toString();
        if( year.length === 4){
            return true;
        }
        return false;
    }
    return false;
}


const calculator = new Calculator();
const smoothscroll = new Smoothscroll();

const Simulator = {
    data() {
        return {

            guaranteedAmount: null,//保証金額
            guaranteeYear: null,//保証期間 年
            guaranteeMonth: null,//保証期間 月
            methodOfRepaying: "元利均等返済",//返済方法

            executionYear: null,//実行年
            executionMonth: null,//実行月
            lastRepaymentYear: null,//最終返済年
            lastRepaymentMonth: null,//最終返済月

            inputedGuaranteeYear: null,//直接入力保証期間 年
            inputedGuaranteeMonth: null,//直接入力保証期間 月

            calculateGuaranteeMethod: null,//1: ①実行月と最終返済月から保証期間を計算, 2:②保証期間を直接入力


            //計算された後のそれぞれの値
            calculatedGuaranteedAmount: null,//保証金額
            calculatedGuaranteeYear: null,//保証期間 年
            calculatedGuaranteeMonth: null,//保証期間 月
            calculatedMethodOfRepaying: null,//返済方法


            //各項目の値の妥当性
            isValid: {
                guaranteedAmount: null,
                guaranteedPeriod: null,
                guaranteedPeriodByMethod1: null,
                guaranteedPeriodByMethod2: null,
                executionYear: null,
                executionMonth: null,
                lastRepaymentYear: null,
                lastRepaymentMonth: null,
            },

            inValidMessage: {
                guaranteedPeriodByMethod1 : ''
            },
            //計算結果
            result: [
                { plan: "住宅プランA", fee: null },
                { plan: "住宅プランB", fee: null },
                { plan: "住宅プランC", fee: null },
                { plan: "住宅プランD", fee: null },
                { plan: "住宅プランE", fee: null },
            ],
        };
    },
    async mounted() {
        await calculator.request();
    },
    methods: {
        calculate() {

            //ここで期間を計算する
            this.calculateGuaranteePeriod();

            //金額のバリデーション
            this.validateAmount();
            //保証期間のバリデーション（ここではnullもしくはカラでないかのみチェックしている）
            this.validatePeriod();

            if (
                !this.$data.isValid.guaranteedAmount ||
                !this.$data.isValid.guaranteedPeriod
            ) {
                smoothscroll.scrollTo(null, 100);
                return;
            }
            if (
                this.$data.calculateGuaranteeMethod === 1 &&
                (this.$data.isValid.guaranteedPeriodByMethod1 === false || this.$data.isValid.guaranteedPeriodByMethod1 === null)
            ) {
                smoothscroll.scrollTo(null, 100);
                return;
            }
            if (
                this.$data.calculateGuaranteeMethod === 2 &&
                (this.$data.isValid.guaranteedPeriodByMethod2 === false || this.$data.isValid.guaranteedPeriodByMethod2  === null)
            ) {
                smoothscroll.scrollTo(null, 100);
                return;
            }

            const guaranteedAmount = this.$data.guaranteedAmount;
            const guaranteeYear = this.$data.guaranteeYear;
            const guaranteeMonth = this.$data.guaranteeMonth;
            const methodOfRepaying = this.$data.methodOfRepaying;

            const result = calculator.calculate(
                guaranteedAmount,
                guaranteeYear,
                guaranteeMonth,
                methodOfRepaying
            );

            for(let i = 0; i < this.$data.result.length; i++ ){
                for(let j = 0; j < result.length; j++ ){
                    if( this.$data.result[i].plan === result[j].plan  ){
                        this.$data.result[i].fee = result[j].fee;
                    }
                }
            }

            this.$data.calculatedGuaranteedAmount = guaranteedAmount;
            this.$data.calculatedGuaranteeYear = guaranteeYear;
            this.$data.calculatedGuaranteeMonth = guaranteeMonth;
            this.$data.calculatedMethodOfRepaying = methodOfRepaying;

            smoothscroll.scrollTo(document.querySelector('#simulationResult'), 100);

        },
        reset(){
            Object.assign(this.$data, this.$options.data.apply(this));


            this.$data.isValid.guaranteedAmount = null;
            this.$data.isValid.guaranteedPeriod = null;
            this.$data.isValid.guaranteedPeriodByMethod1 = null;
            this.$data.isValid.guaranteedPeriodByMethod2 = null;
            this.$data.isValid.executionYear = null;
            this.$data.isValid.executionMonth = null;
            this.$data.isValid.lastRepaymentYear = null;
            this.$data.isValid.lastRepaymentMonth= null;


            smoothscroll.scrollTo(document.querySelector('#calculator'), 100);
        },

        //保証金額のバリデーション
        validateAmount() {
            if ( ( 50 <= this.$data.guaranteedAmount && this.$data.guaranteedAmount <= 20000 ) ) {
                this.$data.isValid.guaranteedAmount = true;
                return;
            }
            this.$data.isValid.guaranteedAmount = false;
        },
        //保証期間のバリデーション（ここではnullもしくはカラでないかのみチェックしている）
        validatePeriod(){
            const guaranteeYear = this.$data.guaranteeYear;
            const guaranteeMonth = this.$data.guaranteeMonth;

            if(
                guaranteeYear === null || guaranteeMonth === null ||
                guaranteeYear === "" || guaranteeMonth === ""
            ){
                this.$data.isValid.guaranteedPeriod = false;
                return;
            }
            this.$data.isValid.guaranteedPeriod = true;
        },

        //「実行月と最終返済月から保証期間を計算」を入力している場合
        resetInputedGuarantee(){
            this.$data.calculateGuaranteeMethod = 1;
            this.$data.inputedGuaranteeYear = null;
            this.$data.inputedGuaranteeMonth = null;
            this.$data.isValid.guaranteedPeriodByMethod2 = null;
            this.$data.isValid.guaranteedPeriod = null;
        },

        //「保証期間を直接入力」を入力している場合
        resetExecution(){
            this.$data.calculateGuaranteeMethod = 2;
            this.$data.executionYear = null;
            this.$data.executionMonth = null;
            this.$data.lastRepaymentYear = null;
            this.$data.lastRepaymentMonth = null;
            this.$data.isValid.guaranteedPeriodByMethod1 = null;
            this.$data.isValid.guaranteedPeriod = null;
        },

        //実行月と最終返済月から保証期間を計算する場合のバリデーション
        validatePeriodByMethod1(){
            if(
                this.$data.executionYear === null ||
                this.$data.executionMonth === null ||
                this.$data.lastRepaymentYear === null ||
                this.$data.lastRepaymentMonth === null
            ){
                this.$data.isValid.guaranteedPeriodByMethod1 = null;
                return;
            }
            if(
                this.$data.isValid.executionYear === false ||
                this.$data.isValid.executionMonth === false ||
                this.$data.isValid.lastRepaymentYear === false ||
                this.$data.isValid.lastRepaymentMonth === false
            ){
                this.$data.isValid.guaranteedPeriodByMethod1 = null;
                return;
            }

            const executionYear = Number(this.$data.executionYear);//実行年
            const executionMonth = Number( this.$data.executionMonth );//実行月
            const lastRepaymentYear = Number( this.$data.lastRepaymentYear );//最終返済年
            const lastRepaymentMonth = Number( this.$data.lastRepaymentMonth);//最終返済月

            const totalMonths =  (lastRepaymentYear*12 + lastRepaymentMonth) - (executionYear*12 + executionMonth);

            if( totalMonths < 0){
                this.$data.inValidMessage.guaranteedPeriodByMethod1 = '実行年月と最終返済年月をご確認ください。';
                this.$data.isValid.guaranteedPeriodByMethod1= false;
                return;
            }else if( totalMonths > 12*50 ){
                this.$data.inValidMessage.guaranteedPeriodByMethod1 = '保証期間を50年以内としてください。';
                this.$data.isValid.guaranteedPeriodByMethod1= false;
                return;
            }else if(totalMonths < 12){
                this.$data.inValidMessage.guaranteedPeriodByMethod1 = '保証期間を1年以上としてください。';
                this.$data.isValid.guaranteedPeriodByMethod1= false;
                return;
            }


            this.$data.isValid.guaranteedPeriodByMethod1 = true;

        },
        //保証期間を直接入力した場合のバリデーション
        validatePeriodByMethod2(){

            if( this.$data.inputedGuaranteeYear === "" || this.$data.inputedGuaranteeMonth === ""){
                this.$data.isValid.guaranteedPeriodByMethod2 = null;
                return;
            }
            if( this.$data.inputedGuaranteeYear === null || this.$data.inputedGuaranteeMonth === null){
                this.$data.isValid.guaranteedPeriodByMethod2 = null;
                return;
            }

            const year = Number(this.$data.inputedGuaranteeYear);
            const month = Number(this.$data.inputedGuaranteeMonth);
            const totalMonths = year*12 + month;


            if( !(month < 12)){
                console.log('ヵ月の入力が不正です');
                this.$data.isValid.guaranteedPeriodByMethod2= false;
                return;
            }

            if( totalMonths < 12 || totalMonths > 12*50){
                console.log('1年0ヵ月～50年0ヵ月の範囲外の期間が入力されました');
                this.$data.isValid.guaranteedPeriodByMethod2= false;
                return;
            }



            this.$data.isValid.guaranteedPeriodByMethod2 = true;

        },
        //実行年のバリデーション
        validateExecutionYear(){
            const isValid = isValidYear(this.$data.executionYear);
            if( isValid ){
                this.$data.isValid.executionYear = true;
                return;
            }
            this.$data.isValid.executionYear = false;
        },
        //実行月のバリデーション
        validateExecutionMonth(){
            const isValid = isValidMonth(this.$data.executionMonth);
            if( isValid ){
                this.$data.isValid.executionMonth = true;
                return;
            }
            this.$data.isValid.executionMonth = false;
        },
        //最終返済年のバリデーション
        validateLastRepaymentYear(){
            const isValid = isValidYear(this.$data.lastRepaymentYear);
            if( isValid ){
                this.$data.isValid.lastRepaymentYear = true;
                return;
            }
            this.$data.isValid.lastRepaymentYear = false;
        },
        //最終返済月のバリデーション
        validateLastRepaymentMonth(){
            const isValid = isValidMonth(this.$data.lastRepaymentMonth);
            if( isValid ){
                this.$data.isValid.lastRepaymentMonth = true;
                return;
            }
            this.$data.isValid.lastRepaymentMonth = false;
        },
        //保証期間を計算する
        calculateGuaranteePeriod(){
            switch(this.$data.calculateGuaranteeMethod){
                case 1:
                    this.setGuaranteePeriodByMethod1();
                    break;
                case 2:
                    this.setGuaranteePeriodByMethod2();
                    break;
                default:
                    console.log('計算方法が不正です');
            }
        },
        //①実行月と最終返済月から保証期間を計算
        setGuaranteePeriodByMethod1(){

            let executionYear = this.$data.executionYear;
            let executionMonth = this.$data.executionMonth;
            let lastRepaymentYear = this.$data.lastRepaymentYear;
            let lastRepaymentMonth = this.$data.lastRepaymentMonth;

            //配列内の少なくとも一つの要素がnullまたは空文字列であるかどうかをチェックします。条件が真である場合（つまり、いずれかの変数がnullまたは空文字列である場合）、関数はreturn文によって早期に終了します。
            if ( [executionYear, executionMonth, lastRepaymentYear, lastRepaymentMonth].some(v => v === null || v === "")) {
                return;
            }

            executionYear = Number(executionYear);//実行年
            executionMonth = Number( executionMonth );//実行月
            lastRepaymentYear = Number( lastRepaymentYear );//最終返済年
            lastRepaymentMonth = Number( lastRepaymentMonth);//最終返済月

            const totalMonth =  (lastRepaymentYear*12 + lastRepaymentMonth) - (executionYear*12 + executionMonth);

            const guaranteeYear = Math.floor(totalMonth/12);
            const guaranteeMonth = totalMonth % 12;

            this.$data.guaranteeYear = guaranteeYear;
            this.$data.guaranteeMonth = guaranteeMonth;

        },
        //②保証期間を直接入力
        setGuaranteePeriodByMethod2(){

            const year = Number(this.$data.inputedGuaranteeYear);
            const month = Number(this.$data.inputedGuaranteeMonth);

            this.$data.guaranteeYear = year;
            this.$data.guaranteeMonth = month;

        },
    },
    watch: {
        //保証金額
        guaranteedAmount: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                this.guaranteedAmount = temp;
                this.validateAmount();
            },
        },
        //実行年
        executionYear: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                temp = truncateToFourDigits(temp);
                this.executionYear = temp;
                this.validateExecutionYear();
                this.validatePeriodByMethod1();
            },
        },
        //実行月
        executionMonth: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                this.executionMonth = temp;
                this.validateExecutionMonth();
                this.validatePeriodByMethod1();
            },
        },
        //最終返済年
        lastRepaymentYear: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                temp = truncateToFourDigits(temp);
                this.lastRepaymentYear = temp;
                this.validateLastRepaymentYear();
                this.validatePeriodByMethod1();
            },
        },
        //最終返済月
        lastRepaymentMonth: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                this.lastRepaymentMonth = temp;
                this.validateLastRepaymentMonth();
                this.validatePeriodByMethod1();
            },
        },
        //直接入力保証期間 年
        inputedGuaranteeYear: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                this.inputedGuaranteeYear = temp;
                this.validatePeriodByMethod2();
            },
        },
        //直接入力保証期間 月
        inputedGuaranteeMonth: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                this.inputedGuaranteeMonth = temp;
                this.validatePeriodByMethod2();
            },
        },
    },
    computed: {},
};

createApp(Simulator).mount("#app");
