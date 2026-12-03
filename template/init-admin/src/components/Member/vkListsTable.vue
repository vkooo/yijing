<template>
    <el-dialog v-if="dialogVisible" 
    width="85%"
    :visible.sync="dialogVisible" append-to-body title="用户列表">

        <el-form inline :model="query" ref="queryForm" class="demo-form-inline">
            <el-form-item label="名称">
                <el-input v-model="query.keyword"></el-input>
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
        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll>
            <el-table-column label="ID" prop="id">
            </el-table-column>
            <el-table-column label="头像" prop="avatar" >
                <template slot-scope="scope">
                    <img class="pictrue" :src="scope.row.avatar" alt="">
                </template>
            </el-table-column>
            <el-table-column label="昵称" prop="nickname" />
            <el-table-column label="手机号" prop="mobile" />
            <el-table-column prop="created_at" label="注册时间" />

            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope">
                    <el-link type="primary" :underline="false" @click="selected(scope.$index, scope.row)">选择</el-link>

                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />
    </el-dialog>
</template>

<script>
import { lists, del } from "@/api/member";
export default {
    name: "index",
    data() {
        return {
            dialogVisible: false,
            query: {},
            list: [],
            total: 0,
        }
    },
    created(){
        this.getList()
    },
    methods: {
        pageChange(page){
            this.query.page = page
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
        selected(index, row){
            this.$emit("selected", row)
            this.dialogVisible = false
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