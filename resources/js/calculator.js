const resources = [
    { plan: '住宅プランA', method: '元利均等返済', file: 'plan_a_ganri.json'}, 
    { plan: '住宅プランA', method: '元金均等返済', file: 'plan_a_gankin.json'}, 
    { plan: '住宅プランB', method: '元利均等返済', file: 'plan_b_ganri.json'}, 
    { plan: '住宅プランB', method: '元金均等返済', file: 'plan_b_gankin.json'}, 
    { plan: '住宅プランC', method: '元利均等返済', file: 'plan_c_ganri.json'}, 
    { plan: '住宅プランC', method: '元金均等返済', file: 'plan_c_gankin.json'}, 
    { plan: '住宅プランD', method: '元利均等返済', file: 'plan_d_ganri.json'}, 
    { plan: '住宅プランD', method: '元金均等返済', file: 'plan_d_gankin.json'}, 
    { plan: '住宅プランE', method: '元利均等返済', file: 'plan_e_ganri.json'}, 
    { plan: '住宅プランE', method: '元金均等返済', file: 'plan_e_gankin.json'},
];

class DataTable{
    constructor(data){
        this.data = data;
    }
    getFee(year, month){
        const table = this.data.table;
        const plan = this.data.plan;
        const method = this.data.method;
        const rowIndex = year - 1;
        const colIndex = month;
        let fee;
        try{
            fee = table[rowIndex][colIndex];
            if( typeof fee === 'undefined' ){
                throw '【' + plan + '】' + '＜' + method + '＞' + year + '年数（年）' + month + '月数（ヶ月）合致するデータが見つかりません';
            }
            return fee;
        }catch(e){
            console.log(e);
        }
    }
}


class Calculator{
    constructor(){
        this.data = [];
        this.result = [];
    }
    async request(){

        async function processAsync(resource) {
            const request = new Request(`/static_assets/json/simulator/${resource.file}`);
            const response = await fetch(request);
            const json = await response.json();
            return {
                plan: resource.plan,
                method: resource.method,
                table: json,
            };
        }
        this.data  = await Promise.all( resources.map((resource)=>{
            return processAsync(resource);
        }));
        
    }
    getDataByPlanAndMethod( plan, method ){
        for(let i= 0; i<this.data.length; i++ ){
            if( this.data[i].plan === plan && this.data[i].method === method ){
                return this.data[i];
            }
        }
    }

    calculate( guaranteedAmount, guaranteeYear, guaranteeMonth, methodOfRepaying){
        if( guaranteeMonth === null || guaranteeMonth === '' ){ 
            guaranteeMonth = 0;
        }
        const plans = ['住宅プランA', '住宅プランB', '住宅プランC', '住宅プランD', '住宅プランE'];
        const result = [];

        for(let i = 0; i< plans.length; i++){
           let data = this.getDataByPlanAndMethod(plans[i], methodOfRepaying);
           let dataTable = new DataTable(data);
           let fee = dataTable.getFee(guaranteeYear, guaranteeMonth);
           result.push({
            plan: plans[i],
            fee: new Intl.NumberFormat('ja', { minimumIntegerDigits: 3 }).format( fee*guaranteedAmount )
           });
        }
        return result;
    }
}

export default Calculator