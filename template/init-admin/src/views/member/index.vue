<template>
  <div class="app-container">
    <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
      <el-form-item label="用户搜索">
        <el-input v-model="query.keyword" placeholder="昵称/手机号/账号/真实姓名" />
      </el-form-item>
      <el-form-item label="关注">
        <el-select v-model="query.subscribe" clearable>
          <el-option value="1" label="已关注"></el-option>
          <el-option value="0" label="未关注"></el-option>
        </el-select>
      </el-form-item>
      <el-form-item label="实名认证">
        <el-select v-model="query.is_realname" clearable>
          <el-option value="1" label="已认证"></el-option>
          <el-option value="0" label="未认证"></el-option>
        </el-select>
      </el-form-item>
      <el-form-item label="用户等级">
        <el-select v-model="query.level_id" clearable>
          <el-option :value="item.id" :label="item.name" v-for="item in levels" :key="item.id" />
        </el-select>
      </el-form-item>

      <el-form-item label="注册时间">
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
          v-auth="['member:create']">新增</el-button>
        <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll"
          v-auth="['member:delete']">删除</el-button>
      </el-col>
      <el-col :span="1.5">
        <!-- <el-button
            type="warning"
            plain
            icon="el-icon-download"
            size="mini"
            @click="handleExport"
            v-auth="['member:export']"
          >导出</el-button> -->
      </el-col>
      <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
    </el-row>

    <div class="filter-tabs m-b-10">
      <div class="filter-tab-item"  :class="{ 'is-active': query.status === '' }" @click="handleStatusChange('')">
          全部
      </div>
      <div v-for="(item, index) in statusList" :key="index" class="filter-tab-item" :class="{ 'is-active': query.status === index }" @click="handleStatusChange(index)">
          {{ item }}
      </div>
    </div>
    <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
      backgroundColor: '#ccddff',
      color: '#515a6e',
    }">
      <!-- 多选 -->
      <el-table-column type="selection" />
      <el-table-column label="ID" width="50" prop="id" />
      <el-table-column label="会员" align="center" prop="avatar">
        <template slot-scope="scope">
          <div style="text-align: center;">
            <el-image :preview-src-list="[scope.row.avatar]" style="width: 40px; height: 40px" :src="scope.row.avatar"
              fit="fill" />
            <div>{{ scope.row.nickname }}</div>
            <div>{{ scope.row.mobile }}</div>
            <div>{{ scope.row.email }}</div>
          </div>
        </template>
      </el-table-column>
      <el-table-column label="是否关注" prop="subscribe_text" />
      <el-table-column label="实名认证" prop="is_realname_text" />
      <el-table-column label="注册方式" prop="platform_text" />
      <el-table-column prop="status" label="状态" width="100">
        <template slot-scope="scope">
          <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status_text }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column prop="created_at" label="注册时间">
      </el-table-column>
      <el-table-column label="操作" fixed="right">
        <template slot-scope="scope">
          <el-link type="primary" :underline="false" v-auth="'member:edit'"
            @click="moreCommand('detail', scope.row, scope.$index)">详情</el-link>
          <router-link :to="`/member/relationGraph?id=${scope.row.id}`" target="_blank" custom >
            <el-link type="primary" :underline="false" v-auth="'member:edit'">
              关系图
            </el-link>
          </router-link>
          <el-dropdown @command="(command) => {
            moreCommand(command, scope.row, scope.$index)
          }">
            <span class="el-dropdown-link">
              <el-link type="primary" :underline="false">更多<i class="el-icon-arrow-down el-icon--right" /></el-link>
            </span>
            <el-dropdown-menu slot="dropdown">
              <el-dropdown-item command="money">设置余额</el-dropdown-item>
              <el-dropdown-item command="score">设置积分</el-dropdown-item>
              <el-dropdown-item command="commission">设置佣金</el-dropdown-item>
              <el-dropdown-item command="password">修改密码</el-dropdown-item>
              <el-dropdown-item command="level">设置等级</el-dropdown-item>
              <el-dropdown-item command="setAgent">上级推广人</el-dropdown-item>
            </el-dropdown-menu>
          </el-dropdown>

        </template>
      </el-table-column>
    </el-table>
    <Pagination :total="total" @pageChange="pageChange" />

    <component :is="currentComponent" :memberId="memberId" :levels="levels" @getList="getList" ref="componentRef" />
  </div>
</template>

<script>
import { lists, buildForm, del, setPassword, setLevel, setAgent, setMoney, setScore, setCommission } from "@/api/member";
import * as levelApi from "@/api/member/level";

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
      statusList: {
        1: "启用",
        2: "禁用",
      },
      total: 0,
      showSearch: true,
      memberId: "",
      rules: {
        status: [
          { required: true, message: '请选择状态', trigger: 'change' }
        ],
      },
      currentComponent: null,
      levels: [],
    }
  },
  created() {
    this.rest()
    levelApi.selectList().then(res => {
      this.levels = res.data
    })
  },
  methods: {
    handleStatusChange(status) {
      if (this.query.status === status) return;
      this.query = {
          ...this.query,
          status,
          page: 1,      
      };
      this.getList();
    },
    queryData() {
      this.query = {
        keyword: "",
        status: "",
        agent: "",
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
      this.query.page = 1
      this.getList();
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
    add: function () {
      this.$dialogForm(buildForm()).then(() => this.getList(""));
    },
    pageChange(page) {
      this.query.page = page
      this.getList();
    },
    rest: function () {
      this.queryData()
      this.getList();
    },
    moreCommand(command, e) {
      this.memberId = e.id

      if(command === "password"){
        this.$dialogForm(setPassword({id: e.id})).then(() => this.getList(""));
        return
      }else if(command === "level"){
        this.$dialogForm(setLevel({id: e.id})).then(() => this.getList(""));
        return
      }else if(command === "setAgent"){
        this.$dialogForm(setAgent({id: e.id})).then(() => this.getList(""));
        return
      }else if(command === "money"){
        this.$dialogForm(setMoney({id: e.id})).then(() => this.getList(""));
        return
      }else if(command === "score"){
        this.$dialogForm(setScore({id: e.id})).then(() => this.getList(""));
        return
      }else if(command === "commission"){
        this.$dialogForm(setCommission({id: e.id})).then(() => this.getList(""));
        return
      }else if(command === "detail"){
        let com = (resolve) => require([`./${command}.vue`], resolve)
        this.currentComponent = com
        setTimeout(() => {
          this.$nextTick(function () {
            this.$refs.componentRef.dialogVisible = true
          })
        }, 100);
        return

      }
    }
  }
}
</script>

<style scoped>
.el-select {
  width: 100%;
}

.el-link {
  margin-right: 10px;
}
</style>
