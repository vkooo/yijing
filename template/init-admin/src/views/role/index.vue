<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="vk-form-inline" v-if="showSearch">
            <el-form-item label="角色">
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
                <el-button type="primary" icon="el-icon-search" @click='search()'>搜索</el-button>
                <el-button @click='rest()'>重置</el-button>
            </el-form-item>
        </el-form>
        <el-row :gutter="10" class="m-b-8">
            <el-col :span="1.5">
                <el-button type="primary" plain icon="el-icon-plus" size="mini" @click="perms(0, 0, 'perms')"
                    v-auth="['role:create']">新增</el-button>
            </el-col>
            <el-col :span="1.5">
                <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll"
                    v-auth="['role:delete']">删除</el-button>
            </el-col>
            <el-col :span="1.5">
                <el-button type="warning" plain icon="el-icon-download" size="mini" @click="handleExport"
                    v-auth="['role:export']">导出</el-button>
            </el-col>
            <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>

        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
              backgroundColor: '#ccddff',
              color: '#515a6e',   
            }">
            <!-- 多选 -->
            <el-table-column type="selection"></el-table-column>
            <el-table-column label="角色" prop="name">
            </el-table-column>
            <el-table-column prop="status" label="状态"  v-auth="'role:edit'">
                <template slot-scope="scope">
                    <el-switch :active-value="1" :inactive-value="2" v-model="scope.row.status"
                        v-if="scope.row.id !== 1" @change="(e) => status(e, scope.row.id, scope.$index)">
                    </el-switch>
                </template>
            </el-table-column>
            <el-table-column prop="created_at" label="创建时间">
            </el-table-column>
            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope" v-if="(scope.row.create_id == userInfo.id || userInfo.id == 1) && scope.row.id !== 1">
                    <el-link type="primary" icon="el-icon-edit" :underline="false" v-auth="'role:edit'"
                        @click="perms(scope.$index, scope.row.id, 'perms')">编辑</el-link>
                    <el-link type="primary" :underline="false" v-auth="'role:addons'"
                        @click="perms(scope.$index, scope.row.id, 'addonsPerms')">应用权限</el-link>
                    <el-link type="primary" icon="el-icon-delete" :underline="false" v-auth="'role:delete'"
                        @click="del(scope.$index, scope.row)">删除</el-link>
                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />

        <component :is="currentComponent" :roleId="roleId" @getList="getList" ref="componentRef" />
    </div>
</template>
  
<script>
import { lists, changeStatus, del } from "@/api/auth/role";
import { confirm } from "@/utils/message-box.js";
import { getTableIds } from "@/utils/index.js";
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
            form: {},
            menus: [],
            showSearch: true,
            roleId: null,
            currentComponent: null
        }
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
                page: 1,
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
        status(e, id, index) {
            changeStatus(id, e).then(res => {
                console.log(res)
            }).catch(error => {
                console.log(error)
            })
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
        handleExport: function () {

        },
        perms: function (index, id, field) {
            this.roleId = id

            let com = (resolve) => require([`./components/${field}.vue`], resolve)
            this.currentComponent = com
            setTimeout(() => {
                this.$nextTick(function () {
                    this.$refs.componentRef.drawerVisible = true
                })
            }, 100);
        },
        rest: function () {
            this.queryData()
            this.getList();
        },
        
        
        pageChange(page) {
            this.queryData()
            this.page = page
            this.getList();
        },
        
    }
}
</script>
  
<style scoped></style>
  