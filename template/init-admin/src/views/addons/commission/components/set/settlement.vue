<template>
    <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px">
        
        <el-form-item label="佣金计算方式" prop="method">
            <el-radio-group v-model="form.method">
                <el-radio :label="1">商品售价</el-radio>
                <el-radio :label="2">实付金额</el-radio>
                <el-radio :label="3">商品利润</el-radio>
            </el-radio-group>
            <div class="vk-desc">佣金计算方式，商品售价：订单商品售价*佣金比例<br />实付金额：订单商品实际支付金额*佣金比例<br />商品利润：（商品实付金额-商品成本价）*佣金比率</div>
        </el-form-item>


        <el-form-item label="冻结时间" prop="freeze_day">
            <el-input type="number" v-model="form.freeze_day" >
                <template slot="append">（天）</template>
            </el-input>
            <div class="vk-desc">当订单完成后的n天后，佣金才能申请提现，设置0或空，订单完成就可以结算</div>
        </el-form-item>


        <el-form-item>
            <el-button type="primary" @click="onSubmit" v-throttle="2000">提交</el-button>
            <el-button>取消</el-button>
        </el-form-item>
    </el-form>
</template>

<script>
import { save, get } from "@/api/settings";
export default {
    data() {
        return {
            form: {},
            rules: {
               
            },
        };
    },
    created(){
        get("commission", "set.settlement").then(res=>{
            if(res.code == 200 && res.data){
                this.form = res.data
            }
        })
    },
    methods: {
        onSubmit() {
            this.$refs.ruleForm.validate((valid) => {
                if(valid){
                    save({
                        name: "commission",
                        key: "set.settlement",
                        data: this.form
                    }).then(res=>{
                        if(res.code == 200){
                            this.$message({
                                message: "操作成功",
                                type: "success"
                            })
                        }
                    })
                }
            })
        }
    }
};
</script>
<style scoped lang="scss"></style>