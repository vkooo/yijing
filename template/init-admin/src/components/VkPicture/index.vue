<template>
    <div>
        <el-dialog title="请选择图片" 
            width="70%"
            :visible.sync="dialogVisible" @close="dialogClose">
            <el-row :gutter="20">
                <el-col :span="6">
                    <el-input placeholder="选择分类" type="text" clearable v-model="cateSeach.keyword">
                        <el-button type="primary" slot="append" @click="getCategoryList" icon="el-icon-search"></el-button>
                    </el-input>
                    <div class="p-t-10 p-b-10">
                        <el-tree :data="categoryList" 
                            :props="defaultProps" 
                            @node-click="cateTreeClick"
                            :render-content="renderTreeContent"
                        />
                    </div>
                </el-col>
                <el-col :span="18">
                    <div>
                        <el-button class="m-b-10 m-r-10" size="mini" type="primary" @click.native="selectImage">使用选中图片</el-button>
                        <el-upload
                            ref="upload"
                            multiple
                            action
                            :http-request="uploadRequest"
                            :show-file-list="false"
                            :headers="headers"
                            :auto-upload="false"
                            :on-change="fileChange"
                            v-auth="['attachment:upload']"
                            style="display: inline-block;"
                            class="m-b-10 m-r-10"
                        >
                            <el-button size="mini" type="primary">点击上传<i class="el-icon-upload el-icon--right"></i></el-button>
                        </el-upload> 
                        <el-button class="m-b-10 m-r-10" size="mini" type="success" @click="categoryEdit(0)">添加分类</el-button>
                        <el-button class="m-b-10 m-r-10" size="mini" type="danger" :disabled="disabled" @click="del">删除图片</el-button>
                    </div>
                    <div class="vk-flex">
                        <div class="m-r-10">
                            <el-input style="width: 230px;" placeholder="请输入图片名称搜索" clearable v-model="attachment.keyword">
                                <el-button type="primary" slot="append" icon="el-icon-search" @click="getList"></el-button>
                            </el-input>
                        </div>
                        <treeselect
                            style="width: 204px;"
                            v-model="moveCategoryId"
                            :options="categoryAllList"
                            :normalizer="normalizer"
                            :show-count="true"
                            placeholder="图片移动至"
                            @select="moveCategorySelect"
                            :disabled="disabled"
                        />
                    </div>
                    <div class="conters m-t-10">
                        <div class="gridPic" v-for="(item, index) in list">
                            <div @click="imageClick(item)" :class="selectIds.indexOf(item.id) > -1?'active':''">
                                <el-image 
                                    class="square-image"
                                    :src="item.thumb" />
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <p v-if="!item.edit" class="name" style="width: 80%;">{{item.name}}</p>
                                <el-input v-else v-model="item.name"></el-input>
                                <i @click="editName(index)" :class="item.edit?'el-icon-check':'el-icon-edit'"></i>
                            </div>
                            <p class="number"
                                v-if="selectIds.indexOf(item.id) > -1"
                            >
                                <el-badge :value="selectIds.indexOf(item.id) + 1" class="item">
                                    <i class="demo-badge" />
                                </el-badge>
                            </p>
                        </div>
                    </div>
                    <Pagination :total="total" @pageChange="pageChange" />

                </el-col>
            </el-row>
        </el-dialog>
    </div>
