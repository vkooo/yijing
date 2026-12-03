<template>
    <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px">
        
        <el-form-item label="分销商条件" prop="condition">
            <el-radio-group v-model="form.condition">
                <el-radio :label="1">无条件</el-radio>
                <el-radio :label="2">购买商品</el-radio>
                <el-radio :label="3">消费次数</el-radio>
            </el-radio-group>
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
        get("commission", "set.relate").then(res=>{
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
                        key: "set.relate",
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