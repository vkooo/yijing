<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
            <el-form-item label="标题">
                <el-input v-model="query.keyword"></el-input>
            </el-form-item>
            <el-form-item label="状态">
                <el-select v-model="query.status" clearable>
                    <el-option value="1" label="启用"></el-option>
                    <el-option value="2" label="禁用"></el-option>
                </el-select>
            </el-form-item>
            <el-form-item label="所属分类" prop="category_id">
                <el-select v-model="query.category_id" placeholder="请选择">
                    <el-option
                        v-for="item in categorys"
                        :key="item.id"
                        :label="item.name"
                        :value="item.id" />
                </el-select>
            </el-form-item>
            <el-form-item label="时间">
                <el-date-picker v-model="query.date" type="daterange" range-separator="至" start-placeholder="开始日期"
                    end-placeholder="结束日期" value-format="yyyy-MM-dd" />
            </el-form-item>
            <el-form-item>
                <el-button icon="el-icon-search" type="primary" @click='search()'>搜索</el-button>
                <el-button @click='rest()'>重置</el-button>
            </el-form-item>
        </el-form>

        <el-row :gutter="10" class="m-b-8">
            <el-col :span="1.5">
                <el-button type="primary" plain icon="el-icon-plus" size="mini" @click="add"
                v-auth="['addons:article:create']"
                    >新增</el-button>
                <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll"
                v-auth="['addons:article:delete']"
                    >删除</el-button>
            </el-col>
            <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>


        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
              backgroundColor: '#ccddff',
              color: '#515a6e',   
            }">
            <!-- 多选 -->
            <el-table-column type="selection"></el-table-column>
            <el-table-column label="文章标题" prop="title" />
            <el-table-column label="分类" prop="article_category_name" />
            <el-table-column label="排序" prop="sort" />
            <el-table-column prop="status" label="状态" width="100">
                <template slot-scope="scope">
                    <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status == 1 ? '正常' : "禁用" }}</el-tag>
                </template>
            </el-table-column>
            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope">
                    <el-link type="primary" icon="el-icon-edit" :underline="false"
                    v-auth="['addons:article:edit']"
                        @click="edit(scope.$index, scope.row)">编辑</el-link>
                    <el-link type="primary" icon="el-icon-delete" :underline="false"
                    v-auth="['addons:article:delete']"
                        @click="del(scope.$index, scope.row)">删除</el-link>
                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />

        <el-drawer :title="title" :visible.sync="drawerFormVisible" :direction="'rtl'" 
            :append-to-body="true" :modal-append-to-body="false" size="90%"
            custom-class="drawer" ref="drawer">
            <div class="vk-drawer__content p-r-10 p-l-10">
                <el-row :gutter="24">
                    <el-col :span="8">
                        <div class="fart-preview">
                            <div class="top"><p bind-to="art_title">{{ form.name }}</p></div>
                            <div class="main">
                                <div class="fart-rich-primary">
                                    <div class="fart-rich-title" bind-to="art_title">{{ form.title }}</div>
                                    <div class="fart-rich-mate">
                                        <div class="fart-rich-mate-text" bind-to="art_date_v">{{ form.created_at }}</div>
                                        <div class="fart-rich-mate-text" bind-to="art_author"></div>
                                        <div class="fart-rich-mate-text href" bind-to="art_mp">{{ data.name }}</div>
                                    </div>
                                    <div class="fart-rich-content" id="preview-content" v-html="form.content">
                                    </div>
                                    <div class="fart-rich-tool">
                                        <div class="fart-rich-tool-text link">查看原文</div>
                                        <div class="fart-rich-tool-text"><i class="icon icon-person2"></i></div>
                                        <div class="fart-rich-tool-text" bind-to="art_read"> 0</div>
                                        <div class="fart-rich-tool-text"><i class="icon icon-likefill text-danger"></i></div>
                                        <div class="fart-rich-tool-text">
                                            <span bind-to="art_like"> 0</span>
                                        </div>
                                        <div class="fart-rich-tool-text right">反馈</div>
                                    </div>
                                </div>
                                <div class="fart-rich-sift product">
                                    <div class="fart-rich-sift-line">
                                        <div class="fart-rich-sift-border"></div>
                                        <div class="fart-rich-sift-text"><a bind-to="product_adv_title"></a></div>
                                    </div>
                                    <div class="fart-rich-sift-more" bind-to="product_adv_more"></div>
                                </div>
                            </div>
                        </div>
                    </el-col>
                    <el-col  :span="16">
                        <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px" >
                            <el-form-item label="文章标题" prop="title">
                                <el-input v-model="form.title" autocomplete="off" />
                            </el-form-item>
                            <el-form-item label="副标题" prop="title">
                                <el-input v-model="form.subtitle" autocomplete="off" />
                            </el-form-item>
                            <el-form-item label="所属分类" prop="category_id">
                                <el-select v-model="form.category_id" placeholder="请选择">
                                    <el-option
                                        v-for="item in categorys"
                                        :key="item.id"
                                        :label="item.name"
                                        :value="item.id" />
                                </el-select>
                            </el-form-item>
                            
                            
                            <el-form-item label="封面图" prop="image">
                                <VkPicturePreview :maxCount="1" :value="form.image" @change="handleImgChange" />
                            </el-form-item>   
                            <el-form-item label="状态" prop="status">
                                <el-radio-group v-model="form.status" @change="$forceUpdate()">
                                    <el-radio :label="1">正常</el-radio>
                                    <el-radio :label="2">禁用</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <el-form-item label="排序" prop="sort">
                                <el-input-number v-model="form.sort" placeholder="请输入排序" />
                            </el-form-item>
                            <el-form-item label="阅读量" prop="read_num">
                                <el-input-number v-model="form.read_num" placeholder="请输入阅读量" />
                            </el-form-item>
                            <el-form-item label="标签" prop="tags_ids">
                                <el-checkbox-group v-model="form.tags_ids" @change="$forceUpdate()">
                                    <el-checkbox :label="item.id" v-for="item in tags">{{ item.name }}</el-checkbox>
                                </el-checkbox-group>
                            </el-form-item> 
                            <el-form-item label="内容" prop="content">
                                <vk-quill-editor v-model="form.content" @updateValue="(content)=>{
                                    form.content = content
                                    $forceUpdate()
                                }"/>
                            </el-form-item>

                        </el-form>
                    </el-col>
                </el-row>
                <div slot="footer" class="vk-drawer__footer">
                    <el-button @click="drawerFormVisible = false">取 消</el-button>
                    <el-button type="primary" v-throttle="2000" @click="submit">确 定</el-button>
                </div>
            </div>
        </el-drawer>
    </div>
