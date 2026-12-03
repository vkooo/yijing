<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
            <el-form-item label="搜索用户">
                <el-input v-model="query.keyword" placeholder="昵称/真实姓名/手机号/身份证" />
            </el-form-item>
            <el-form-item label="状态">
                <el-select v-model="query.status" clearable>
                    <el-option value="1" label="代审核"></el-option>
                    <el-option value="2" label="已审核"></el-option>
                    <el-option value="3" label="驳回"></el-option>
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
                <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll"
                    v-auth="['member:realname:delete']">删除</el-button>
            </el-col>
            <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>

        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
              backgroundColor: '#ccddff',
              color: '#515a6e',   
            }">
            <!-- 多选 -->
            <el-table-column type="selection"></el-table-column>
            <el-table-column label="会员" align="center" prop="avatar">
              <template slot-scope="scope">
                  <div style="text-align: center;">
                      <el-image
                          :preview-src-list="[scope.row.avatar]"
                          style="width: 40px; height: 40px" :src="scope.row.avatar" fit="fill" />
                      <div>{{ scope.row.nickname }}</div>
                  </div>
              </template>
          </el-table-column>
            <el-table-column label="真实姓名" prop="realname" />
            <el-table-column label="身份证号" prop="idcard" />
            <el-table-column prop="status" label="状态" width="100">
                <template slot-scope="scope">
                    <el-tag :type="scope.row.status == 2 ? 'success' : ''">{{ scope.row.status_text }}</el-tag>
                </template>
            </el-table-column>
            <el-table-column prop="created_at" label="创建时间">
            </el-table-column>
            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope">
                    <el-link type="primary" icon="el-icon-edit" :underline="false" v-auth="'member:realname:edit'"
                        @click="edit(scope.$index, scope.row)">编辑</el-link>
                    <el-link type="primary" icon="el-icon-delete" :underline="false" v-auth="'member:realname:delete'"
                        @click="del(scope.$index, scope.row)">删除</el-link>
                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />
    </div>
</template>
  
<script>
import { lists, buildForm, del } from "@/api/member/realname";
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
            showSearch: true,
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
.el-select {
    width: 100%;
}
</style>
  