<template>
    <div class="app-container">
        <el-page-header @back="$router.push('/diy/page')" class="header">
            <div slot="content" class="content vk-flex">
                <div>
                    装修页面
                </div>
                <div>
                    <el-button type="primary" size="small">预览</el-button>
                    <el-button type="success" size="small">保存</el-button>
                    <el-button size="small" @click="$router.push('/diy/page')">关闭</el-button>
                </div>
            </div>
        </el-page-header>
        <div class="panel-body vk-flex ng-scope">
            <div class="dsn-panel-left m-l-0 m-t-0">
                <div class="search-div">
                    <el-input placeholder="搜索功能/组件" prefix-icon="el-icon-search" v-model="keywordModule" />
                </div>
                <div class="panel-content">
                    <div class="m-b-10" style="color: #999;font-size: 12px;">点击或拖动使用组件</div>
                    <el-collapse v-model="activeModule">
                        <el-collapse-item :title="item.title" v-for="(item, index) in modules" :name="index + ''">
                            <div class="item-options-div">
                                <div class="options-div" v-for="(ite, ind) in item.list" @click="moduleClick(ite, ind)">
                                    <img src="https://dd.yc8d.cn/static/admin/img/notice.png">
                                    <div class="text-div">{{ ite.title }}</div>
                                </div>
                            </div>
                        </el-collapse-item>
                    </el-collapse>
                </div>
            </div>
            <div class="dsn-phone vk-flex">
                <div class="dsn-phone-content">
                    <div class="dsn-topbar">
                        <div class="dsn-topbar-item">
                            <i class="el-icon-s-data" /> SG网络
                        </div>
                        <div class="dsn-topbar-item">
                            12:00
                        </div>
                        <div class="dsn-topbar-item">
                            100% <i class="battery" />
                        </div>
                    </div>
                    <div class="dsn-body">
                        <iframe ref="previewIframeRef" id="previewIframeRef" :src="src" />
                    </div>
                </div>
            </div>
            <div class="dsn-panel-right m-l-0 m-t-0">
                <div v-if="comIndex > -1">
                    <div class="dsn-panel-right-title">
                        {{ comData.title }}
                        <i class="el-icon-close" />
                    </div>
                    <component 
                        :is="com" 
                        :data="comData"
                        :index="comIndex"
                        :isInit="isInit"
                        @updated="componentUpdated"
                    >

                    </component>
                </div>
            </div>
        </div>
    </div>
</template>
  
<script>
import { mapState } from "vuex"
import { get } from "@/api/settings";

export default {
    name: "index",
    computed: {
        ...mapState('user', ["userInfo"]),
        src(){
            return "http://localhost:8080/#/diy/index?mode=preview";
            return process.env.VUE_APP_BASE_DOMAIN + '/h5';
        },
        comData(){
            if(this.comIndex > -1){
                return this.list[this.comIndex].data
            }
            return {}
        },
        isInit(){
            return this.list[this.comIndex].isInit
        },
    },
    data() {
        return {
            keywordModule: "",
            activeModule: "",
            modules: [],
            com: null,
            comIndex: -1,
            list: [],
        }
    },
    created() {
        this.init()
    },
    mounted() {
        window.addEventListener("message", this.receiveMessage);
	},
    methods: {
        init(){
            get("diy", "modules").then(res=>{
                if(res.code == 200 && res.data){
                    this.modules = res.data
                }
            })
        },
        loadComponent(){
            if(this.comIndex > -1){
                const moduleId = this.list[this.comIndex].moduleId
                const com = (resolve) => require([`./edit-${moduleId}.vue`], resolve)
                this.com = com
            }
        },
        moduleClick(e, moduleId){
            if(typeof this.list !== "object" || !Array.isArray(this.list))
                return

            if (moduleId === "float" && this.list?.some(({ moduleId }) => moduleId === "float")) {
                return this.$message.error("浮动按钮组件只能添加1个");
            }
                
            const data = JSON.parse(JSON.stringify(e))

            const id = this.$utils.generateRandomString()

            let params = {
                id: id,
                moduleId: moduleId,
                data: data,
                isInit: true,
            }
            this.list.push(params) 
            
            this.comIndex = this.list.length - 1

            this.loadComponent()
            this.sendMessage(params)
        },
        sendMessage(){
            const iframe = this.$refs.previewIframeRef;
            
            iframe.contentWindow.postMessage(this.list, this.src);
        },
        receiveMessage(event) {
            console.log("后端 Received from iframe:", event.data);
            if(typeof event.data === "object"){
                let { list, index, type }= event.data
                list[index].isInit = false

                this.list = list
                this.comIndex = index

                /**
                 * type事件
                 * sortable 更改排序
                 * checked 选中
                 * remove 删除
                 */
                if(type === "sortable" || type === "checked"){
                    this.loadComponent()
                }
            }
        },
        componentUpdated({index, data}){
            this.list[index].data = data
            this.sendMessage()
        },
    }
}
</script>
  
