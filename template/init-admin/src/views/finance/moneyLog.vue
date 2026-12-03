<template>
  <div class="app-container">
    <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
      <el-form-item label="时间">
        <el-date-picker v-model="query.date" type="daterange" range-separator="至" start-placeholder="开始日期"
          end-placeholder="结束日期" value-format="yyyy-MM-dd" />
      </el-form-item>
      <el-form-item label="行为">
        <el-select v-model="query.type" clearable>
          <el-option value="0" label="全部" />
          <el-option value="1" label="增加" />
          <el-option value="2" label="减少" />
        </el-select>
      </el-form-item>
      <el-form-item label="来源类型">
        <el-select v-model="query.action" clearable>
          <el-option :value="item.value" :label="item.label" v-for="item in actions" />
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
        <!-- <el-button type="warning" plain icon="el-icon-download" size="mini" @click="handleExport">导出</el-button> -->
      </el-col>
      <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
    </el-row>

    <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
      backgroundColor: '#ccddff',
      color: '#515a6e',   
    }">
      <!-- 多选 -->
      <el-table-column label="用户" prop="nickname" align="center">
        <template slot-scope="scope">
          <el-image :preview-src-list="[scope.row.avatar]" style="width: 40px; height: 40px" :src="scope.row.avatar"
              fit="fill" />
          <div>{{ scope.row.realname || scope.row.nickname }}（{{ scope.row.id }}）</div>
          <div>{{ scope.row.mobile }}</div>
        </template>
      </el-table-column>
      <el-table-column label="来源类型" prop="action_text" />
      <el-table-column prop="status" label="交易金额">
        <template slot-scope="scope">
          <span :style="'color:' + (scope.row.type == 1 ? 'red' : '')">
            {{ scope.row.type == 1 ? '+' : '-' }} {{ scope.row.money }}
          </span>
        </template>
      </el-table-column>
      <el-table-column prop="before" label="变更前金额" />
      <el-table-column prop="after" label="变更后金额" />
      <el-table-column prop="memo" label="交易备注" />
      <el-table-column prop="created_at" label="交易时间" />
    </el-table>
    <Pagination :total="total" @pageChange="pageChange" />
  </div>
</template>
  
<script>
import { moneyLog } from "@/api/finance";
import { mapState } from "vuex"
export default {
  name: "index",
  computed: {
    ...mapState('user', ["userInfo"]),
  },
  data() {
    return {
      query: {},
      actions: [],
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
        type: "",
        date: "",
        page: 1,
      }
    },
    getList() {
      let that = this
      moneyLog(that.query).then(res => {
        if (res.code === 200) {
          const { list, total, actions } = res.data;
          that.list = list
          that.total = total
          that.actions = actions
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
  