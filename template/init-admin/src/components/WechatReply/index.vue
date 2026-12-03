<template>
    <div>
        <el-row :gutter="30">
            <el-col v-bind="grid" class="acea-row">
                <div class="left mb15 ml40">
                    <img class="top" src="@/assets/images/mobilehead.png" />
                    <img class="bottom" src="@/assets/images/mobilefoot.png" />
                    <div class="centent">
                        <div class="time-wrapper">
                            <span class="time">10:20</span>
                        </div>
                        <div v-if="formValidate.type !== 'news'" class="view-item text-box clearfix">
                            <div class="avatar fl">
                                <img src="@/assets/logo.png" />
                            </div>
                            <div class="box-content fl">
                                <span v-if="formValidate.type === 'text'" v-html="formValidate.data.content"
                                    style="white-space: pre-wrap;" />
                                <template v-if="formValidate.data.src">
                                    <div v-if="formValidate.type === 'image'" class="box-content_pic">
                                        <img :src="formValidate.data.src" />
                                    </div>
                                    <div v-if="formValidate.type === 'voice'">
                                        <audio :src="formValidate.data.src" controls width="100%" />
                                    </div>
                                    <div v-if="formValidate.type === 'video'">
                                        <video :src="formValidate.data.src" controls width="100%" />
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div v-if="formValidate.type === 'news'">
                            <div v-for="(j, i) in formValidate.data.list" :key="i">
                                <div v-if="i === 0">
                                    <div class="news_pic mb15"
                                        :style="{ backgroundImage: 'url(' + (j.thumb_url) + ')', backgroundSize: '100% 100%' }" />
                                    <span class="news_sp">{{ j.title }}</span>
                                </div>
                                <div v-else class="news_cent">
                                    <span v-if="j.title" class="news_sp1">{{ j.title }}</span>
                                    <div v-if="j.thumb_url" class="news_cent_img">
                                        <img :src="j.thumb_url" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </el-col>
            <el-col :xl="11" :lg="12" :md="14" :sm="22" :xs="22">
                <div class="box-card right ml50">
                    <el-form ref="formValidate" :model="formValidate" :rules="ruleValidate" label-width="100px" class="m-t-20"
                        @submit.native.prevent>
                        
                        <el-form-item label="关键词：" v-if="keyword" prop="keyword">
                            <el-input
                                v-model="formValidate.keyword"
                                style="width: 90%;"
                            />
                        </el-form-item>
                        <el-form-item label="规则状态：">
                            <el-radio-group v-model="formValidate.status">
                                <el-radio :label="1">启用</el-radio>
                                <el-radio :label="0">禁用</el-radio>
                            </el-radio-group>
                        </el-form-item>
                        <el-form-item label="消息类型：" prop="type">
                            <el-select v-model="formValidate.type" placeholder="请选择规则状态" style="width: 90%;"
                                @change="RuleFactor(formValidate.type)">
                                <el-option label="文字消息" value="text">文字消息</el-option>
                                <el-option label="图片消息" value="image">图片消息</el-option>
                                <el-option label="声音消息" value="voice">声音消息</el-option>
                                <el-option label="视频消息" value="video">视频消息</el-option>
                                <el-option label="图文消息" value="news">图文消息</el-option>
                            </el-select>
                        </el-form-item>
                        <el-form-item v-if="formValidate.type === 'text'" label="规则内容：" prop="content">
                            <el-input type="textarea" v-model="formValidate.data.content" placeholder="请填写规则内容"
                                style="width: 90%;" />
                        </el-form-item>
                        <el-form-item prop="src" v-if="formValidate.type === 'news'
                            || formValidate.type === 'image'
                            || formValidate.type === 'voice'
                            || formValidate.type === 'video'
                            " :label="formValidate.type === 'image' ? '选择图片：' :
        formValidate.type === 'voice' ? '选择音频：' :
            formValidate.type === 'video' ? '选择视频：' : '选择图文：'

        ">
                            <el-button type="primary" @click="choose">点击选择</el-button>
                        </el-form-item>
                    </el-form>
                </div>
                <el-col :span="24">
                    <div class="acea-row row-center">
                        <el-button type="primary" class="ml50" :loading="loading" @click="submit">保存并发布</el-button>
                    </div>
                </el-col>
            </el-col>
        </el-row>

        <mediaDialog ref="mediaDialogRef" :type="formValidate.type" @current="selectedmedia" />
        <freepublishDialog ref="freepublishDialogRef" @current="selectedfreepublish" />
    </div>
