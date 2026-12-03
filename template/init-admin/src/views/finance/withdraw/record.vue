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
      <el-table-column type="selection"></el-table-column>
      <el-table-column label="用户(ID)" prop="nickname">
        <template slot-scope="scope">
            {{ scope.row.nickname }} （{{ scope.row.member_id }}）
        </template>
      </el-table-column>
      <el-table-column label="提现人" prop="username" />
      <el-table-column label="提现类型" prop="method_text" />
      <el-table-column prop="real_amount" label="提现金额" />
      <el-table-column prop="amount" label="实际到账" />
      <el-table-column prop="withdraw_fee" label="费率(%)" />
      <el-table-column prop="status" label="状态" width="100">
          <template slot-scope="scope">
              <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status_text }}</el-tag>
          </template>
      </el-table-column>
      <el-table-column prop="created_at" label="交易时间" width="200" />
      <el-table-column label="操作" fixed="right">
        <template slot-scope="scope">
            <el-link type="primary" :underline="false" v-auth="'finance:withdraw:rule:update'"
                @click="detail(scope.$index, scope.row)">详情</el-link>
        </template>
      </el-table-column>
    </el-table>
    <Pagination :total="total" @pageChange="pageChange" />
    <el-dialog :title="title" :visible.sync="dialogVisible" :append-to-body="true" >
        <div class="dialog-content">
          <el-descriptions title="用户信息" border>
              <el-descriptions-item label="用户ID">{{form.member_id}}</el-descriptions-item>
              <el-descriptions-item label="用户" v-if="form.member">
                <div class="pic">
                  <el-image style="width: 30px; height: 30px"
                    :src="form.member.avatar">
                  </el-image>
                </div>
                {{form.member.nickname}}
              </el-descriptions-item>
          </el-descriptions>
          <el-descriptions title="提现信息" border class="m-t-20">
            <el-descriptions-item label="提现类型">{{form.method_text}}</el-descriptions-item>
            <el-descriptions-item label="到账金额">{{form.amount}}</el-descriptions-item>
            <el-descriptions-item label="费率">{{form.withdraw_fee}}</el-descriptions-item>
            <el-descriptions-item v-if="form.method == 1" label="支付宝用户">{{form.username}}</el-descriptions-item>
            <el-descriptions-item v-if="form.method == 1" label="支付宝号">{{form.ali_account}}</el-descriptions-item>
            <el-descriptions-item v-if="form.method == 2" label="卡用户">{{form.username}}</el-descriptions-item>
            <el-descriptions-item v-if="form.method == 2" label="银行卡号">{{form.bank_name}}</el-descriptions-item>
            <el-descriptions-item v-if="form.method == 2" label="支行">{{form.bank_branch}}</el-descriptions-item>
            <el-descriptions-item v-if="form.method == 2" label="卡号">{{form.bank_card}}</el-descriptions-item>
          </el-descriptions>
          <el-descriptions title="提现信息" border direction="vertical" :column="2"  class="m-t-20">
            <el-descriptions-item label="状态">
              <el-radio-group v-model="form.status">
                <el-radio :label="2">通过</el-radio>
                <el-radio :label="3">驳回</el-radio>
              </el-radio-group>
            </el-descriptions-item>
            <el-descriptions-item label="处理时间">{{form.handle_at}}</el-descriptions-item>
            <el-descriptions-item label="备注">
              <el-input v-model="form.remark" type="textarea" placeholder="" />
            </el-descriptions-item>
          </el-descriptions>
        </div>
        <div slot="footer" class="dialog-footer">
            <el-button @click="dialogVisible = false">取 消</el-button>
            <el-button type="primary" v-throttle="2000" @click="submit">确 定</el-button>
        </div>
    </el-dialog>
  </div>
</template>
  
<script>
import { lists, findById, update } from "@/api/finance/withdraw/record";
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
      dialogVisible: false,
      title: "",
      form: {},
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
    detail: function (index, e) {
      this.title = "查看详情";
      findById(e.id).then(res => {
        this.form = res.data
        this.dialogVisible = true
      })
    },
    submit(){
      if(this.form.status == 1){
        this.$message({
          message: "请选择状态",
          type: "error"
        })
        return
      }
      update(this.form).then(res => {
        this.$message({
          message: "操作成功",
          type: "success"
        })
        this.dialogVisible = false
        this.getList();
      })
    },
  }
}
</script>
  
<style scoped></style>
  