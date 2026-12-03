<template>
    <div class="app-container">
        <el-form inline :model="query" ref="queryForm" class="demo-form-inline" v-if="showSearch">
            <el-form-item label="等级名称">
                <el-input v-model="query.keyword"></el-input>
            </el-form-item>
            <el-form-item label="状态">
                <el-select v-model="query.default" clearable>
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
                <el-button type="primary" plain icon="el-icon-plus" size="mini" @click="add" v-auth="'addons:poster:invitation:create'"
                    >新增</el-button>
                <el-button type="danger" plain icon="el-icon-delete" size="mini" @click="delAll" v-auth="'addons:poster:invitation:delete'"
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
            <el-table-column label="海报名称" prop="name" />
            <el-table-column prop="default" label="是否默认" width="100">
                <template slot-scope="scope">
                    <el-switch :active-value="2" :inactive-value="1" v-model="scope.row.default" v-auth="'addons:poster:invitation:update'"
                         @change="(e) => status(e, scope.row.id, scope.$index)">
                    </el-switch>
                    <!-- <el-tag :type="scope.row.default == 1 ? '' : 'success'">{{ scope.row.default == 1? '启用': '禁用' }}</el-tag> -->
                </template>
            </el-table-column>
            <el-table-column label="操作" fixed="right">
                <template slot-scope="scope">
                    <el-link type="primary" icon="el-icon-edit" :underline="false" v-auth="'addons:poster:invitation:edit'"
                        @click="edit(scope.$index, scope.row)">编辑</el-link>
                    <el-link type="primary" icon="el-icon-delete" :underline="false" v-auth="'addons:poster:invitation:delete'"
                        @click="del(scope.$index, scope.row)">删除</el-link>
                </template>
            </el-table-column>
        </el-table>
        <Pagination :total="total" @pageChange="pageChange" />

        <el-drawer :title="title" :visible.sync="drawerFormVisible" :direction="'rtl'" :append-to-body="true" :modal-append-to-body="false" size="75%"
            custom-class="drawer" ref="drawer">
            <div class="vk-drawer__content p-r-10 p-l-10">
                <el-row :gutter="30">
                    <el-col :lg="10" class="mb15 ml40">
                        <div class="dsn-phone " >
                            <div class="dsn-phone-center">
                                <div class="dsn-phone-top"></div>
                                <div class="dsn-phone-main">
                                    <div class="dsn-topbar">
                                        <div class="dsn-topbar-item">
                                            <i class="el-icon-s-data" /> SG网络 
                                        </div>
                                        <div class="dsn-topbar-item">
                                            12:00
                                        </div>
                                        <div class="dsn-topbar-item">
                                            100% <i class="battery" />
                                        </div>
                                    </div>
                                    <div id="poster" ref="poster" :style="{
                                            backgroundColor: form.bg_color? form.bg_color: ''
                                        }">
                                        <img class="bg" ref="bgRef" :src="form.bg" v-if="form.bg">
                                        <el-popover
                                            placement="top"
                                            width="160"
                                            v-model="item.visible"
                                            :key="`popover-${i}`"
                                            v-for="(item, i) in form.items" 
                                            >
                                            <div style="text-align: right; margin: 0">
                                                <el-button size="mini"  @click="item.visible = false">取消</el-button>
                                                <el-button type="danger" size="mini" @click="form.items.splice(i, 1), index = 0">删除</el-button>
                                            </div>  
                                            <div slot="reference" class="drag"
                                                :class="i == index? 'dashed': ''"
                                                :type="item.type" 
                                                :id="'drag_' + (i + 1)" :ref="'drag_' + (i + 1)"
                                                :key="i" 
                                                @click="dragClick(i)"
                                                @contextmenu.prevent.stop="item.visible = true"
                                                :style="{
                                                    width: item.width? item.width + 'px': 'auto',
                                                    height: item.type == 'text'? 'auto !important': item.height + 'px',
                                                    color: item.color,
                                                    fontSize: item.fontSize + 'px',
                                                    left: item.left + 'px',
                                                    top: item.top + 'px',
                                                    zIndex: item.zIndex,
                                                    textAlign: item.aline? item.aline : '',
                                                }"
                                            >
                                                <img v-if="item.type == 'head'"
                                                    :style="{
                                                        borderRadius: item.radius + 'px',
                                                    }"
                                                    src="@/assets/images/noface.png" />
                                                <div v-if="item.type == 'text'" >
                                                    {{ item.text }}
                                                </div>
                                                <img v-if="item.type == 'img'" 
                                                    :style="{
                                                        borderRadius: item.radius + 'px',
                                                    }"
                                                    :src="item.img">
                                                <img v-if="item.type == 'qrcode'"
                                                    :style="{
                                                        borderRadius: item.radius + 'px',
                                                    }"
                                                    src="@/assets/images/qrcode.jpg">
                                                
                                                <div v-show="i == index">
                                                    <div v-if="item.type !== 'text'" class="rRightDown" :ref="'rRightDown' + (i + 1)"></div>
                                                    <div v-if="item.type !== 'text'" class="rLeftDown" :ref="'rLeftDown' + (i + 1)"></div>
                                                    <div v-if="item.type !== 'text'" class="rRightUp" :ref="'rRightUp' + (i + 1)"></div>
                                                    <div v-if="item.type !== 'text'" class="rLeftUp" :ref="'rLeftUp' + (i + 1)"></div>
                                                    <div class="rRight" :ref="'rRight' + (i + 1)"></div>
                                                    <div class="rLeft" :ref="'rLeft' + (i + 1)"></div>
                                                    <div v-if="item.type !== 'text'" class="rUp" :ref="'rUp' + (i + 1)"></div>
                                                    <div v-if="item.type !== 'text'" class="rDown" :ref="'rDown' + (i + 1)"></div>
                                                </div>
                                            </div>
                                        </el-popover>
                                    </div>
                                </div>
                                <div class="dsn-phone-bottom"></div>
                                
                                <div class="parentDrag">
                                    <div v-for="(item, i) in form.items" 
                                        @click="dragClick(i)"
                                        class="item"
                                        :class="i == index ? 'current': ''"
                                    >
                                        <img v-if="item.type == 'qrcode'" 
                                            class="image"
                                            src="@/assets/images/addons/qrcode.png">
                                        <img v-if="item.type == 'head'" 
                                            class="image"
                                            src="@/assets/images/noface.png">
                                        <img v-if="item.type == 'img'" 
                                            class="image"
                                            src="@/assets/images/addons/image.png">
                                        <div class="text" v-if="item.type == 'text'">
                                            {{ item.text }}
                                        </div>

                                        <i v-if="i == index"  @click="form.items.splice(i, 1), index = 0" class="el-icon-close" />
                                    </div>

                                </div>
                            </div>
                        </div>
                    </el-col>
                    <el-col :xl="11" :lg="12" :md="22" :sm="22" :xs="22">
                        <el-form :model="form" ref="ruleForm" :rules="rules" label-width="100px">
                            
                            <el-form-item label="海报名称" prop="name">
                                <el-input v-model="form.name" />
                            </el-form-item>

                            <el-form-item label="背景图片" prop="bg">
                                <div class="pic" @click="()=>{
                                    $vkPicture(function (data) {
                                        $set(form, 'bg', data.urls[0])
                                        $forceUpdate()
                                    })
                                }">
                                    <el-image style="width: 100px; height: 100px" :src="form.bg" />
                                </div>
                                <div>
                                    <i class="el-icon-delete" style="color: red; font-size: 20px;" @click=" $set(form, 'bg', ''), $forceUpdate()" />
                                </div>
                                <div class="vk-desc">建议尺寸：宽680像素，高1300像素</div>
                            </el-form-item>
                           
                            <el-form-item label="颜色" prop="bg_color">
                                <el-input v-model="form.bg_color" />
                                <el-color-picker :predefine="['#f5f5f5']" v-model="form.bg_color" />
                            </el-form-item>
                            <el-form-item label="海报元素">
                                <el-tag type="warning" effect="dark" @click="addItem('head')">头像</el-tag>
                                <el-tag type="warning" effect="dark" @click="addItem('text')">文字</el-tag>
                                <el-tag type="warning" effect="dark" @click="addItem('img')">图片</el-tag>
                            </el-form-item>

                            <el-form-item label="二维码">
                                <el-tag type="warning" effect="dark" @click="addItem('qrcode')">二维码元素</el-tag>
                            </el-form-item>

                            <div class="gap-name ml15">素材配置</div>

                            <template v-if="index > -1 && drawerFormVisible && form.items.length > 0">
                                <el-form-item label="层级">
                                    <el-input v-model="form.items[index].zIndex" 
                                        @input="(e) => {
                                            $set(form.items[index], 'zIndex', e)
                                            , $forceUpdate()
                                        }"/>
                                    <div class="vk-desc">数字越大层级越高</div>
                                </el-form-item>
                                
                                <template v-if="form.items[index].type == 'text'">
                                    <el-form-item label="内容">
                                        <el-input v-model="form.items[index].text" />
                                        <div class="vk-desc">{:昵称}、{:姓名}、{:手机号}、{:商城名称}、{:商品名称}、{:商品销售价}、{:商品市场价}会自动替换为当前用户的昵称、姓名、手机号等信息</div>
                                    </el-form-item>
                                    
                                    <el-form-item label="大小">
                                        <el-slider :value="Number(form.items[index].fontSize)" 
                                            @input="(e) => {
                                                $set(form.items[index], 'fontSize', e)
                                                , $forceUpdate()
                                            }" />
                                    </el-form-item>
                                    <el-form-item label="宽度">
                                        <el-slider :value="Number(form.items[index].width)" 
                                            :max="600"
                                            @input="(e) => {
                                                $set(form.items[index], 'width', e)
                                                , $forceUpdate()
                                            }" />
                                    </el-form-item>
                                    <el-form-item label="操作">
                                        <el-radio-group v-model="form.items[index].aline">
                                            <el-radio-button label="left" >左对齐</el-radio-button>
                                            <el-radio-button label="center">居中</el-radio-button>
                                            <el-radio-button label="right" >右对齐</el-radio-button>
                                        </el-radio-group>
                                    </el-form-item>
                                    <el-form-item label="颜色">
                                        <el-input v-model="form.items[index].color" />
                                        <el-color-picker :predefine="['#000000']" v-model="form.items[index].color" />
                                    </el-form-item>
                                </template>
                                <template v-else>
                                    <el-form-item label="宽度">
                                        <el-slider :value="Number(form.items[index].width)" :max="1000" @input="(e) => {
                                            $set(form.items[index], 'width', e)
                                            , $forceUpdate()
                                        }" />
                                    </el-form-item>
                                    <el-form-item label="高度">
                                        <el-slider :value="Number(form.items[index].height)" :max="1000" @input="(e) => {
                                            $set(form.items[index], 'height', e)
                                            , $forceUpdate()
                                        }" />
                                    </el-form-item>
                                    <el-form-item label="圆角">
                                        <el-slider :value="Number(form.items[index].radius)" @input="(e) => {
                                            $set(form.items[index], 'radius', e)
                                            , $forceUpdate()
                                        }" />
                                    </el-form-item>
                                </template>

                                <el-form-item label="选择图片" v-if="form.items[index].type == 'img'">
                                    <div class="pic" @click="()=>{
                                        $vkPicture(function (data) {
                                            $set(form.items[index], 'img', data.urls[0])
                                            $forceUpdate()
                                        })
                                    }">
                                        <el-image style="width: 100px; height: 100px" :src="form.items[index].img" />
                                    </div>
                                </el-form-item>
                               
                            </template>
                            <el-form-item>
                                <el-button type="primary" v-throttle="2000" @click="submit" v-auth="['addons:poster:invitation:create', 'addons:poster:invitation:update']">保 存</el-button>
                            </el-form-item>
                        </el-form>
                    </el-col>
                </el-row>
            </div>
        </el-drawer>
    </div>
