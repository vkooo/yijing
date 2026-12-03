<template>
    <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px" label-position="top">
        
        <el-form-item label="Appid" prop="WECHAT_OFFICIAL_ACCOUNT_APPID">
            <el-input v-model="form.WECHAT_OFFICIAL_ACCOUNT_APPID" autocomplete="off"></el-input>
        </el-form-item>
        <el-form-item label="Secret" prop="WECHAT_OFFICIAL_ACCOUNT_SECRET">
            <el-input v-model="form.WECHAT_OFFICIAL_ACCOUNT_SECRET" autocomplete="off"></el-input>
        </el-form-item>  
        
        <el-form-item label="公众号二维码" prop="logo">
            <div class="pic" @click="selectImage">
                <el-image 
                    style="width: 100px; height: 100px"
                    :src="form.WECHAT_OFFICIAL_QRCODE" >
                </el-image>
            </div>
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
              WECHAT_OFFICIAL_ACCOUNT_APPID: [
                  { required: true, message: '请输入Appid', trigger: 'blur' },
              ],
              WECHAT_OFFICIAL_ACCOUNT_SECRET: [
                  { required: true, message: '请输入Secret', trigger: 'blur' }
              ],
          },
      };
  },
  created(){
      get("wechat", "official_account.default").then(res=>{
          if(res.code == 200 && res.data){
              this.form = {
                  WECHAT_OFFICIAL_ACCOUNT_URL: res.data.url,
                  WECHAT_OFFICIAL_ACCOUNT_APPID: res.data.app_id,
                  WECHAT_OFFICIAL_ACCOUNT_SECRET: res.data.secret,
                  WECHAT_OFFICIAL_ACCOUNT_TOKEN: res.data.token,
                  WECHAT_OFFICIAL_ACCOUNT_AES_KEY: res.data.aes_key,
                  WECHAT_OFFICIAL_QRCODE: res.data.qrcode,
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
      },
      selectImage(){
            let _this = this
            _this.$vkPicture(function(data) {
                _this.form.WECHAT_OFFICIAL_QRCODE = data.urls[0]
                _this.$forceUpdate()
            })
        }
  }
};
</script>