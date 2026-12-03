<template>
    <div class="app-container">
        <el-row :gutter="10" class="m-b-8">
            <el-col :span="1.5">
                <el-button type="primary" plain icon="el-icon-plus" size="mini" @click="add"
                    v-auth="['app:wechat:official:draft:create']">新增</el-button>
                <div style="height: 10px;"></div>
                <el-alert
                    type="success"
                    :closable="false"
                >
                    <template slot="title">
                        草稿箱暂不支持在线修改，请前往
                        <a href="https://mp.weixin.qq.com" style="color: blue;" target="_blank">微信公众号管理</a>
                        进行修改
                    </template>
                </el-alert>
            </el-col>
            <right-toolbar @queryTable="rest"></right-toolbar>
        </el-row>

        <div class="contentBox">
            <div id="content" ref="content" :style="{ top: contentTop + 'px' || '', width: contentWidth }">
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
                                            <el-button type="success" circle icon="el-icon-view"
                                            @click="edit(props.index, props.value)" />
                                            <el-button type="danger" circle icon="el-icon-delete" style="margin-top: 5px;"
                                                v-auth="['app:wechat:official:draft:delete']"
                                                @click="del(props.index, props.value)" />
                                            <el-button type="primary" icon="el-icon-upload" style="margin-top: 5px;" circle
                                                @click="send(props.index, props.value)"></el-button>
                                        </template>
                                    </div>
                                    <span class="news_sp">{{ j.title || '未命名图文'}}</span>
                                    <span class="news_sp">{{ j.digest }}</span>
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

        <el-drawer :title="title" :visible.sync="drawerFormVisible" :direction="'rtl'" :append-to-body="true"
            :modal-append-to-body="false" size="85%" custom-class="drawer" ref="drawer">
            <div class="vk-drawer__content p-r-10 p-l-10">
                <el-row type="flex" :gutter="24" class="save_from">
                    <el-col :xl="6" :lg="6" :md="12" :sm="24" :xs="24">
                        <div v-for="(item, i) in data" :key="i">
                            <div v-if="i === 0" :class="{ checkClass: i === current }" @click="onSubSave(i)">
                                <div class="news_pic"
                                    :style="{ backgroundImage: 'url(' + (item.thumb_url ? item.thumb_url : baseImg) + ')', backgroundSize: '100% 100%' }">
                                </div>
                                <span class="news_sp">{{ item.title }}</span>
                            </div>
                            <div v-else class="news_cent" :class="{ checkClass: i === current }" @click="onSubSave(i)">
                                <span class="news_sp1">{{ item.title }}</span>
                                <div class="news_cent_img ivu-mr-8"><img
                                        :src="item.thumb_url ? item.thumb_url : baseImg"></div>
                                <el-button type="danger" circle icon="el-icon-delete"  v-if="!media_id" @click="formDel(i)" />
                            </div>
                        </div>
                        <div class="acea-row row-center-wrapper">
                            <el-button icon="ios-download-outline" class="m-t-20" type="primary"
                               v-if="!media_id" @click="handleAdd">添加图文</el-button>
                        </div>
                    </el-col>
                    <el-col :xl="18" :lg="18" :md="12" :sm="24" :xs="24" v-if="form">
                        <el-form ref="ruleForm" class="ruleForm" :model="form" label-width="100px" :rules="rules"
                            @submit.native.prevent>
                            <el-row :gutter="24">
                                <el-col :span="24" class="ml40">
                                    <el-form-item label="标题：" prop="title">
                                        <el-input v-model="form.title" style="width: 60%;" type="text"
                                            placeholder="请输入文章标题" />
                                    </el-form-item>
                                </el-col>
                                <el-col :span="24" class="ml40">
                                    <el-form-item label="作者：" prop="author">
                                        <el-input v-model="form.author" style="width: 60%;" type="text"
                                            placeholder="请输入作者名称" />
                                    </el-form-item>
                                </el-col>
                                <el-col :span="24" class="ml40">
                                    <el-form-item label="摘要：" prop="digest">
                                        <el-input v-model="form.digest" style="width: 60%;" type="textarea"
                                            placeholder="请输入摘要" />
                                    </el-form-item>
                                </el-col>
                                <el-col :span="24" class="ml40">
                                    <el-form-item label="图文封面：" prop="thumb_url">
                                        <div class="upLoadPicBox" @click="$refs.mediaDialogRef.dialogVisible = true">
                                            <div v-if="form.thumb_url" class="pictrue"><img :src="form.thumb_url"></div>
                                            <div v-else class="upLoad">
                                                <i class="el-icon-camera cameraIconfont" />
                                            </div>
                                        </div>
                                    </el-form-item>
                                    <el-form-item label="正文：" prop="content">
                                        <vk-quill-editor v-model="form.content" @updateValue="(content) => {
                                            form.content = content
                                        }" />
                                    </el-form-item>
                                </el-col>
                                <el-col :span="24" class="ml40">
                                    <el-form-item label="原文链接：" prop="content_source_url">
                                        <el-input v-model="form.content_source_url" style="width: 60%;" type="text"
                                            placeholder="请输入原文链接" />
                                    </el-form-item>
                                </el-col>
                            </el-row>
                        </el-form>
                    </el-col>
                </el-row>
                <div slot="footer" class="vk-drawer__footer" v-if="!media_id">
                    <el-button @click="drawerFormVisible = false">取 消</el-button>
                    <el-button type="primary" v-throttle="2000" @click="submit">确 定</el-button>
                </div>
            </div>
        </el-drawer>

      <mediaDialog ref="mediaDialogRef" type="image" @current="selectedmedia" />
    </div>
</template>
  
<script>
import vueWaterfallEasy from 'vue-waterfall-easy'
import mediaDialog from "../media/dialog"

