<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
            <el-form-item label="等级名称">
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
                <el-button type="primary" plain icon="el-icon-plus" size="mini" @click="add" v-auth="'addons:commission:level:create'"
                    >新增</el-button>
                <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll" v-auth="'addons:commission:level:delete'"
                    >删除</el-button>
            </el-col>
            <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>


        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll :header-cell-style="{
              backgroundColor: '#ccddff',
              color: '#515a6e',   
            }">
            <!-- 多选 -->
            <el-table-column type="selection"></el-table-column>
            <el-table-column label="等级名称" prop="name" />
            <el-table-column label="等级" prop="level" />
            <el-table-column label="一级佣金比例(%)" prop="commission1" />
            <el-table-column label="二级佣金比例(%)" prop="commission2" />
            <el-table-column label="三级佣金比例(%)" prop="commission3" />
            <el-table-column prop="status" label="状态" width="100">
                <template slot-scope="scope">
                    <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status_text }}</el-tag>
                </template>
            </el-table-column>
            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope">
                    <el-link type="primary" icon="el-icon-edit" :underline="false" v-auth="'addons:commission:level:edit'"
                        @click="edit(scope.$index, scope.row)">编辑</el-link>
                    <el-link type="primary" icon="el-icon-delete" :underline="false" v-auth="'addons:commission:level:delete'"
                        @click="del(scope.$index, scope.row)">删除</el-link>
                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />

        <el-drawer :title="title" :visible.sync="drawerFormVisible" :direction="'rtl'" :append-to-body="true" :modal-append-to-body="false" size="35%"
            custom-class="drawer" ref="drawer">
            <div class="vk-drawer__content p-r-10 p-l-10">
                <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px">
                    <el-form-item label="等级名称" prop="name">
                        <el-input v-model="form.name" autocomplete="off" />
                    </el-form-item>
                    
                    <el-form-item label="等级" prop="level">
                        <el-input-number v-model="form.level" :min="1"/>
                    </el-form-item>
                    <el-form-item label="一级佣金比例" prop="commission1">
                        <el-input type="number" v-model="form.commission1" >
                            <template slot="append">%</template>
                        </el-input>
                    </el-form-item>
                    <el-form-item label="二级佣金比例" prop="commission2">
                        <el-input type="number" v-model="form.commission2">
                            <template slot="append">%</template>
                        </el-input>
                    </el-form-item>
                    <el-form-item label="三级佣金比例" prop="commission3">
                        <el-input type="number" v-model="form.commission3">
                            <template slot="append">%</template>
                        </el-input>
                    </el-form-item>
                    

                    <el-form-item label="状态" prop="status">
                        <el-radio-group v-model="form.status" @change="$forceUpdate()">
                            <el-radio :label="1">正常</el-radio>
                            <el-radio :label="2">禁用</el-radio>
                        </el-radio-group>
                    </el-form-item>

                </el-form>
                <div slot="footer" class="vk-drawer__footer">
                    <el-button @click="drawerFormVisible = false">取 消</el-button>
                    <el-button type="primary" v-throttle="2000" @click="submit" v-auth="['addons:commission:level:create', 'addons:commission:level:update']">确 定</el-button>
                </div>
            </div>
        </el-drawer>
    </div>
</template>

<script>
import { lists, findById, update, create, del } from "@/api/addons/commission/level";
import { confirm } from "@/utils/message-box.js";
import { getTableIds } from "@/utils/index.js";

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
            rules: {
                level:[
                    { required: true, message: '请填写等级', trigger: 'change' }
                ],
                status: [
                    { required: true, message: '请选择状态', trigger: 'change' }
                ],
            }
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
        add: function () {
            let that = this
            this.form = {}
            this.title = "新增等级";
            findById().then(res => {
                this.form.status = 1
                this.drawerFormVisible = true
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
        handleExport: function () {

        },
        edit: function (index, e) {
            this.title = "编辑等级";
            findById(e.id).then(res => {
                this.form = res.data
                this.drawerFormVisible = true
            })
        },
        rest: function () {
            this.queryData()
            this.getList();
        },
        submit() {
            this.$refs.ruleForm.validate((valid) => {
                if (valid) {
                    let api = this.form.id? update(this.form): create(this.form)
                    api.then(res => {
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                        this.getList();
                        this.drawerFormVisible = false
                    })
                } else {
                    return false;
                }
            });
        }
    }
};
</script>
<style scoped lang="scss"></style>
