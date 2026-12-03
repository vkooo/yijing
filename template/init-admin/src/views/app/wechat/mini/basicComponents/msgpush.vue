<template>
    <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px" label-position="top">
        <el-form-item label="服务器地址(URL)">
            <el-link type="primary"
                v-clipboard:copy="form.WECHAT_MINI_URL"
                v-clipboard:success="firstCopySuccess"
                v-clipboard:error="firstCopyError"  
            > 
                {{ form.WECHAT_MINI_URL }}
                <i class="el-icon-copy-document el-icon--right"></i>
            </el-link>
        </el-form-item>
        
        <el-form-item label="Token(令牌)" prop="WECHAT_MINI_TOKEN">
            <el-input v-model="form.WECHAT_MINI_TOKEN" autocomplete="off"></el-input>
            <div class="vk-desc">必须为英文或数字，长度为3-32字符</div>
        </el-form-item>
        
        <el-form-item label="EncodingAESKey" prop="WECHAT_MINI_AES_KEY">
            <el-input v-model="form.WECHAT_MINI_AES_KEY" autocomplete="off"></el-input>
            <div class="vk-desc">消息加密密钥由43位字符组成，字符范围为A-Z,a-z,0-9</div>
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
                    WECHAT_MINI_URL: res.data.url,
                    WECHAT_MINI_APPID: res.data.app_id,
                    WECHAT_MINI_SECRET: res.data.secret,
                    WECHAT_MINI_TOKEN: res.data.token,
                    WECHAT_MINI_AES_KEY: res.data.aes_key,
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
        firstCopySuccess(e) {
            console.log("copy arguments e:", e);
            this.$message({
                message: "复制成功！",
                type: "success"
            })
        },
        firstCopyError(e) {
            console.log("copy arguments e:", e);
            this.$message({
                message: "复制失败！",
                type: "success"
            })
        }
    }
};
</script>