</template>
    
<script>
import mediaDialog from "@/views/app/wechat/official/media/dialog"
import freepublishDialog from "@/views/app/wechat/official/freepublish/dialog.vue"

export default {
    components: { mediaDialog, freepublishDialog },
    name: "Index",
    props: ["form", "keyword"],
    watch: {
        form: {
            handler(newVal, oldVal) {
                if(newVal){
                    if (newVal.type) {
                        this.formValidate = newVal
                    }
                }
            },
            deep: true,
            immediate: true
        },
        keyword: {
            handler(newVal, oldVal) {
                this.ruleValidate.keyword = [
                    { required: true, message: "请填写关键词", trigger: "change" }
                ]
            },
            deep: true,
            immediate: true
        }
    },
    data() {
        const validateContent = (rule, value, callback) => {
            if (this.formValidate.type === "text") {
                if (this.formValidate.data.content === "") {
                    callback(new Error("请填写规则内容"));
                } else {
                    callback();
                }
            }
        };
        const validateSrc = (rule, value, callback) => {
            if (
                (this.formValidate.data.src === "" && this.formValidate.type !== 'news')
                || (!this.formValidate.data.article_id && this.formValidate.type === 'news')
            ) {
                callback(new Error("请上传"));
            } else {
                callback();
            }
        };
        return {
            loading: false,
            grid: {
                xl: 7,
                lg: 12,
                md: 10,
                sm: 24,
                xs: 24
            },
            formValidate: {
                status: 1,
                type: "",
                keyword: "",
                data: {
                    content: "",
                    src: "",
                    list: [],
                    article_id: null,
                    media_id: null
                }
            },
            ruleValidate: {
                type: [
                    { required: true, message: "请选择消息类型", trigger: "change" }
                ],
                content: [
                    { required: true, validator: validateContent, trigger: "blur" }
                ],
                src: [{ required: true, validator: validateSrc, trigger: "change" }]
            },
        };
    },
    methods: {
        selectedmedia(res) {
            console.log(res)
            this.$refs.mediaDialogRef.dialogVisible = false

            let url
            if (this.formValidate.type == 'image') {
                url = res.thumb_url
            } else {
                url = res.path
            }
            this.formValidate.data.src = url
            this.formValidate.data.media_id = res.media_id

        },
        selectedfreepublish(res) {
            this.formValidate.data.list = res.content.news_item
            this.formValidate.data.article_id = res.article_id
            this.$refs.freepublishDialogRef.dialogVisible = false
        },
        choose() {
            if (this.formValidate.type == 'news') {
                this.$refs.freepublishDialogRef.dialogVisible = true
            } else {
                this.$refs.mediaDialogRef.dialogVisible = true
            }
        },
        // 下拉选择
        RuleFactor(type) {
            switch (type) {
                case "text":
                    this.formValidate.data.src = "";
                    this.formValidate.data.article_id = null;
                    this.formValidate.data.media_id = null;
                    this.formValidate.data.list = [];

                    break;
                case "news":
                    this.formValidate.data.src = "";
                    this.formValidate.data.content = "";
                    break;
                default:
                    this.formValidate.data.list = [];
                    this.formValidate.data.article_id = null;
                    this.formValidate.data.media_id = null;
                    this.formValidate.data.content = "";
                    this.formValidate.data.src = "";
            }
        },
        rest(){
            this.formValidate = {
                status: 1,
                type: "",
                keyword: "",
                data: {
                    content: "",
                    src: "",
                    list: [],
                    article_id: null,
                    media_id: null
                }
            }
        },
        // 保存
        submit() {
            this.$refs.formValidate.validate(valid => {
                if (valid) {
                    this.loading = true;
                    this.$emit("submit", this.formValidate)
                } else {
                    return false;
                }
            });
        },
    }
};
</script>
    
