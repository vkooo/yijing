<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
          <el-form-item label="账号">
            <el-input v-model="query.account" ></el-input>
          </el-form-item>
          <el-form-item label="状态">
            <el-select v-model="query.status" clearable>
              <el-option value="1" label="启用"></el-option>
              <el-option value="2" label="禁用"></el-option>
            </el-select>
          </el-form-item>
          <el-form-item label="时间">
              <el-date-picker
                  v-model="query.date"
                  type="daterange"
                  range-separator="至"
                  start-placeholder="开始日期"
                  end-placeholder="结束日期"
                  value-format="yyyy-MM-dd"
              />
          </el-form-item>
          <el-form-item>
              <el-button type="primary" icon="el-icon-search" @click='search()'>搜索</el-button>
              <el-button @click='rest()'>重置</el-button>
          </el-form-item>
        </el-form>
        <el-row :gutter="10" class="m-b-8">
          <el-col :span="1.5">
            <el-button
              type="primary"
              plain
              icon="el-icon-plus"
              size="mini"
              @click="add"
              v-auth="['user:create']"
            >新增</el-button>
          </el-col>
          <el-col :span="1.5">
            <el-button
              type="danger"
              plain
              icon="el-icon-delete"
              size="mini"
              @click="delAll"
              v-auth="['user:delete']"
            >删除</el-button>
          </el-col>
          <el-col :span="1.5">
            <el-button
              type="warning"
              plain
              icon="el-icon-download"
              size="mini"
              @click="handleExport"
              v-auth="['user:export']"
            >导出</el-button>
          </el-col>
          <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>
  
        <el-table
          :data="list"
          row-key="id"
          ref="dragTable"
          v-fixed-scroll
          :header-cell-style="{
            backgroundColor: '#ccddff',
            color: '#515a6e',   
          }"
        >
          <!-- 多选 -->
          <el-table-column
            type="selection"
          ></el-table-column>
          <el-table-column
            label="账号"
            prop="account"
          >
          </el-table-column>
          <el-table-column
            prop="status"
            v-auth="'user:update'"
            label="状态">
            <template slot-scope="scope" 
              v-if="(scope.row.create_id == userInfo.id || userInfo.id == 1) && scope.row.id !== 1"
            >
              <el-switch
                :active-value="1"
                :inactive-value="2"
                v-model="scope.row.status"
                v-if="userInfo.id != scope.row.id"
                @change="(e) => status(e, scope.row.id, scope.$index)"
              >
              </el-switch>
            </template>
          </el-table-column>
          <el-table-column
            prop="created_at"
            label="创建时间">
          </el-table-column>
          <el-table-column
            label="操作"
            fixed="right"
          >
            <template slot-scope="scope" v-if="scope.row.id !== userInfo.id">
              <el-link
                type="primary"
                icon="el-icon-edit"
                :underline="false"
                v-auth="'user:add'"
                @click="edit(scope.$index, scope.row)"
                v-if="userInfo.id != scope.row.id"
              >编辑</el-link>
              <el-link
                type="primary"
                icon="el-icon-delete"
                :underline="false"
                v-auth="'user:delete'"
                @click="del(scope.$index, scope.row)"
                v-if="userInfo.id != scope.row.id"
              >删除</el-link>
            </template>
          </el-table-column>
        </el-table>
      <Pagination :total="total" @pageChange="pageChange" />
    </div>
  </template>
  
  <script>
  import { lists, buildForm, changeStatus, del } from "@/api/auth/user";
  import { confirm } from "@/utils/message-box.js";
  import { getTableIds } from "@/utils/index.js";
  import { mapState } from "vuex"
  export default {
    name: "index",
    computed: {
			...mapState('user', ["userInfo"]),
    },
    data () {
      return {
        query:{},
        list: [],
        total: 0,
        showSearch:true,
      }
    },
    created() {
      this.rest()
    },
    methods:{
      queryData(){
        this.query = {
          account: "",
          status: "",
          date: "",
          page: 1
        }
      },
      getList(){
        let that = this
        lists(that.query).then(res => {
          if (res.code === 200){
            const {list, total} = res.data;
            that.list = list
            that.total = total
          }
        }).catch(error => {
          console.log(error)
        })
      },
      search(){
        this.query.page = 1
        this.getList();
      },
      status(e, id, index){
        changeStatus(id, e).then(res => {
          console.log(res)
        }).catch(error => {
          console.log(error)
        })
      },
      add:function (){
        this.$dialogForm(buildForm()).then(() => this.getList(""));
      },
      delAll: function(){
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
      del: function (index, e){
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
      handleExport:function (){
  
      },
      edit:function (index, e){
        this.$dialogForm(buildForm(e.id)).then(() => this.getList());
      },
      rest:function (){
        this.queryData()
        this.getList();
      },
      pageChange(page){
          this.query.page = page
          this.getList();
      },
     
    }
  }
  </script>
  
  <style scoped>
  
  </style>
  