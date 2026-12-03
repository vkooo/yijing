<template>
  <div class="app-container">
    <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
      <el-form-item label="关键词">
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
          v-auth="['member:level:create']">新增</el-button>
        <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll"
          v-auth="['member:level:delete']">删除</el-button>
      </el-col>
      <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
    </el-row>

    <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll>
      <!-- 多选 -->
      <el-table-column type="selection"></el-table-column>
      <el-table-column label="关键词" prop="keyword" />
      <el-table-column label="类型" prop="type_text" />
      <el-table-column prop="status" label="状态" width="100">
        <template slot-scope="scope">
          <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status_text }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column prop="created_at" label="创建时间">
      </el-table-column>
      <el-table-column label="操作" fixed="right">
        <template slot-scope="scope">
          <el-link type="primary" icon="el-icon-edit" :underline="false" v-auth="'member:level:edit'"
            @click="edit(scope.$index, scope.row)">编辑</el-link>
          <el-link type="primary" icon="el-icon-delete" :underline="false" v-auth="'member:level:delete'"
            @click="del(scope.$index, scope.row)">删除</el-link>
        </template>
      </el-table-column>
    </el-table>
    <wechat-reply-drawer :title="title" ref="wechatReplyDialogRef" :form="form" @submit="submit" />
  </div>
</template>
  
<script>
import WechatReplyDrawer from "@/components/WechatReply/drawer"
import { lists, findById, update, create, del } from "@/api/app/replyKeyword";
import { confirm } from "@/utils/message-box.js";
import { getTableIds } from "@/utils/index.js";

export default {
  components: { WechatReplyDrawer },
  name: "Index",
  data() {
    return {
      query: {},
      list: [],
      total: 0,
      title: "",
      form: {},
      drawerFormVisible: false,
      showSearch: true,
    }
  },
  mounted() {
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
    pageChange(page) {
      this.query.page = page
      this.getList();
    },
    add: function () {
      this.form = {}
      this.title = "新增规则";
      this.$nextTick(function(){
        this.$refs.wechatReplyDialogRef.drawerVisible = true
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
    edit: function (index, e) {
      this.title = "编辑规则";
      findById(e.id).then(res => {
        const { data } = res.data
        if(data){
          res.data.data = JSON.parse(data)
        }
        this.form = res.data
        this.$nextTick(function(){
          this.$refs.wechatReplyDialogRef.drawerVisible = true
        })
      })
    },
    rest: function () {
      this.queryData()
      this.getList();
    },
    submit(val) {
      let api = val.id ? update(val) : create(val)
      api.then(res => {
        this.$refs.wechatReplyDialogRef.close()

        this.$message({
          message: "操作成功",
          type: "success"
        })
        this.getList();

      })
    }
  }
};
</script>