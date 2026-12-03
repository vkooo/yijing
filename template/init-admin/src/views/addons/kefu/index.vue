<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
            <el-form-item label="客服名称">
                <el-input v-model="query.keyword"></el-input>
            </el-form-item>
            <el-form-item label="状态">
                <el-select v-model="query.status" clearable>
                    <el-option value="1" label="启用"></el-option>
                    <el-option value="2" label="禁用"></el-option>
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
                    v-auth="['addons:kefu:create']"
                    >新增</el-button>
                <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll"
                    v-auth="['addons:kefu:delete']"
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
            <el-table-column label="ID" prop="id" />
            <el-table-column label="客服名称" prop="name" />
            <el-table-column label="客服账号" prop="account" />
            <el-table-column label="客服头像" prop="avatar">
                <template slot-scope="scope">
                    <el-image class="pictrue" :src="scope.row.avatar" fit="cover"
                        :preview-src-list="[scope.row.avatar]">
                    </el-image>
                </template>
            </el-table-column>
            <el-table-column prop="status" label="状态" width="100">
                <template slot-scope="scope">
                    <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status_text }}</el-tag>
                </template>
            </el-table-column>
            <el-table-column label="是否在线" prop="online_text" />
            <el-table-column label="操作" width="250" fixed="right">
                <template slot-scope="scope">
                    <el-link type="primary" :underline="false"
                        target="_blank"
                        href="/kefu">进入控制台</el-link>
                    <el-link type="primary":underline="false"
                        @click="$refs.relationsRef.init(scope.row.id)">聊天记录</el-link>
                    <el-link type="primary":underline="false"
                        v-auth="['addons:kefu:edit']"
                        @click="edit(scope.$index, scope.row)">编辑</el-link>
                    <el-link type="primary":underline="false"
                        v-auth="['addons:kefu:delete']"
                        @click="del(scope.$index, scope.row)">删除</el-link>
                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />
        <relations ref="relationsRef" />
    </div>
</template>

<script>
import { lists, buildForm, del } from "@/api/addons/kefu";
import { confirm } from "@/utils/message-box.js";
import { getTableIds } from "@/utils/index.js";

import relations from "./relations"

export default {
    components: {relations},
    data() {
        return {
            query: {},
            list: [],
            total: 0,
            showSearch: true,
        };
    },
    created() {
        this.rest()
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
            this.$dialogForm(buildForm()).then(() => this.getList(""));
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
            this.$dialogForm(buildForm(e.id)).then(() => this.getList(""));
        },
        rest: function () {
            this.queryData()
            this.getList();
        },
    }
};
</script>
<style scoped lang="scss"></style>