</template>

<script>

import { lists, findById, update, create, del } from "@/api/addons/article/index";
import { selectList as tagsSelectList } from "@/api/addons/article/tags";
import { selectList as categorySelectList } from "@/api/addons/article/category";
import { confirm } from "@/utils/message-box.js";
import { getTableIds } from "@/utils/index.js";
import {
  mapState
} from 'vuex'

export default {
    computed: {
        ...mapState('website', ['data']),
    },
    data() {
        return {
            query: {},
            list: [],
            total: 0,
            title: "",
            form: {},
            drawerFormVisible: false,
            showSearch: true,
            rules: {
                title:[
                    { required: true, message: '请填写标题', trigger: 'change' }
                ],
                category_id: [
                    { required: true, message: '请选择分类', trigger: 'change' }
                ],
                status: [
                    { required: true, message: '请选择状态', trigger: 'change' }
                ],
            },
            tags: [],
            categorys: [],
        };
    },
    created() {
        this.rest()

        tagsSelectList().then(res=>{
            this.tags = res.data
        })
        categorySelectList().then(res=>{
            this.categorys = res.data
        })
    },
    methods: {
        queryData() {
            this.query = {
                keyword: "",
                status: "",
                date: "",
                page: 1
            }
        },
        getList() {
            let that = this
            lists(that.query).then(res => {
                if (res.code === 200) {
                    const { list, total } = res.data;
                    that.list = list
                    that.total = total
                }
            }).catch(error => {
                console.log(error)
            })
        },
        search() {
            this.getList();
        },
        pageChange(page){
            this.query.page = page
            this.getList();
        },
        add: function () {
            this.form = {
                status: 1,
                tags_ids: []
            }
            const myDate = new Date();
            const year = myDate.getFullYear();
            const month = myDate.getMonth() + 1;
            const day = myDate.getDate();
            const formattedDate = `${year}-${month < 10 ? "0" + month : month}-${day < 10 ? "0" + day : day}`;
            this.form.created_at = formattedDate
            this.drawerFormVisible = true
            this.title = "新增文章";
        },
        delAll: function () {
            let ids = getTableIds(this.$refs.dragTable)
            let fn = () => {
                del(ids).then((response) => {
                    this.$message({
                        type: 'success',
                        message: response.msg,
                    });
                    this.getList();
                }).catch((error) => {
                    console.log(error);
                })
            }
            confirm("是否永久删除该数据？", fn);
        },
        del: function (index, e) {
            let fn = () => {
                del(e.id).then((response) => {
                    this.$message({
                        type: 'success',
                        message: response.msg,
                    });
                    this.list.splice(index, 1)
                    this.total = that.total - 1
                }).catch((error) => {
                    console.log(error);
                })
            }
            confirm("是否永久删除该数据？", fn);
        },
        edit: function (index, e) {
            this.title = "编辑文章";
            findById(e.id).then(res => {
                this.form = res.data
                this.drawerFormVisible = true
            })
        },
        rest: function () {
            this.queryData()
            this.getList();
        },
        submit() {
            this.$refs.ruleForm.validate((valid) => {
                if (valid) {
                    let api = this.form.id? update(this.form): create(this.form)
                    api.then(res => {
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                        this.getList();
                        this.drawerFormVisible = false
                    })
                } else {
                    return false;
                }
            });
        },
        handleImgChange: function (e) {
            this.form.image =  e
        }
    }
};
</script>
<style scoped lang="scss">
@import "@/styles/addons/article.scss";
.vk-drawer__content form{
    max-height: none;
    // min-height: max-content;
    overflow: scroll;
}
.el-select{
      width: 100%;
  }
</style>