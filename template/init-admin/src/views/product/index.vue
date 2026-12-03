<template>
    <div class="app-container">
        <el-tabs v-model="query.status" @tab-click="search">
            <el-tab-pane :label="`出售中商品(${total1})`" name="1" />
            <el-tab-pane :label="`仓库中商品(${total2})`" name="2" />
            <el-tab-pane :label="`已售罄商品(${total3})`" name="3" />
            <el-tab-pane :label="`警戒库存(${total4})`" name="4" />
            <el-tab-pane :label="`回收站商品(${total5})`" name="5" />
        </el-tabs>
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
            <el-form-item label="商品名称">
                <el-input v-model="query.keyword"></el-input>
            </el-form-item>
            
            <el-form-item label="时间">
                <el-date-picker v-model="query.date" type="daterange" range-separator="至" start-placeholder="开始日期"
                    end-placeholder="结束日期" value-format="yyyy-MM-dd" />
            </el-form-item>
            <el-form-item>
                <el-button icon="el-icon-search" type="primary" @click='search'>搜索</el-button>
                <el-button @click='rest'>重置</el-button>
            </el-form-item>
        </el-form>
        <el-row :gutter="10" class="m-b-8">
            <el-col :span="1.5">
                <el-button type="primary" plain icon="el-icon-plus" size="mini" @click="edit(0)"
                    v-auth="['product:create']">新增</el-button>
                <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll"
                    v-auth="['product:delete']">删除</el-button>
            </el-col>
            <right-toolbar :showSearch.sync="showSearch" @queryTable="getList"></right-toolbar>
        </el-row>

        <el-table :data="list" row-key="id" ref="dragTable" v-fixed-scroll
            :header-cell-style="{
              backgroundColor: '#ccddff',
              color: '#515a6e',   
            }">
            <!-- 多选 -->
            <el-table-column type="selection"></el-table-column>
            <el-table-column label="ID" prop="id" />
            <el-table-column label="商品名称" prop="name" min-width="70" />
            <el-table-column label="图片">
                <template slot-scope="scope">
                    <el-image class="pictrue" :src="scope.row.pic" :fit="scope.row.pic"
                        :preview-src-list="[scope.row.pic]">
                    </el-image>
                </template>
            </el-table-column>
            <el-table-column label="商品售价" prop="sell_price" min-width="70" />
            <el-table-column label="实际销量" prop="sales" min-width="70" />
            <el-table-column label="库存" prop="stock" min-width="70" />
            <el-table-column prop="status" label="状态" min-width="70" >
                <template slot-scope="scope">
                    <el-tag :type="scope.row.status == 1 ? '' : 'success'">{{ scope.row.status_text }}</el-tag>
                </template>
            </el-table-column>
            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope">
                    <el-link type="primary" icon="el-icon-edit" :underline="false" v-auth="'member:level:edit'"
                        @click="edit(scope.row.id)">编辑</el-link>
                    <el-link type="primary" icon="el-icon-delete" :underline="false" v-auth="'member:level:delete'"
                        @click="del(scope.$index, scope.row)">删除</el-link>
                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />
        <component :is="currentComponent"
            :productId="productId"
            @getList="getList"
            ref="componentRef"
            />
    </div>
</template>
  
<script>
import { lists, update, create, del } from "@/api/product";
import { confirm } from "@/utils/message-box.js";
import { getTableIds } from "@/utils/index.js";
import { mapState } from "vuex"
export default {
    name: "index",
    computed: {
        ...mapState('user', ["userInfo"]),
    },
    data() {
        return {
            query: {
                status: "1"
            },
            list: [],

            total: 0,
            total1: 0,
            total2: 0,
            total3: 0,
            total4: 0,
            total5: 0,
            
            title: "",
            showSearch: true,
            productId: null,
            currentComponent: null,
            rules: {
                name: [
                    { required: true, message: '请填写分类', trigger: 'change' }
                ],
                status: [
                    { required: true, message: '请选择状态', trigger: 'change' }
                ],
            }
        }
    },
    created() {
        this.rest()
    },
    methods: {
        queryData() {
            this.query = {
                keyword: "",
                status: "1",
                date: "",
                page: 1
            }
        },
        getList() {
            let that = this
            lists(that.query).then(res => {
                if (res.code === 200) {
                    const { list, total, total1, total2, total3, total4, total5 } = res.data;
                    that.list = list
                    that.total = total
                    that.total1 = total1
                    that.total2 = total2
                    that.total3 = total3
                    that.total4 = total4
                    that.total5 = total5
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
        edit: function (productId) {
            let com =  (resolve) => require([`./components/product/edit.vue`], resolve)
            this.currentComponent = com

            setTimeout(() => {
                this.$nextTick(function(){
                    this.$refs.componentRef.drawerFormVisible = true
                })
            }, 100);
            this.productId = productId
        },
        rest: function () {
            this.queryData()
            this.getList();
        },
        submit() {
            this.$refs.ruleForm.validate((valid) => {
                if (valid) {
                    let api = this.form.id ? update(this.form) : create(this.form)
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
        },
        selectImage() {
            let _this = this
            _this.$vkPicture(function(data) {
                _this.form.image = data.urls[0]
                _this.$forceUpdate()
            })
        }
    }
}
</script>
  
<style scoped>
.el-select {
    width: 100%;
}
</style>
  