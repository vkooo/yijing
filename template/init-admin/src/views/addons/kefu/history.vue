<template>
    <el-dialog title="聊天记录" :visible.sync="dialogVisible" append-to-body>
        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
            backgroundColor: '#ccddff',
            color: '#515a6e',   
            }">
            <el-table-column label="发送人">
                <template slot-scope="scope">
                    <div class="vk-flex center">
                        <div class="vk-flex center" v-if="scope.row.sender_type == 2">
                            <span class="m-r-5">{{ scope.row.member.nickname }}</span>
                            <el-avatar :src="scope.row.member.avatar" :size="30"></el-avatar>
                        </div>
                        <div class="vk-flex center" v-else>
                            <span class="m-r-5">{{ scope.row.kefu.name }}</span>
                            <el-avatar :src="scope.row.kefu.avatar" :size="30"></el-avatar>
                        </div>
                        <span class="m-l-10">({{ scope.row.sender_type_text }})</span>
                    </div>
                </template>
            </el-table-column>
            <el-table-column label="发送消息" prop="content">
                <template slot-scope="scope">
                    <el-image class="pictrue" 
                        v-if="scope.row.content_type == 2"
                        :src="scope.row.content" :fit="scope.row.content"
                        :preview-src-list="[scope.row.content]">
                    </el-image>
                    <span v-else>{{ scope.row.content }}</span>
                </template>
            </el-table-column>
            <el-table-column label="发送时间" prop="created_at" />
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />
    </el-dialog>
</template>

<script>
import { history } from "@/api/addons/kefu";


export default {
    data() {
        return {
            query: {},
            list: [],
            total: 0,
            dialogVisible: false,
        };
    },
    methods: {
        init(member_id){
            this.query.member_id = member_id
            this.dialogVisible = true
            this.getList()
        },
        queryData() {
            this.query = {
                member_id: "",
                keyword: "",
                status: "",
                date: "",
                page: 1
            }
        },
        getList() {
            let that = this
            history(that.query).then(res => {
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