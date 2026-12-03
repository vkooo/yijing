<template>
    <form-create ref="fc" v-loading="loading" :option="option" :rule="rule" class="formBox" handle-icon="false" @submit="onSubmit" />
</template>
  
<script>

import formCreate from '@form-create/element-ui'
import { get, save } from "@/api/settings";
import { getHeaders } from '@/utils'


export default {
    name: 'payType',
    data() {
        return {
            rule: [
                {
                    type: 'upload',
                    field: 'file',
                    title: '上传校验文件',
                    value: "",
                    props: {
                        headers: getHeaders(),
                        limit: 1,
                        uploadType: 'file',
                        action: this.$utils.uploadUrl(),
                        onSuccess(res, file) {
                            if (res.code === 200) {
                                file.url = res.data
                            } else {
                                this.$message.error(res.msg || '上传失败')
                            }
                        }
                    },
                    value: []
                }
            ],
            option: {
                form: {
                    labelWidth: '150px'
                },
            },
            FormData: null,
            loading: false
        }
    },
    components: {
        formCreate: formCreate.$form()
    },
    mounted() {
        this.init()
    },
    methods: {
        init() {
            this.loading = true
            get("wechatApp", "isUploadFile").then(async res => {
                if( res.data){
                    this.rule[0].value = res.data
                }
                
                
                this.loading = false
            }).catch(res => {
                this.$message.error(res.message)
                this.loading = false
            })
        },
        onSubmit(formData) {
            if(!formData.file){
                this.$message.error("请上传校验文件")
                return
            }
            save({
                name: "wechatApp",
                key: "isUploadFile",
                data: formData.file
            }).then(res=>{
                if(res.code == 200){
                    this.$message({
                        message: "操作成功",
                        type: "success"
                    })
                }
            })
        }
    }
}
</script>
  
<style scoped></style>
  