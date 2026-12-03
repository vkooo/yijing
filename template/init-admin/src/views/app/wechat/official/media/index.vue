<template>
    <div class="app-container">
        
        <el-row :gutter="10" class="m-b-8">
            <el-col :span="1.5">
                <el-button type="primary" 
                    v-if="activeName == 'image'"
                    plain icon="el-icon-upload" size="mini" @click="upload"
                    v-auth="['app:wechat:official:media:upload']">上传</el-button>
                    <el-upload
                        v-else
                        ref="upload"
                        :action="$utils.uploadUrl()"
                        :show-file-list="false"
                        :auto-upload="true"
                        :headers="headers"
                        :on-success="successUpload"
                        :accept="accept[activeName]"
                    >
                        <el-button plain icon="el-icon-upload" size="mini" slot="trigger" type="primary">
                            上传
                        </el-button>
                    </el-upload> 
                    
            </el-col>
            <right-toolbar @queryTable="()=>{
                $refs[activeName].rest()
            }"></right-toolbar>
        </el-row>

        <el-tabs v-model="activeName" @tab-click="()=>{
            $nextTick(function(){
                $refs[activeName].rest()
            })
            }">
            <el-tab-pane label="图片" name="image"
                v-if="type == 'image' || type == ''"        
            >
                <waterfall 
                v-if="activeName == 'image'"
                type="image"
                ref="image" :selected="true" @current="(value)=>{
                    $emit('current', value)
                }"/>
            </el-tab-pane>
            <el-tab-pane label="语音" name="voice"
                v-if="type == 'voice' || type == ''"    
            >
                <waterfall 
                    v-if="activeName == 'voice'"
                    type="voice"
                    ref="voice" :selected="true" @current="(value)=>{
                    $emit('current', value)
                }"/>
            </el-tab-pane>
            <el-tab-pane 
                v-if="type == 'video' || type == ''"
                label="视频" name="video">
                <waterfall 
                type="video"
                ref="video" :selected="true" @current="(value)=>{
                    $emit('current', value)
                }"/>
            </el-tab-pane>
        </el-tabs>
            
    </div>
</template>
  
<script>


import waterfall from "./waterfall"
import { upload } from "@/api/app/media";
import { getHeaders } from '@/utils'

export default {
    props:{
        type: {
            type: String,
            default: '',
        },
    },
    components: {
        waterfall,
    },
    name: "index",
    computed:{
        headers: function(){
            return getHeaders();
        },
    },
    data() {
        return {
            activeName: "image",
            accept: {
                voice: ".mp3,.wma,.wav,.amr",
                video: ".mp4",
            },
        }
    },
    mounted(){
        this.rest()
    },
    methods: {
        rest(){
            this.$nextTick(function(){
                this.$refs[this.activeName].rest()
            })
        },
        successUpload(response, file, fileList){
            const data = response.data
            if(response.code == 200){
                upload({
                    file: data.full_url,
                    type: this.activeName
                }).then((res)=>{
                    this.$message({
                        message: "上传成功",
                        type: "success"
                    })
                    this.rest()
                })
            }else{
                this.$message.error(response.msg)
            }
        },
        upload(){
            let _this = this
            _this.$vkPicture(function (data) {
                upload({
                    file: data.urls[0],
                    type: _this.activeName
                }).then((res)=>{
                    _this.$message({
                        message: "上传成功",
                        type: "success"
                    })
                    _this.rest()
                })
            })
        },
    }
}
</script>

<style scoped lang="scss">


::v-deep .el-tabs__content{
    position: static !important;
}
</style>
  
  