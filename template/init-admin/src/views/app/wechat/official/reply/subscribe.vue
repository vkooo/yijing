<template>
  <div class="app-container">
    <wechat-reply ref="wechatReplyRef" :form="formValidate" @submit="submit"></wechat-reply>
  </div>
</template>
  
<script>
import WechatReply from "@/components/WechatReply"
import { save, get } from "@/api/settings";

export default {
  components: { WechatReply },
  name: "Index",
  data() {
    return{
      formValidate: {}
    }
  },
  mounted(){
    this.init()
  },
  methods: {
    
    // 详情
    init(){
      get("wechatApp", "replySubscribe").then(res => {
        const info = res.data || null;
        const data = info.data || {}
        this.formValidate = {
          status: info.status || 1,
          type: info.type || "",
          key: info.key || "",
          data: {
            content: data.content || "",
            src: data.src || "",
            list: data.list || []
          },
        };
      })
      .catch(err => {
        console.log(err)
        this.$message.error(err.msg);
      })
    },
    // 保存
    submit(value) {
      save({
        name: "wechatApp",
        key: "replySubscribe",
        data: value
      }).then(res=>{
      this.loading = false;
        if(res.code == 200){
          this.$message.success(res.msg)
          this.$refs.wechatReplyRef.loading = false
        }else{
          this.$message.error(res.msg)
        }
      })
    },
  }
};
</script>