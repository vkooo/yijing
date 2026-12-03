<template>
    <div>
        <el-dialog title="服务客户记录" :visible.sync="dialogVisible" append-to-body>
            <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
                backgroundColor: '#ccddff',
                color: '#515a6e',   
                }">
                <el-table-column label="用户名称" prop="nickname" />
                <el-table-column label="手机号" prop="mobile" />
                <el-table-column label="用户头像" prop="level">
                    <template slot-scope="scope">
                        <el-image class="pictrue" :src="scope.row.avatar" :fit="scope.row.avatar"
                            :preview-src-list="[scope.row.avatar]">
                        </el-image>
                    </template>
                </el-table-column>
                <el-table-column label="操作" fixed="right">
                    <template slot-scope="scope">
                        <el-link type="primary":underline="false"
                            @click="$refs.historyRef.init(scope.row.id)">查看对话</el-link>
                    </template>
                </el-table-column>
            </el-table>
            <Pagination :total="total" @pageChange="pageChange" />
        </el-dialog>
        <history ref="historyRef" />
    </div>
</template>

<script>
import { relationsLists } from "@/api/addons/kefu";
import history from "./history"

export default {
    components: {history},
    data() {
        return {
            query: {},
            list: [],
            total: 0,
            dialogVisible: false,
        };
    },
    methods: {
        init(kefu_id){
            this.query.kefu_id = kefu_id
            this.dialogVisible = true
            this.getList()
        },
        queryData() {
            this.query = {
                kefu_id: "",
                keyword: "",
                status: "",
                date: "",
                page: 1
            }
        },
        getList() {
            let that = this
            relationsLists(that.query).then(res => {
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
        rest: function () {
            this.queryData()
            this.getList();
        },
    }
};
</script>
<style scoped lang="scss"></style>