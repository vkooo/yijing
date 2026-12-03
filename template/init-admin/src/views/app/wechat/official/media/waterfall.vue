<template>
    <div class="app-container" :class="{'el-dialog-div': selected}">
        
        <div class="contentBox">
            <div id="content" ref="content" :style="{ top: getContentTop() + 'px' || '', width: geContentWidth() }">
            
                <vue-waterfall-easy ref="waterfall" :imgs-arr="imgsArr" :max-cols="maxCols" :reach-bottom-distance="30"
                    @click="clickFn" @scrollReachBottom="getData">
                    <div v-if="props.value.length !== 0" slot-scope="props" class="img-info">
                        <div class="news_pic"
                            :style="{ backgroundImage: 'url(' + (props.value.thumb_url) + ')', backgroundSize: '100% 100%' }"
                            @mouseenter="mouseenterOut(props.value)" @mouseleave="mouseenterOver(props.value)">
                            <template v-if="props.value.isDel">
                                <el-button type="danger" circle icon="el-icon-delete" style="margin-top: 5px;"
                                v-auth="['app:wechat:official:media:delete']" @click="del(props.index, props.value)" />
                                <el-button type="danger" circle style="margin-top: 5px;"
                                    v-if="type !== 'image'"
                                    :icon="type == 'voice'? 'el-icon-caret-right': type == 'video'? 'el-icon-video-camera': ''"
                                    @click="getMedia(props.index, props.value)" ></el-button>
                            </template>
                        </div>
                        <span class="news_sp">{{ props.value.name }}</span>
                    </div>
                    <div slot="waterfall-over" />
                </vue-waterfall-easy>
            </div>
        </div>
        <el-dialog :visible.sync="dialogVisible" append-to-body >
            <template v-if="type == 'video'">
                <video ref="videoRef" :src="currentPath" width="100%" controls></video>
            </template>
            <template v-else>
                <audio ref="audioRef" :src="currentPath" controls></audio>
            </template>
        </el-dialog>
    </div>
</template>
  
<script>
import vueWaterfallEasy from 'vue-waterfall-easy'

import { lists, del, getMediaById } from "@/api/app/media";

import { confirm } from "@/utils/message-box.js";
import { mapState } from "vuex"
import waterfall from "./waterfall"

export default {
    props:{
        selected: {
            type: Boolean,
            default: false,
        },
        type: {
            type: String,
            default: "image",
        },
    },
    components: {
        vueWaterfallEasy,
        waterfall,
    },
    watch: {
        dialogVisible: {
            handler(newVal, oldVal){
                if(!newVal){
                    this.$nextTick(function(){
                        if(this.$refs.audioRef){
                            this.$refs.audioRef.pause()
                        }
                        if(this.$refs.videoRef){
                            this.$refs.videoRef.pause()
                        }
                    })
                }
            },
            deep: true,
        }
    },
    name: "index",
    computed: {
        ...mapState('user', ["userInfo"]),
    },
    data() {
        return {
            activeName: "image",
            imgsArr: [],
            query: {},
            title: "",
            maxCols: 7,
            dialogVisible: false,
            currentPath: ""
        }
    },
    methods: {
        geContentWidth(){
            if(this.selected){
                return "93%"
            }
            return "97%"
        },
        getContentTop(){
            if(this.selected){
                return "10"
            }
            return "90"
        },
        getData() {
            let that = this
            that.query.type = this.type
            
            lists(that.query).then(res => {
                if (res.code === 200) {
                    const list = res.data;
                    if (list.length == 0) {
                        this.$nextTick(() => {
                            this.$refs.waterfall.waterfallOver()
                        })
                        this.query.page = this.query.page - 1
                    } else {
                        this.query.page = this.query.page + 1
                        this.imgsArr = this.imgsArr.concat(list) || []
                    }
                }
            }).catch(error => {
                console.log(error)
            })
        },
        clickFn(event, { index, value }) {
            event.preventDefault()
            if (event.target.tagName.toLowerCase() === 'div') {
                
                if(this.type == "image"){
                    this.$emit('current', value)
                    return 
                }
                getMediaById(this.type, value.media_id).then((response) => {
                    value.path = response.data
                    this.$emit('current', value)
                }).catch((error) => {
                    console.log(error);
                })
            }
        },
        queryData() {
            this.query = {
                page: 1,
            }
        },
        del: function (index, e) {
            let fn = () => {
                del(e.media_id).then((response) => {
                    this.$message({
                        type: 'success',
                        message: response.msg,
                    });
                    this.imgsArr.splice(index, 1)
                    
                }).catch((error) => {
                    console.log(error);
                })
            }
            confirm("是否永久删除该数据？", fn);
        },
       
        rest: function () {
            this.imgsArr = []
            this.queryData()
            this.getData();
        },
        mouseenterOut(item) {
            this.$set(item, 'isDel', true)
        },
        // 鼠标移出
        mouseenterOver(item) {
            this.$set(item, 'isDel', false)
        },
        onSubSave(i) {
            this.current = i
            this.data.map((item, index) => {
                /* eslint-disable */
                if (index === this.current) {
                    this.form = this.data[this.current];
                }
            })
        },
        getMedia(index, e){
            getMediaById(this.type, e.media_id).then((response) => {
                this.currentPath = response.data
                this.$message({
                    type: 'success',
                    message: response.msg,
                });
                this.dialogVisible = true
            }).catch((error) => {
                console.log(error);
            })
        },
        selectImage() {
            let _this = this
            _this.$vkPicture(function (data) {
                _this.form.thumb_url = data.urls[0]
                _this.data[_this.current].thumb_url = data.urls[0]
                _this.data[_this.current].update_thumb_url = 1
                _this.$forceUpdate()
            })
        },
    }
}
</script>

<style scoped lang="scss">
@import '@/styles/material.scss';

</style>
  
  