import { lists, del, update, create, findById, freepublish } from "@/api/app/draft";

import { confirm } from "@/utils/message-box.js";
import { mapState } from "vuex"

const validateUpload = (rule, value, callback) => {
    if (value) {
        callback()
    } else {
        callback(new Error('请上传图文封面'))
    }
}
const validateHref = (rule, value, callback) => {
    const check_www = 'w{3}'+'[^\\s]*';
    const check_http = '(https|http)://'+'[^\\s]*'
    const strRegex = check_www + '|' + check_http;
    const regex = new RegExp(strRegex,'gi')
    if (regex.test(value)) {
        callback()
    } else {
        callback(new Error('请输入正确的链接'))
    }
}

export default {
    components: {
        vueWaterfallEasy,
        mediaDialog
    },
    name: "index",
    computed: {
        ...mapState('user', ["userInfo"]),
    },
    watch:{
        "form.content_source_url":{
            handler(newVal, oldVal){
                let rules = []
                if(newVal){
                    rules = [
                        { required: true, validator: validateHref, trigger: 'change' }
                    ]
                }
                this.rules.content_source_url = rules
            },
            deep: true,
            immediate: true
        }
    },
    data() {
        return {
            baseImg: require('@/assets/images/bjt.png'),
            current: 0,
            data: [
                {
                    title: '',
                    author: '',
                    digest: '',
                    thumb_url: '',
                    content: '',
                    content_source_url: ""
                }
            ],
            query: {},
            imgsArr: [],
            page: 1,
            form: {
                title: '',
                author: '',
                digest: '',
                thumb_url: '',
                content: '',
                content_source_url: ""
            },
            media_id: 0,
            title: "",
            contentTop: "100",
            contentWidth: "97%",
            maxCols: 7,
            drawerFormVisible: false,
            rules: {
                title: [
                    { required: true, message: '请输入标题', trigger: 'blur' }
                ],
                author: [
                    { required: true, message: '请输入作者', trigger: 'blur' }
                ],
                thumb_url: [
                    { required: true, validator: validateUpload, trigger: 'change' }
                ],
                content: [
                    { required: true, message: '请输入正文', trigger: 'change' }
                ],
                digest: [
                    { required: true, message: '请输入文章摘要', trigger: 'blur' }
                ]
            },
        }
    },
    created() {
        this.rest()
    },
    methods: {
        formDel(i) {
            if (i === 0) {
                this.$message.warning('不能再删除了');
            } else {
                this.data.splice(i, 1);
                this.form = {};
            }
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
                // this.$emit('getCentList', value)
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
        add() {
            this.form = {}

            this.data = [
                {
                    title: '',
                    author: '',
                    digest: '',
                    thumb_url: '',
                    content: '',
                    content_source_url: ""
                }
            ]
            this.title = "新增图文";
            this.drawerFormVisible = true
        },

        edit: function (index, e) {
            this.title = "编辑图文";
            findById(e.media_id).then(res => {
                this.media_id = e.media_id
                this.data = res.data
                this.form = this.data[this.current]
                this.drawerFormVisible = true
            })
        },
        send(index, value){
            let fn = () => {
                freepublish(value.media_id).then(res => {
                    if(res.code == 200){
                        this.$message({
                            message: "发表成功",
                            type: "success"
                        })
                    }else{
                        this.$message.error(res.msg)
                    }
                    
                })
            }
            confirm("是否发表文章？", fn);
            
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
        handleAdd() {
            if (!this.check()) return false
            const obj = {
                title: '',
                author: '',
                digest: '',
                thumb_url: '',
                content: ''
            }
            this.data.push(obj)
        },
        check() {
            for (let index in this.data) {
                if (!this.data[index].title) {
                    this.$message.warning('请输入文章的标题');
                    return false;
                }
                else if (!this.data[index].author) {
                    this.$message.warning('请输入文章的作者');
                    return false;
                }
                else if (!this.data[index].digest) {
                    this.$message.warning('请输入文章的摘要');
                    return false;
                }
                else if (!this.data[index].thumb_url) {
                    this.$message.warning('请输入文章的图文封面');
                    return false;
                }
                else if (!this.data[index].content) {
                    this.$message.warning('请输入文章的内容');
                    return false;
                } else {
                    return true
                }
            }
        },
        selectedmedia(res) {
            this.form.thumb_url = res.thumb_url
            this.data[this.current].thumb_url = res.thumb_url
            this.data[this.current].thumb_media_id = res.media_id
            this.$refs.mediaDialogRef.dialogVisible = false
        },
        submit() {
            this.$refs.ruleForm.validate((valid) => {
                if (valid) {
                    let data = [this.saveForm]
                    data = this.current === '' ? data : this.data
                    let api = this.media_id ? update({
                        data: data,
                        mediaId: this.media_id
                    }) : create({
                        data: data
                    })
                    api.then(res => {
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                        this.drawerFormVisible = false
                        this.form = {}
                        this.data = [
                            {
                                title: '',
                                author: '',
                                digest: '',
                                thumb_url: '',
                                content: ''
                            }
                        ]
                        this.rest()
                    })
                } else {
                    return false;
                }
            });
        }
    }
}
</script>

<style scoped lang="scss">
@import '@/styles/material.scss';


.upLoadPicBox {
    .upLoad {
        width: 58px;
        height: 58px;
        line-height: 58px;
        border: 1px dotted rgba(0, 0, 0, .1);
        border-radius: 4px;
        background: rgba(0, 0, 0, .02);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .pictrue, img {
        width: 60px;
        height: 60px;
        border: 1px dotted rgba(0, 0, 0, .1);
        margin-right: 10px;
    }
}

.checkClass {
    border: 1px dashed #0091ff !important;
}
</style>
  
  