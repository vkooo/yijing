<template>
    <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px" >
        
        <el-form-item label="佣金提现方式" prop="method">
            <el-radio-group v-model="form.method">
                <el-radio :label="1">线下转账</el-radio>
                <el-radio :label="2">自动到微信零钱</el-radio>
            </el-radio-group>
            <div class="vk-desc">佣金提现方式支持线下转账和微信零钱自动转账，手动转账更安全，自动转账更方便</div>
        </el-form-item>

        <el-form-item label="最低提现额度" prop="min_amount">
            <el-input type="number" v-model="form.min_amount" />
            <div class="vk-desc">佣金到账方式支持线下转账和微信零钱自动转账，手动转账更安全，自动转账更方便</div>
        </el-form-item>

        <el-form-item label="提现手续费" prop="rate">
            <el-input type="number" v-model="form.rate" />
            <div class="vk-desc">提现金额百分比（0~100）%，例如：提现100，手续费20%，实际到账100 * （1-20/100）</div>
        </el-form-item>
        
        <el-form-item label="免提现手续费金额区间" prop="fee">
            <el-row :gutter="20">
                <el-col :span="6">
                    <el-input type="number" v-model="form.free_rate_min">
                        <template slot="prepend">结束金额￥</template>
                    </el-input>
                </el-col>
                <el-col :span="6">
                    <el-input type="number" v-model="form.free_rate_max">
                        <template slot="prepend">结束金额￥</template>
                    </el-input>
                </el-col>
            </el-row>
            <div class="vk-desc">当提现手续费金额在此区间内时,不扣除提现手续费. 结束金额 必须大于 开始金额才能生效<br />例如 设置开始金额0元 结束金额5元,只有提现手续费金额高于5元时,才扣除</div>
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
        get("commission", "set.withdrawal").then(res=>{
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
                        key: "set.withdrawal",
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