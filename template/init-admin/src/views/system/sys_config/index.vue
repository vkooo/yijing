<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
            <el-form-item label="配置名称">
                <el-input v-model="query.name" clearable></el-input>
            </el-form-item>
            <el-form-item label="配置标识">
                <el-input v-model="query.key" clearable></el-input>
            </el-form-item>
            <el-form-item label="所属分类">
                <el-cascader
                    v-model="query.category_id"
                    :options="categorys"
                    :props="categoryProps"
                    clearable
                    filterable
                    placeholder="请选择或搜索分类"
                />
            </el-form-item>
            <el-form-item>
                <el-button icon="el-icon-search" type="primary" @click='search()'>搜索</el-button>
                <el-button @click='rest()'>重置</el-button>
            </el-form-item>
        </el-form>
        <el-row :gutter="10" class="m-b-8">
            <el-col :span="1.5">
                <el-button type="primary" plain icon="el-icon-plus" size="mini" @click="add"
                    v-auth="['safe:sys_config:create']">新增</el-button>
            </el-col>
            <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>

        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
              backgroundColor: '#ccddff',
              color: '#515a6e',   
            }">
            <!-- 多选 -->
            <el-table-column label="配置名称" prop="name" />
            <el-table-column label="所属分类" prop="category_name" />
            <el-table-column label="所属类型" prop="type_text" />
            <el-table-column label="配置标识" prop="key" />
            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope">
                    <el-link type="primary" icon="el-icon-edit" :underline="false" v-auth="'system:sys_config:edit'"
                        @click="edit(scope.$index, scope.row)">编辑</el-link>
                    <el-link v-if="Number(scope.row.is_system) !== 1" type="primary" icon="el-icon-delete" :underline="false" v-auth="'system:sys_config:delete'"
                        @click="del(scope.$index, scope.row)">删除</el-link>
                </template>
            </el-table-column>
        </el-table>

        <Pagination :total="total" @pageChange="pageChange" />
    </div>
</template>
  
<script>
import { lists, buildForm, del, categorySelectList } from "@/api/settings/sys_config";
import { confirm } from "@/utils/message-box.js";
import { mapState } from "vuex"
export default {
    name: "index",
    computed: {
        ...mapState('user', ["userInfo"]),
    },
    data() {
        return {
            query: {},
            list: [],
            total: 0,
            showSearch: true,
            categorys: [],
            categoryProps: {
                value: 'id',
                label: 'name',
                children: 'children',
                checkStrictly: true,
                emitPath: false,
            },
        }
    },
    created() {
        this.rest()
        categorySelectList().then(res=>{
            this.categorys = this.buildCategoryTree(res.data)
        })
    },
    methods: {
        buildCategoryTree(list, parentId = 0) {
            return list
                .filter(item => Number(item.parent_id || 0) === Number(parentId))
                .map(item => {
                    const children = this.buildCategoryTree(list, item.id)
                    return children.length ? { ...item, children } : { ...item }
                })
        },
        queryData() {
            this.query = {
                name: "",
                key: "",
                category_id: "",
            }
        },
        pageChange(page){
            this.query.page = page
            this.getList();
        },
        getList() {
            let that = this
            lists(that.query).then(res => {
                if (res.code === 200) {
                    const { total, list } = res.data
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
        add: function () {
            this.$dialogForm(buildForm()).then(() => this.getList(""));
        },
        del: function (index, e) {
            let fn = () => {
                del(e.id).then((response) => {
                    this.$message({
                        type: 'success',
                        message: response.msg,
                    });
                    this.list.splice(index, 1)
                }).catch((error) => {
                    console.log(error);
                })
            }
            confirm("是否永久删除该数据？", fn);
        },
        handleExport: function () {

        },
        edit: function (index, e) {
            this.$dialogForm(buildForm(e.id)).then(() => this.getList(""));
        },
        rest: function () {
            this.queryData()
            this.getList();
        },
    }
}
</script>
  
<style scoped>
.el-cascader {
    width: 100%;
}
</style>
  