<style scoped lang="scss">
.arrbox {
    background-color: white;
    font-size: 12px;
    border: 1px solid #dcdee2;
    border-radius: 6px;
    margin-bottom: 0px;
    padding: 0 5px;
    text-align: left;
    box-sizing: border-box;
    width: 90%;
}

.arrbox_ip {
    font-size: 12px;
    border: none;
    box-shadow: none;
    outline: none;
    background-color: transparent;
    padding: 0;
    margin: 0;
    width: auto !important;
    max-width: inherit;
    min-width: 80px;
    vertical-align: top;
    color: #34495e;
    margin: 2px;
}

.left {
    min-width: 390px;
    min-height: 550px;
    position: relative;
    padding-left: 40px;
}

.top {
    position: absolute;
    top: 0px;
}

.bottom {
    position: absolute;
    bottom: 0px;
}

.centent {
    background: #f4f5f9;
    min-height: 545px;
    width: 320px;
    padding: 15px;
    box-sizing: border-box;
}

.right {
    background: #fff;
    min-height: 300px;
}

.box-content {
    position: relative;
    max-width: 60%;
    min-height: 40px;
    margin-left: 15px;
    padding: 10px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    word-break: break-all;
    word-wrap: break-word;
    line-height: 1.5;
    border-radius: 5px;
}

.box-content_pic {
    width: 100%;
}

.box-content_pic img {
    width: 100%;
    height: auto;
}

.box-content:before {
    content: "";
    position: absolute;
    left: -13px;
    top: 11px;
    display: block;
    width: 0;
    height: 0;
    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-top: 10px solid #ccc;
    -webkit-transform: rotate(90deg);
    transform: rotate(90deg);
}

.box-content:after {
    content: "";
    content: "";
    position: absolute;
    left: -12px;
    top: 11px;
    display: block;
    width: 0;
    height: 0;
    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-top: 10px solid #f5f5f5;
    -webkit-transform: rotate(90deg);
    transform: rotate(90deg);
}

.time-wrapper {
    margin-bottom: 10px;
    text-align: center;
    margin-top: 62px;
}

.time {
    display: inline-block;
    color: #f5f5f5;
    background: rgba(0, 0, 0, 0.3);
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 12px;
}

.text-box {
    display: flex;
}

.avatar {
    width: 40px;
    height: 40px;
}

.avatar img {
    width: 100%;
    height: 100%;
}

.modelBox {
    .ivu-modal-body {
        padding: 0 16px 16px 16px !important;
    }
}

.news_pic {
    width: 100%;
    height: 150px;
    overflow: hidden;
    position: relative;
    background-size: 100%;
    background-position: center center;
    border-radius: 5px 5px 0 0;
    padding: 10px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    align-items: flex-end;

    .news_sp {
        font-size: 12px;
        color: #000000;
        background: #fff;
        width: 100%;
        height: 38px;
        line-height: 38px;
        padding: 0 12px;
        box-sizing: border-box;
        display: block;
    }
}

.news_cent {
    width: 100%;
    height: auto;
    background: #fff;
    border-top: 1px dashed #eee;
    display: flex;
    padding: 10px;
    box-sizing: border-box;
    justify-content: space-between;

    .news_sp1 {
        font-size: 12px;
        color: #000000;
        width: 71%;
    }

    .news_cent_img {
        width: 81px;
        height: 46px;
        border-radius: 6px;
        overflow: hidden;

        img {
            width: 100%;
            height: 100%;
        }
    }
}
</style>
    