</template>
<script>
import Treeselect from "@riophae/vue-treeselect";
import "@riophae/vue-treeselect/dist/vue-treeselect.css";
import * as attachmentApi from "@/api/attachment";
import * as categoryApi from "@/api/attachment/category";
import { confirm } from "@/utils/message-box.js";
import SparkMD5 from 'spark-md5'
import OSSUploader from "./oss";
import CryptUtil from "@/utils/crypto.js"
import { getToken } from '@/utils/auth'
import axios from "axios"
export default {
    components: { Treeselect },
    data() {
        return {
            maxCount: 1,
            fileSize: "",
            callback: function() {},
            dialogVisible: false,
            list: [],
            total: 0,
            defaultProps: {
                children: 'children',
                label: 'name'
            },
            selectIds:[],
            selectUrls:[],
            categoryList: [],
            categoryAllList: [],
            moveCategoryId: null,
            disabled: true,
            cateSeach: {},
            attachment: {},
            headers: {},
            ossUploader: null,
            method: 1,
            dir: null,
            ext: [],
            cosConfig: {},
            ossConfig: {},
            CryptUtil: new CryptUtil()
        };
    },
    watch:{
        selectIds:{
            handler(newVal, oldVal){
                this.disabled = !(newVal.length > 0)
            },
            immediate: true,
            deep: true
        },
        dialogVisible:{
            handler(newVal, oldVal){
                if(newVal){
                    this.init()
                    this.getCategoryList()
                    this.getCategoryAllList()
                    this.getList()
                }
            },
            immediate: true,
            deep: true,
        }
    },
    methods: {
        init(){
            attachmentApi.init().then(response=>{
                const { dir, method, config, ext } = JSON.parse(this.CryptUtil.decrypt(response.data));
                if(method == 1){

                }else if(method == 2){
                    this.ossConfig = config
                }
                this.method = method
                this.dir = dir
                this.ext = ext
            })
        },
        getList(){
            attachmentApi.lists(this.attachment).then(res=>{
                const { list, total } = res.data
                this.list = list
                this.total = total
            }) 
        },
        getCategoryList(){
            categoryApi.lists(this.cateSeach).then(res=>{
                this.categoryList = res.data
            })
        },
        getCategoryAllList(){
            categoryApi.selectList().then(res=>{
                this.categoryAllList = res.data
            })
        },
        editName(index){
            let e = !this.list[index].edit;
            this.list[index].edit = e

            if(!e){
                attachmentApi.editName(this.list[index]).then(res=>{
                    if(res.code == 200){
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                    }
                })
            }
        },
        imageClick(item){
            
            let ids = new Set(this.selectIds)
                , urls = new Set(this.selectUrls);
            
            if(!ids.has(item.id)){
                this.maxChek()
            }
            let fun = function (params, p) {
                params.has(p)? params.delete(p): params.add(p)
                return [...params];
            }
            this.selectIds = fun(ids, item.id)
			this.selectUrls = fun(urls, item.full_url)
        },
        normalizer(node) {
            if (node.children && !node.children.length) {
                delete node.children;
            }
            return {
                id: node.id,
                label: node.name,
                children: node.children
            };
        },
        renderTreeContent(h, { node, data, store }) {
            let html = ""
            if(data.id > 0){
                html = <span>
                    <el-button size="mini" type="text" on-click={ (event) => {event.stopPropagation();this.categoryEdit(data.id)} }>编辑</el-button>
                    <el-button size="mini" type="text" on-click={ (event) => {event.stopPropagation();this.categoryDel(data.id)} }>删除</el-button>
                </span>
            }
            return (
            <span class="custom-tree-node">
                <span>{data.name}（{data.id}）</span>
                {html}
            </span>);
        },
        cateTreeClick(data){
            this.attachment.category_id = data.id
            this.attachment.page = 1
            this.list = []
            this.total = 0
            this.getList()    
        },
        categoryEdit(id){
            this.$dialogForm(categoryApi.buildForm(id)).then(() => this.getCategoryList(""));
        },
        categoryDel(id){
            confirm("是否永久删除该数据？", ()=>{
                categoryApi.del(id).then(res=>{
                    this.$message({
                        type: 'success',
                        message: res.msg,
                    });
                    this.getCategoryList()
                })
            });
        },
        fileChange(file){
            if(this.fileSize){
                const isLtKB = file.size / 1024 < this.fileSize;
                if(!isLtKB){
                    this.$message.error(`文件大小不能超过 ${this.fileSize}KB！`);
                    return false;
                }
            }

            const _this = this  
            let fileReader = new FileReader()
            let Spark = new SparkMD5.ArrayBuffer()
            fileReader.readAsArrayBuffer(file.raw)
            fileReader.onload = function(e){
                Spark.append(e.target.result)
                let md5 = Spark.end()
                file.raw.md5 = md5;
                _this.$nextTick(_this.fileMd5(file, md5))
            }
            return false
        },
        fileMd5(file, md5){
            if(file.status != 'ready') {
                return false
            }
            attachmentApi.fileMd5({
                md5: md5
            }).then(res=>{
                if(res.code === 200){
                    if(res.data != null){
                        const data = res.data
                        this.list.push(data)
                        this.$refs.upload.handleRemove(file);
                        return
                    }else{
                        this.$refs.upload.submit();
                    }
                }
            })
        },
        async uploadRequest(options){
            const { file, onSuccess, onError, onProgress } = options;
            let data;

            if(this.ext){
                const fileName = file.name;
                const fileExtension = fileName.substring(fileName.lastIndexOf('.') + 1).toLowerCase();
                const allowedExtensions = this.ext.split('|');
                if (!allowedExtensions.includes(fileExtension)) {
                    this.$message.error("不允许上传此类型文件");
                    return;
                }
            }

            try {
                if (this.method === 1) {
                    data = await this.uploadViaAxios(file);
                } else if (this.method === 2) {
                    data = await this.uploadViaOSS(file, onProgress);
                }

                if (data?.code === 200) {
                    this.list.push(data.data);
                    onSuccess?.(data.data); // Notify success callback if provided
                } else {
                    const errorMsg = data?.msg || "Unknown error occurred.";
                    this.$message.error(errorMsg);
                    onError?.(new Error(errorMsg));
                }
            } catch (error) {
                console.error("Upload failed:", error);
                this.$message.error(error.message || "Upload failed.");
                onError?.(error); // Notify error callback
            }
        },
        
        async uploadViaAxios(file) {
            const fd = new FormData();
            fd.append("file", file);

            const response = await axios({
                url: this.$utils.uploadUrl(),
                method: "post",
                data: fd,
                headers: {
                    authorization: `Bearer ${getToken()}`,
                },
                responseType: "json",
            });

            return response.data;
        },

        async uploadViaOSS(file, onProgress) {
            if (!this.ossUploader) {
                this.ossUploader = new OSSUploader({
                    config: this.ossConfig,
                    dir: this.dir,
                });
            }

            const responseUrl = await this.ossUploader.upload(file, (progress) => {
                onProgress?.({ percent: progress }); // Handle progress callback if provided
            });

            const encryptedData = this.CryptUtil.encrypt({
                md5: file.md5,
                name: file.name,
                type: file.type,
                size: file.size,
                url: responseUrl,
            });

            const callbackResponse = await attachmentApi.callback({ data: encryptedData });

            return callbackResponse;
        },

        pageChange(page){
            this.attachment.page = page
            this.getList();
        },
        moveCategorySelect(node){
            if(this.selectIds.length <= 0){
                this.$throw("请选择移动图片")
            }
            attachmentApi.move({
                categoryId: node.id,
                ids: this.selectIds
            }).then(res=>{
                this.$message({
                    message: "操作成功",
                    type: "success"
                })
            })
        },
        selectImage(){
            let ids = this.selectIds;
            let urls = this.selectUrls;
            if(urls.length <= 0)
                this.$throw("请选择图片")
            this.callback({
                ids: ids,
                urls: urls,
                urls: urls,
            })

            this.dialogClose()
        },

        maxChek(){
            let maxCount = Number(this.maxCount)
            if(maxCount > 0 && this.selectUrls.length >= maxCount){
                this.$throw("最多可选择" + maxCount + "张图片")
            }
        },
        del(){
            confirm("是否永久删除该数据？", ()=>{
                attachmentApi.del({
                    ids: this.selectIds
                }).then(res=>{
                    this.$message({
                        type: 'success',
                        message: res.msg,
                    });
                    this.getList()

                    this.selectIds = []
                    this.selectUrls = []
                })
            });
            
        },
        dialogClose(){
            this.cateSeach = {}
            this.attachment = {}
            this.selectIds = []
            this.selectUrls = []
            this.list = []
            this.total = 0
            this.dialogVisible = false
            // this.getList()
        }
    }
};
</script>
<style scoped lang="scss">
.conters{
    display: flex;
    flex-wrap: wrap;
    .gridPic{
        margin-right: 20px;
        margin-bottom: 10px;
        width: 110px;
        height: 150px;
        cursor: pointer;
        position: relative;
        .active{
            border: 2px solid #5fb878;
        }

        .name{
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: #515a6e;
            font-size: 12px;
        }
        .number{
            position: absolute;
            top: 0;
            right: 0;
            margin: 0;
        }
        .demo-badge{
            width: 42px;
            height: 42px;
            background: transparent;
            border-radius: 6px;
            display: inline-block;
        }
        ::v-deep .el-badge__content{
            position: absolute;
            transform: translateX(50%);
            top: -10px;
            right: 0;
            height: 20px;
            border-radius: 10px;
            min-width: 20px;
        }
    }
}
::v-deep .custom-tree-node {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 14px;
    padding-right: 8px;
}
</style>
