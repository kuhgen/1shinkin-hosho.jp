import { createApp } from "vue/dist/vue.esm-bundler";
import Calculator from "./calculator";
import Smoothscroll from './smoothscroll';

/**
 * 半角全角数字以外の入力を除去する
 */
function filterDegitString(value){
    const regx = /[^0-9０-９]/g;
    if(regx.test(value)){
        return value.replace(regx, (str) => {
            return '';
        })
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
    let ret = value.replace(/^0+/, '');
    if(ret === ''){
        ret = '0';
    }
    return ret;
}

const calculator = new Calculator();
const smoothscroll = new Smoothscroll();

const Simulator = {
    data() {
        return {

            guaranteedAmount: null,
            guaranteeYear:    null,
            guaranteeMonth:   null,
            methodOfRepaying: "元利均等返済",

            result: [
                { plan: "住宅プランA", fee: null },
                { plan: "住宅プランB", fee: null },
                { plan: "住宅プランC", fee: null },
                { plan: "住宅プランD", fee: null },
                { plan: "住宅プランE", fee: null },
            ],

            valid: {
                guaranteedAmount: false,
                guaranteedPeriod: false,
            },
        };
    },
    async mounted() {
        await calculator.request();
    },
    methods: {
        calculate() {

            this.validateAmount();
            this.validatePeriod();

            if( this.$data.valid.guaranteedAmount || this.$data.valid.guaranteedPeriod ){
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

            smoothscroll.scrollTo(document.querySelector('#simulationResult'), 100);

        },
        reset(){

            Object.assign(this.$data, this.$options.data.apply(this));
            smoothscroll.scrollTo(document.querySelector('#calculator'), 100);

        },
        validateAmount() {
            if ( !( 50 <= this.$data.guaranteedAmount && 10000 >= this.$data.guaranteedAmount ) ) {
                this.$data.valid.guaranteedAmount = true;
                return;
            }
            this.$data.valid.guaranteedAmount = false;
        },
        validatePeriod(){

            const year = this.$data.guaranteeYear === null ? 0 : Number(this.$data.guaranteeYear);
            const month = this.$data.guaranteeMonth === null ? 0 : Number(this.$data.guaranteeMonth);
            const totalMonths = year*12 + month;

            if( !Number.isInteger( year )){
                console.log('入力された年が整数ではありません');
                this.$data.valid.guaranteedPeriod = true;
                return;
            }
            
            if( !Number.isInteger( month )){
                console.log('入力された月が整数ではありません');
                this.$data.valid.guaranteedPeriod = true;
                return;
            }

            if( month > 11 ){
                console.log('月の入力覧に12以上が入力されました');
                this.$data.valid.guaranteedPeriod = true;
                return;
            }

            if( totalMonths < 12 || totalMonths > 12*40){
                console.log('1年0ヵ月～40年0ヵ月の範囲外の期間が入力されました');
                this.$data.valid.guaranteedPeriod = true;
                return;
            }
            this.$data.valid.guaranteedPeriod = false;

        }
    },
    watch: {
        guaranteedAmount: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                this.guaranteedAmount = temp;
                this.validateAmount();
            },
            //immediate: true
        },
        guaranteeYear: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                this.guaranteeYear = temp;
                this.validatePeriod();
            },
        },
        guaranteeMonth: {
            handler(value) {
                let temp;
                temp = filterDegitString(value);
                temp = convertHankaku(temp);
                temp = suppressZero(temp);
                this.guaranteeMonth = temp;
                this.validatePeriod();
            },
        },
    },
    computed: {},
};

createApp(Simulator).mount("#app");
