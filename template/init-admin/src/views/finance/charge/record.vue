<template>
  <div class="app-container">
    <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
      <el-form-item label="时间">
        <el-date-picker v-model="query.date" type="daterange" range-separator="至" start-placeholder="开始日期"
          end-placeholder="结束日期" value-format="yyyy-MM-dd" />
      </el-form-item>
      <el-form-item label="行为">
        <el-select v-model="query.status" clearable>
          <el-option value="0" label="全部" />
          <el-option value="1" label="待付款" />
          <el-option value="2" label="已付款" />
          <el-option value="3" label="失败" />
        </el-select>
      </el-form-item>
      <el-form-item label="搜索">
        <el-input type="text" v-model="query.keyword" placeholder="请输入用户昵称、用户ID" autocomplete="off" />
      </el-form-item>
      <el-form-item>
        <el-button type="primary" icon="el-icon-search" @click='search()'>搜索</el-button>
        <el-button @click='rest()'>重置</el-button>
      </el-form-item>
    </el-form>
    <el-row :gutter="10" class="m-b-8">
      <el-col :span="1.5">
        <el-button type="warning" plain icon="el-icon-download" size="mini" @click="handleExport">导出</el-button>
      </el-col>
      <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
    </el-row>

    <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
      backgroundColor: '#ccddff',
      color: '#515a6e',   
    }">
      <!-- 多选 -->
      <el-table-column label="用户(ID)" prop="nickname">
        <template slot-scope="scope">
            {{ scope.row.nickname }} （{{ scope.row.member_id }}）
        </template>
      </el-table-column>
      <el-table-column prop="order_sn" label="订单号" />
      <el-table-column prop="status" label="充值金额">
        <template slot-scope="scope">
          <span>
           {{ scope.row.price }}
          </span>
        </template>
      </el-table-column>
      <el-table-column prop="give_price" label="赠送金额" />
      <el-table-column prop="give_score" label="赠送积分" />
      <el-table-column prop="agent_price" label="">
        <template slot="header" slot-scope="scope">
          上级返佣<br>上级返积分
        </template>
        <template slot-scope="scope">
           {{ scope.row.agent_price }}<br>  {{ scope.row.agent_score }}
        </template>
      </el-table-column>
      <el-table-column prop="status" label="状态" width="100">
        <template slot-scope="scope">
          <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status_text }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column prop="created_at" label="充值时间" />
    </el-table>
    <Pagination :total="total" @pageChange="pageChange" />
  </div>
</template>
  
<script>
import { lists } from "@/api/finance/charge/record";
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
      this.query.page = 1
      this.list = []
      this.getList();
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
  