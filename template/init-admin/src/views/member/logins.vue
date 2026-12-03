<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
           
            <el-form-item label="省份">
                <el-select v-model="query.province_code" clearable @change="getCity(), query.city_code = '', query.area_code = '', citys = [], areas = [], $forceUpdate()" filterable>
                    <el-option :value="item.code" :label="item.name" v-for="item in provinces"  />
                </el-select>
            </el-form-item>
            <el-form-item label="城市">
                <el-select v-model="query.city_code" clearable @change="getArea(), query.area_code = '', areas = [], $forceUpdate()" filterable>
                    <el-option :value="item.code" :label="item.name" v-for="item in citys"  />
                </el-select>
            </el-form-item>
            <el-form-item label="区/县">
                <el-select v-model="query.area_code" clearable filterable @change="$forceUpdate()">
                    <el-option :value="item.code" :label="item.name" v-for="item in areas" />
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
        <el-row :gutter="10" class="mb8">
            <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>

        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll 
            :header-cell-style="{
                backgroundColor: '#ccddff',
                color: '#515a6e',   
            }">
            <!-- 多选 -->
            <el-table-column label="手机号/用户ID">
                <template slot-scope="scope">
                    {{ scope.row.mobile }} / {{ scope.row.member_id }}
                </template>
            </el-table-column>
            <el-table-column label="IP" prop="ip" />
            <el-table-column prop="created_at" label="登录时间" />
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />
    </div>
</template>
  
<script>
import { loginsLists } from "@/api/member";
import { get_province, get_city, get_area } from "@/api/common";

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
            drawerFormVisible: false,
            showSearch: true,
            provinces: [],
            citys: [],
            areas: [],
        }
    },
    created() {
        this.rest()
        get_province().then(res=>{
            this.provinces = res.data
        })
    },
    methods: {
        getCity(){
            if(!this.query.province_code) return
            get_city({
                province_code: this.query.province_code
            }).then(res=>{
                this.citys = res.data
            }) 
        },
        getArea(){
            if(!this.query.city_code) return
            get_area({
                city_code: this.query.city_code
            }).then(res=>{
                this.areas = res.data
            }) 
        },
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
            loginsLists(that.query).then(res => {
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
        handleExport: function () {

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
  