<template>
    <el-dialog :visible.sync="dialogVisible" append-to-body 
        :title="'素材' + titleList[type]" width="90%" >
        <media ref="mediaRef" :type="type" @current="(value)=>{
            $emit('current', value)
        }" />
    </el-dialog>
</template>
<script>
import media from "./index";
export default {
    components:{media},
    props:{
        type: {
            type: String,
            default: '',
        },
    },
    watch: {
        dialogVisible: {
            handler(newVal, oldVal){
                if(newVal){
                    this.$nextTick(function(){
                        this.$refs.mediaRef.activeName = this.type
                        this.$refs.mediaRef.rest()
                    })
                }
            },
            deep: true
        }
    },
    data() {
        return{
            dialogVisible: false,
            titleList: {
                image: "图片",
                voice: "声音",
                video: "视频",
            }
        }
    }
}
</script>