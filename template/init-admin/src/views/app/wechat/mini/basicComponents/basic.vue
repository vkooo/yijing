<template>
    <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px" label-position="top">
        <el-form-item label="Appid" prop="WECHAT_MINI_APPID">
            <el-input v-model="form.WECHAT_MINI_APPID" autocomplete="off"></el-input>
        </el-form-item>
        <el-form-item label="Secret" prop="WECHAT_MINI_SECRET">
            <el-input v-model="form.WECHAT_MINI_SECRET" autocomplete="off"></el-input>
        </el-form-item>  
        
        <el-form-item>
            <el-popconfirm
                title="确定保存设置吗？"
                @confirm="onSubmit" 
            >
                <el-button slot="reference" type="primary" v-throttle="2000">提交</el-button>
            </el-popconfirm>
        </el-form-item>
    </el-form>
</template>

<script>
import { save } from "@/api/settings/wechat";
import { get } from "@/api/settings";

export default {
    data() {
        return {
            form: {},
            rules: {
                WECHAT_MINI_APPID: [
                    { required: true, message: '请输入Appid', trigger: 'blur' },
                ],
                WECHAT_MINI_SECRET: [
                    { required: true, message: '请输入Secret', trigger: 'blur' }
                ],
            },
        };
    },
    created(){
        get("wechat", "mini_program.default").then(res=>{
            if(res.code == 200 && res.data){
                this.form = {
                    WECHAT_MINI_APPID: res.data.app_id,
                    WECHAT_MINI_SECRET: res.data.secret,
                }
            }
        })
    },
    methods: {
        onSubmit() {
            this.$refs.ruleForm.validate((valid) => {
                let form = this.form
                if(valid){
                    save({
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
        },
    }
};
</script>