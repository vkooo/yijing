<template>
    <div class="app-container"  :class="{'el-dialog-div': selected}">
        <el-row :gutter="10" class="m-b-8">
            <right-toolbar @queryTable="rest"></right-toolbar>
        </el-row>

        <div class="contentBox">
            <div id="content" ref="content"  :style="{ top: getContentTop() + 'px' || '', width: geContentWidth() }">
                <vue-waterfall-easy ref="waterfall" :imgs-arr="imgsArr" :max-cols="maxCols" :reach-bottom-distance="30"
                    @click="clickFn" @scrollReachBottom="getData">
                    <div v-if="props.value.length !== 0" slot-scope="props" class="img-info">
                        <div>
                            <div v-for="(j, i) in props.value.content.news_item" :key="i">
                                <div v-if="i === 0">
                                    <div class="news_pic"
                                        :style="{ backgroundImage: 'url(' + (j.thumb_url) + ')', backgroundSize: '100% 100%' }"
                                        @mouseenter="mouseenterOut(j)" @mouseleave="mouseenterOver(j)">
                                        <template v-if="j.isDel">
                                            <el-button type="danger" circle icon="el-icon-delete" style="margin-top: 5px;"
                                                v-auth="['app:wechat:official:freepublish:delete']" @click="del(props.index, props.value)" />
                                        </template>
                                    </div>
                                    <span class="news_sp">{{ j.title }}</span>
                                </div>
                                <div v-else class="news_cent">
                                    <span v-if="j.digest" class="news_sp1">{{ j.title }}</span>
                                    <div v-if="j.thumb_url" class="news_cent_img"><img :src="j.thumb_url">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div slot="waterfall-over" />
                </vue-waterfall-easy>
            </div>
        </div>

    </div>
</template>
  
<script>
import vueWaterfallEasy from 'vue-waterfall-easy'

import { lists, del } from "@/api/app/freepublish";

import { confirm } from "@/utils/message-box.js";
import { mapState } from "vuex"


export default {
    props:{
        selected: {
            type: Boolean,
            default: false,
        },
    },
    components: {
        vueWaterfallEasy,
    },
    name: "index",
    computed: {
        ...mapState('user', ["userInfo"]),
    },
    data() {
        return {
            query: {},
            imgsArr: [],
            maxCols: 7,
        }
    },
    created() {
        this.rest()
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
                this.$emit('current', value)
            }
        },
        queryData() {
            this.query = {
                page: 1,
            }
        },
        del: function (index, e) {
            let fn = () => {
                console.log(e)
                del(e.article_id).then((response) => {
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
    }
}
</script>

<style scoped lang="scss">
@import '@/styles/material.scss';

</style>
  
  