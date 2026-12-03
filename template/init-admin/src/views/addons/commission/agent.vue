<template>
      <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
            <el-form-item>
                <el-input v-model="query.keyword" placeholder="请输入昵称/姓名/手机号"></el-input>
            </el-form-item>
            <el-form-item>
                <el-select v-model="query.is_agent" clearable placeholder="请选择是否分销商">
                    <el-option :value="1" label="是"></el-option>
                    <el-option :value="0" label="否"></el-option>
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
            <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>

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
                        <el-image
                            :preview-src-list="[scope.row.avatar]"
                            style="width: 40px; height: 40px" :src="scope.row.avatar" fit="fill" />
                        <div>{{ scope.row.nickname }}</div>
                    </div>
                </template>
            </el-table-column>
            <el-table-column label="分销商等级" prop="commission_level_name" />
            <el-table-column prop="status" label="订单数量" />
            <el-table-column prop="status" label="订单金额" />
            <el-table-column prop="status" label="账户佣金" />
            <el-table-column prop="status" label="已提现金额" />
            <el-table-column prop="status" label="提现次数" />
            <el-table-column prop="status" label="未提现金额" />
            <!-- <el-table-column label="上级推广人" align="center" prop="avatar">
              <template slot-scope="scope">
                  <div style="text-align: center;">
                      <el-image
                          :preview-src-list="[scope.row.avatar]"
                          style="width: 40px; height: 40px" :src="scope.row.avatar" fit="fill" />
                      <div>{{ scope.row.nickname }}</div>
                  </div>
              </template>
          </el-table-column> -->
            <el-table-column prop="status" label="分销商" width="100">
                <template slot-scope="scope">
                    <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.is_agent == 1? '是': '否' }}</el-tag>
                </template>
            </el-table-column>
            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope">
                    <el-link
                        type="primary"
                        :underline="false"
                        v-auth="'addons:commission:agent:edit'"
                        @click="edit(scope.$index, scope.row)"
                    >详情</el-link>
                    <el-dropdown @command="(command) => {
                        moreCommand(command, scope.row, scope.$index) 
                    }">
                        <span class="el-dropdown-link">
                        <el-link
                            type="primary"
                            :underline="false"
                        >更多<i class="el-icon-arrow-down el-icon--right" /></el-link>
                        </span>
                        <el-dropdown-menu slot="dropdown">
                        <el-dropdown-item command="moneyRef">推广订单</el-dropdown-item>
                        <el-dropdown-item command="scoreRef">推广方式</el-dropdown-item>
                        <el-dropdown-item command="passwordRef">分销商等级</el-dropdown-item>
                        </el-dropdown-menu>
                    </el-dropdown>
                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />

        <el-drawer :title="title" :visible.sync="drawerFormVisible" :direction="'rtl'" :append-to-body="true" :modal-append-to-body="false" size="35%"
            custom-class="drawer" ref="drawer">
            <div class="vk-drawer__content p-r-10 p-l-10">
                
            </div>
        </el-drawer>
    </div>
</template>

<script>

import { lists, findById } from "@/api/addons/commission/agent";

export default {
    data() {
        return {
            query: {},
            list: [],
            total: 0,
            title: "",
            form: {},
            drawerFormVisible: false,
            showSearch: true,
        };
    },
    created() {
        
        this.rest()
    },
    methods: {
        queryData() {
            this.query = {
                keyword: "",
                status: "",
                is_agent: "",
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
        edit: function (index, e) {
            this.title = "查看详情";
            findById(e.id).then(res => {
                this.form = res.data
                this.drawerFormVisible = true
            })
        },
        rest: function () {
            this.queryData()
            this.getList();
        },
        moreCommand(command, e){
            this.$refs[command].dialogVisible = true
            this.memberId = e.id
        }
    }
};
</script>
<style scoped lang="scss">
.el-link{
    margin-right: 10px;
  }
</style>
