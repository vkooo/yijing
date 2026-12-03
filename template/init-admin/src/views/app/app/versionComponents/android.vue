<template>
    <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px" label-position="top">
        
        <el-form-item label="当前版本" prop="android_version">
            <el-input v-model="form.android_version" autocomplete="off"></el-input>
        </el-form-item>
        <el-form-item label="下载链接" prop="android_download_url">
            <el-input v-model="form.android_download_url" autocomplete="off">
                <el-button type="primary" slot="append" @click="selectImage">
                    上传版本
                </el-button>
            </el-input>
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
import { save, get } from "@/api/settings";
import { validateURL } from "@/utils/validate";

export default {
  data() {
      return {
          form: {},
          rules: {
            android_version: [
                { required: true, message: '请输入当前版本', trigger: 'blur' },
            ],
            android_download_url: [
                { validator: (rule, value, callback) => {
                    if(!validateURL(value)){
                        callback(new Error('请输入正确的下载链接'));
                    }
                    callback();
                }, trigger: 'blur' }
            ]
          },
      };
  },
  created(){
    get("vksystem", "app_android").then(res=>{
        if(res.code == 200 && res.data){
            this.form = res.data
        }
    })
  },
  methods: {
      onSubmit() {
        this.$refs.ruleForm.validate((valid) => {
            console.log(valid)
            if(valid){
                save({
                    name: "vksystem",
                    key: "app_android",
                    data: this.form
                }).then(res=>{
                    if(res.code == 200){
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                        this.$store.dispatch('website/init');
                    }
                })
            }
            
        })
      },
      selectImage(){
            let _this = this
            _this.$vkPicture(function(data) {
                _this.form.android_download_url = data.urls[0]
                _this.$forceUpdate()
            })
        }
  }
};
</script>