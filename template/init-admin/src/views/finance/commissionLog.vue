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
      <el-form-item label="奖励类型">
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
      <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
    </el-row>

    <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
      backgroundColor: '#ccddff',
      color: '#515a6e',   
    }">
      <el-table-column type="expand" >
        <template slot-scope="scope">
          <div class="p-20">
            <el-descriptions title="返现用户">
              <el-descriptions-item label="UID">{{ scope.row.id }}</el-descriptions-item>
              <el-descriptions-item label="用户名">{{ scope.row.realname || scope.row.nickname }}</el-descriptions-item>
              <el-descriptions-item label="手机号">{{ scope.row.mobile }}</el-descriptions-item>
            </el-descriptions>
            <el-descriptions title="来源用户" v-if="scope.row.source_id">
              <el-descriptions-item label="UID">{{ scope.row.source_id }}</el-descriptions-item>
              <el-descriptions-item label="用户名">{{ scope.row.source_realname || scope.row.source_nickname }}</el-descriptions-item>
              <el-descriptions-item label="手机号">{{ scope.row.source_mobile }}</el-descriptions-item>
            </el-descriptions>
          </div>
        </template>
      </el-table-column>
      <el-table-column label="返现用户" prop="nickname" align="center">
        <template slot-scope="scope">
          <el-image :preview-src-list="[scope.row.avatar]" style="width: 40px; height: 40px" :src="scope.row.avatar"
            fit="fill" />
          <div>{{ scope.row.realname || scope.row.nickname }}</div>
        </template>
      </el-table-column>
      <el-table-column label="来源用户" prop="source_id" align="center">
        <template slot-scope="scope" v-if="scope.row.source_id">
          <el-image :preview-src-list="[scope.row.source_avatar]" style="width: 40px; height: 40px" :src="scope.row.source_avatar"
            fit="fill" />
          <div>{{ scope.row.source_realname || scope.row.source_nickname }}</div>
        </template>
      </el-table-column>
      <el-table-column label="奖励类型" prop="action_text" />

      <el-table-column label="奖励金额" >
        <template slot-scope="scope">
          <span :style="'color:' + (scope.row.type == 1 ? 'red' : '')">
            {{ scope.row.type == 1 ? '+' : '-' }} {{ scope.row.money }}
          </span>
        </template>
      </el-table-column>
      <el-table-column prop="before" label="变更前佣金" />
      <el-table-column prop="after" label="变更后佣金" />
      <el-table-column prop="memo" label="备注" />
      <el-table-column prop="created_at" label="返佣时间" width="200" />
      
    </el-table>
    <Pagination :total="total" @pageChange="pageChange" />
  </div>
</template>
  
<script>
import { commissionLog } from "@/api/finance";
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
      actions: [],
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
      commissionLog(that.query).then(res => {
        if (res.code === 200) {
          const { list, actions, total } = res.data;
          that.list = list
          that.actions = actions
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
    detail: function (index, e) {
      this.title = "查看详情";
      findById(e.id).then(res => {
        this.form = res.data
        this.dialogVisible = true
      })
    },
  }
}
</script>
  
<style scoped></style>
  