<style scoped lang="scss">
@import "@/styles/addons/designer.scss";

.app-container{
    padding: 0;
    margin: 0;
    
    .header{
        background: #273de3;
        height: 60px;
        line-height: 60px;
        color: #fff;
        padding: 0 20px;
        ::v-deep .el-page-header__content{
            flex: 1 !important;
            .content{
                color: #fff;
                width: 100%;
                justify-content: space-between;
            }
        }
    }
    .panel-body{
        align-items: flex-start;
        justify-content: space-between;
        background: #f8f8f8;
        height: calc(100vh - 60px);
        .dsn-panel-left, .dsn-panel-right{
            width: auto;
            height: 100%;
            background: #fff;
        }
        .dsn-panel-left{
            width: 290px;
            .search-div{
                width: 90%;
                height: 60px;
                display: flex;
                align-items: center;
                justify-content: flex-start;
                margin: 0 auto;
            }
            .panel-content{
                width: 90%;
                margin: 0 auto;
                justify-content: center;
                .item-options-div{
                    width: 100%;
                    margin: 0 auto;
                    display: flex;
                    align-items: center;
                    justify-content: flex-start;
                    flex-wrap: wrap;
                    box-sizing: border-box;
                    overflow-y: auto;
                    .options-div{
                        height: auto;
                        width: 65px;
                        background: #fff;
                        border-radius: 5px;
                        font-size: 13px;
                        color: #333;
                        text-align: center;
                        cursor: pointer;
                        margin: 6px 8px;
                        display: flex;
                        flex-direction: column;
                        justify-content: space-between;
                        align-items: center;
                        transition: all .3s;
                        &:hover {
                            img{
                                transition: all .3s;
                                box-shadow: 0 0 10px 0 rgba(24,144,255,.3);
                            }
                            .text-div{color:#3772e8;}
                        }
                        img{
                            width: 50px;
                            height: 50px;
                        }
                        .text-div{
                            font-size: 13px;
                            font-weight: bold;
                            padding: 4px 0px;
                        }
                    }
                }
            }
        }
        .dsn-panel-right{
            padding: 10px;
            width: 400px;
            .dsn-panel-right-title{
                font-size: 16px;
                font-weight: bold;
                color: #2D2D2D;
                width: 100%;
                padding: 9px 0;
                display: flex;
                justify-content: space-between;
            }
        }
        .dsn-phone{
            width: 380px;
            height: 100%;
            padding: 10px 0;
            border-radius: 5px;
            overflow: hidden;

            .dsn-phone-content{
                height: 100%;
                width: 100%;
                box-shadow: 0 0 #0000, 0 0 #0000, 0 10px 15px -3px rgb(0 0 0 / .1), 0 4px 6px -4px rgb(0 0 0 / .1);

                iframe{
                    height: 100%;
                    width: 100%;
                    border: none;
                }
                .dsn-body{
                    height: calc(100% - 30px);
                }
            }
            
        }
    }
}

</style>
  