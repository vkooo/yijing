<template>
  <div class="app-container">
    <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
      <el-form-item label="时间">
        <el-date-picker v-model="query.date" type="daterange" range-separator="至" start-placeholder="开始日期"
          end-placeholder="结束日期" value-format="yyyy-MM-dd" />
      </el-form-item>
      <el-form-item label="类型">
        <el-select v-model="query.bankcard_ids" multiple placeholder="请选择银行卡类型">
          <el-option v-for="itm in bankcardList" :key="itm.id" :value="itm.id" :label="itm.name" />
        </el-select>
      </el-form-item>
      <el-form-item label="搜索">
        <el-input type="text" v-model="query.keyword" placeholder="银行卡号/收款账户" autocomplete="off" />
      </el-form-item>
      <el-form-item>
        <el-button type="primary" icon="el-icon-search" @click='search()'>搜索</el-button>
        <el-button @click='rest()'>重置</el-button>
      </el-form-item>
    </el-form>
    <el-row :gutter="10" class="m-b-8">
      <el-col :span="1.5">
        <el-button type="primary" plain icon="el-icon-plus" size="mini" @click="add"
          v-auth="['finance:create']">新增</el-button>
      </el-col>
      <el-col :span="1.5">
        <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll"
          v-auth="['finance:delete']">删除</el-button>
      </el-col>
      <el-col :span="1.5">
        <el-button type="warning" plain icon="el-icon-download" size="mini" @click="handleExport"
          v-auth="['finance:export']">导出</el-button>
      </el-col>
      <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
    </el-row>

    <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
      backgroundColor: '#ccddff',
      color: '#515a6e',
    }">
      <!-- 多选 -->
      <el-table-column type="selection"></el-table-column>
      <el-table-column prop="code" label="银行卡号" />
      <el-table-column label="银行卡类型" prop="bankcard.name" />
      <el-table-column prop="status" label="状态">
        <template slot-scope="scope">
          <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status_text }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column prop="sort" label="排序" />
      <el-table-column prop="created_at" label="创建时间" />
      <el-table-column label="操作" fixed="right">
        <template slot-scope="scope">
          <el-link type="primary" :underline="false" v-auth="'finance:edit'"
            @click="edit(scope.$index, scope.row)">编辑</el-link>
          <el-link type="primary" icon="el-icon-delete" :underline="false" v-auth="'role:delete'"
            @click="del(scope.$index, scope.row)">删除</el-link>
        </template>
      </el-table-column>
    </el-table>
    <Pagination :total="total" @pageChange="pageChange" />
  </div>
</template>

<script>
import { lists,buildForm, del } from "@/api/member/bankcard";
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
      showSearch: false,
      bankcardList: [],
    }
  },
  created() {
    this.rest()
  },
  methods: {
    selected(row){
      this.$set(this.form, "member_id", row.id)
      this.form.member_id = row.id
      this.form.avatar = row.avatar
      this.form.nickname = row.nickname
      this.$forceUpdate()
    },
    queryData() {
      this.query = {
        bankcard_ids: [],
        member_ids: [],
        keyword: "",
        type: "",
        date: "",
        page: 1,
      }
    },
    getList() {
      let that = this
      lists(that.query).then(res => {
        if (res.code === 200) {
          const { list, total, bankcard } = res.data;
          that.list = list
          that.total = total
          that.bankcardList = bankcard
        }
      }).catch(error => {
        console.log(error)
      })
    },
    search() {
      this.query.page = 1
      this.list = []
      this.getList();
    },
    add: function () {
      this.$dialogForm(buildForm()).then(() => this.getList(""));
    },
    edit: function (index, e) {
      this.$dialogForm(buildForm(e.id)).then(() => this.getList(""));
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
    pageChange(page) {
      this.query.page = page
      this.getList();
    },
    rest: function () {
      this.queryData()
      this.getList();
    },
  }
}
</script>

<style scoped></style>