</template>

<script>
import { lists, findById, changeStatus, update, create, del } from "@/api/addons/poster/invitation";
import designer from "@/utils/designer"
import { confirm } from "@/utils/message-box.js";
import { getTableIds } from "@/utils/index.js";

export default {
    data() {
        return {
            query: {},
            list: [],
            total: 0,
            title: "",
            form: {
                items: []
            },
            index: null,
            drawerFormVisible: false,
            showSearch: true,
            rules: {
                name:[
                    { required: true, message: '请填写海报名称', trigger: 'change' }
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
                default: "",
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
        status(e, id, index) {
            changeStatus(id, e).then(res => {
                this.getList();
            }).catch(error => {
                console.log(error)
            })
        },
        add: function () {
            this.title = "新增海报";
            findById().then(res => {
                this.form = res.data
                this.drawerFormVisible = true
                for (let index = 0; index < this.form.items.length; index++) {
                    this.createDom(index + 1, this.form.items[index].type)
                }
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
            this.title = "编辑海报";
            findById(e.id).then(res => {
                this.form = res.data
                this.drawerFormVisible = true
                for (let index = 0; index < this.form.items.length; index++) {
                    this.createDom(index + 1, this.form.items[index].type)
                }
            })
        },
        rest: function () {
            this.queryData()
            this.getList();
        },
        dragClick(index){
            this.index = index
        },
        addItem(type) {
            let newItem = {
                type: type,
            };

            if(type == "text"){
                newItem.text = "SG网络"
                newItem.color = "#000000"
                newItem.fontSize = 16
                newItem.aline = "left"
            }else{
                newItem.width = 80
                newItem.height = 80
                newItem.radius = 0
            }
            this.form.items.push(newItem);

            const index = this.form.items.length;
            this.form.items[index - 1].zIndex = index
            
            this.createDom(index, type)

        },
        createDom(index, type){
            let that = this
            this.$nextTick(function(){
                let obj = this.$refs['drag_' + index]
                const rs = new designer.Resize(obj, { 
                    vkType: type, 
                    Max: true, 
                    mxContainer: "poster",
                    onResize: function(){
                        const element = that.getStyle(that, index - 1)
                        that.form.items[index - 1] = element;
                    }
                });
                rs.Set(this.$refs['rRight' + index], "right");
                rs.Set(this.$refs['rLeft' + index], "left");

                if(type !== "text"){
                    rs.Set(this.$refs['rLeftUp' + index], "left-up");
                    rs.Set(this.$refs['rUp' + index], "up");
                    rs.Set(this.$refs['rRightUp' + index], "right-up");
                    rs.Set(this.$refs['rLeftDown' + index], "right-down");
                    rs.Set(this.$refs['rDown' + index], "right-down");
                    rs.Set(this.$refs['rRightDown' + index], "right-down");
                }
                rs.Scale = false;

                if(type == 'head' || type == 'qrcode'){
                    rs.Scale = true;
                }
                new designer.Drag(obj, { Limit: true, mxContainer: "poster" });
                
            })
            this.index = (index - 1)
        },
        submit() {
            let that = this

            this.$refs.ruleForm.validate((valid) => {
                if (valid) {
                    for (let index = 0; index < this.form.items.length; index++) {
                        const element = that.getStyle(that, index)
                        that.form.items.index = element;
                    }

                    if(that.$refs.bgRef){
                        let bgDom = window.getComputedStyle(that.$refs.bgRef);
                        this.form.bg_width = bgDom.width.replace("px", "")
                        this.form.bg_height = bgDom.height.replace("px", "")
                    }
                    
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
        },
        getStyle(that, index){
            const element = that.form.items[index]
            let dom = window.getComputedStyle(that.$refs[`drag_${index + 1}`][0]);
            element.left = dom.left.replace("px", "");
            element.top = dom.top.replace("px", "");
            element.width = dom.width.replace("px", "");
            element.height = dom.height.replace("px", "");
            return element;
        }
    }
};
</script>
<style scoped lang="scss">
@import "@/styles/addons/designer.scss";
</style>
