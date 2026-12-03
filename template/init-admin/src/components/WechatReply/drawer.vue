<template>
    <el-drawer :visible.sync="drawerVisible" 
    :direction="'rtl'" 
    :title="title"
    :append-to-body="true" :modal-append-to-body="false"
    append-to-body size="60%" >
        <wechat-reply ref="wechatReplyRef" :keyword="true" :form="form" @submit="(value)=>{
            $emit('submit', value)
        }" />
    </el-drawer>
</template>
<script>
import WechatReply from "./index";
export default {
    props: ["form", "title"],
    components:{WechatReply},
    data() {
        return{
            drawerVisible: false
        }
    },
    watch:{
        drawerVisible: {
            handler(newVal, oldVal){
                if(!newVal){
                    this.close()
                }
            },
            deep: true,
            immediate: true
        }
    },
    methods:{
        close(){
            if(this.$refs.wechatReplyRef){
                this.$refs.wechatReplyRef.loading = false
                this.drawerVisible = false
                this.$refs.wechatReplyRef.rest()
            }
        }
    }
}
</script>