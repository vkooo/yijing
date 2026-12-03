<template>
    <div class="app-container">
        <!-- <el-tabs v-model="activeName" @tab-click="handleClick">
            <el-tab-pane label="手机H5" name="h5" />
            <el-tab-pane label="微信公众号" name="wechat" />
            <el-tab-pane label="微信小程序" name="wxmini" />
            <el-tab-pane label="支付宝小程序" name="alimini" />
            <el-tab-pane label="手机APP" name="app" />
        </el-tabs> -->

        <el-row :gutter="30">
            <el-col :lg="10">
                <div class="dsn-phone ">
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
                            <div class="dsn-title">
                                页面标题
                            </div>
                            <div class="dsn-body">
                                内容显示区域
                            </div>
                            <div class="dsn-tabbar-content" v-if="list.length > 0">
                                <div class="dsn-tabbar" :style="{
                                    background: form.bg_color
                                }">
                                    <div class="dsn-tabbar-item" v-for="(item, index) in list" :style="{
                                        width: `calc(100% / ${form.total})`,
                                        color: tabbarIndex == index ? form.font_selected_color : form.font_color
                                    }" @click="tabbarIndex = index">
                                        <div class="dsn-tabbar-page_item">
                                            <img class="dsn-tabbar-icon"
                                                :src="tabbarIndex == index ? item.icon_selected_path : item.icon_path"
                                                :style="{
                                                    width: tabbarIndex == index ? (item.icon_selected_size + 'px') : (item.icon_size + 'px'),
                                                    height: tabbarIndex == index ? (item.icon_selected_size + 'px') : (item.icon_size + 'px'),
                                                }" />
                                        </div>
                                        <div class="dsn-tabbar-page_bottom" :style="{
                                            fontSize: tabbarIndex == index ? (item.font_selected_size + 'px') : (item.font_size + 'px')
                                        }">
                                            {{ tabbarIndex == index ? item.selected_text : item.text }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="dsn-phone-bottom" />
                    </div>
                </div>
            </el-col>
            <el-col :xl="11" :lg="12" :md="22" :sm="22" :xs="22">
                <el-form :model="form" ref="ruleForm" :rules="rules" label-width="100px">
                    <el-tabs v-model="tabs_activeName">
                        <el-tab-pane label="基本设置" name="tabs_1">
                            <el-form-item label="菜单个数" prop="name">
                                <el-radio-group v-model="form.total" @change="handleMenuChange">
                                    <el-radio :label="0">无</el-radio>
                                    <el-radio :label="2">两个</el-radio>
                                    <el-radio :label="3">三个</el-radio>
                                    <el-radio :label="4">四个</el-radio>
                                    <el-radio :label="5">五个</el-radio>
                                </el-radio-group>
                            </el-form-item>

                            <el-tabs type="card" v-model="btn_activeName">
                                <el-tab-pane size="mini" :label="'菜单' + (index + 1)" v-for="(item, index) in list" :name="index + ''">
                                    <el-form-item label="默认文字" prop="text">
                                        <el-input v-model="item.text" maxlength="5" />
                                        <el-input class="m-t-5" type="number" v-model="item.font_size" maxlength="2">
                                            <template slot="prepend">文本大小</template>
                                            <template slot="append">px</template>
                                        </el-input>
                                    </el-form-item>
                                    
                                    <el-form-item label="默认图标" prop="icon_path">
                                        <div>
                                            <div class="pic" @click="() => {
                                                $vkPicture(function (data) {
                                                    $set(item, 'icon_path', data.urls[0])
                                                    $forceUpdate()
                                                })
                                            }">
                                                <el-image style="width: 80px; height: 80px" :src="item.icon_path" />
                                            </div>
                                            <el-input class="m-t-5" type="number" v-model="item.icon_size"
                                                maxlength="2">
                                                <template slot="prepend">图标大小</template>
                                                <template slot="append">px</template>
                                            </el-input>
                                        </div>
                                    </el-form-item>
                                    <el-form-item label="选中文字" prop="text">
                                        <el-input v-model="item.selected_text" maxlength="5" />
                                        <el-input class="m-t-5" type="number" v-model="item.font_selected_size"
                                            maxlength="2">
                                            <template slot="prepend">文本大小</template>
                                            <template slot="append">px</template>
                                        </el-input>
                                    </el-form-item>
                                    <el-form-item label="选中图标" prop="icon_selected_path">
                                        <div class="pic" @click="() => {
                                            $vkPicture(function (data) {
                                                $set(item, 'icon_selected_path', data.urls[0])
                                                $forceUpdate()
                                            })
                                        }">
                                            <el-image style="width: 80px; height: 80px"
                                                :src="item.icon_selected_path" />
                                        </div>
                                        <el-input class="m-t-5" type="number" v-model="item.icon_selected_size"
                                            maxlength="2">
                                            <template slot="prepend">图标大小</template>
                                            <template slot="append">px</template>
                                        </el-input>
                                    </el-form-item>
                                    <el-row>
                                        <el-col :span="12">

                                        </el-col>
                                        <el-col :span="12">

                                        </el-col>
                                    </el-row>
                                    <el-form-item label="页面链接" prop="pagePath">
                                        <el-input v-model="item.pagePath" />
                                    </el-form-item>
                                </el-tab-pane>
                            </el-tabs>
                        </el-tab-pane>
                        <el-tab-pane label="通用设置" name="tabs_2">
                            <!-- <el-form-item label="同步其他端" prop="sync">
                                <el-radio-group v-model="form.sync">
                                    <el-radio :label="1">同步</el-radio>
                                    <el-radio :label="2">不同步</el-radio>
                                </el-radio-group>
                            </el-form-item> -->
                            <el-form-item label="文字默认颜色" prop="font_color">
                                <el-input v-model="form.font_color" />
                                <el-color-picker :predefine="['#000000']" v-model="form.font_color" />
                            </el-form-item>
                            <el-form-item label="文字选中颜色" prop="font_selected_color">
                                <el-input v-model="form.font_selected_color" />
                                <el-color-picker :predefine="['#333333']" v-model="form.font_selected_color" />
                            </el-form-item>
                            <el-form-item label="菜单背景颜色" prop="bg_color">
                                <el-input v-model="form.bg_color" />
                                <el-color-picker :predefine="['#ffffff']" v-model="form.bg_color" />
                            </el-form-item>
                        </el-tab-pane>
                    </el-tabs>
                    <el-form-item>
                        <el-button type="primary" v-throttle="2000" @click="submit">保 存</el-button>
                    </el-form-item>

                </el-form>
            </el-col>
        </el-row>
    </div>
</template>

<script>
import { save, get } from "@/api/settings";

export default {
    data() {
        return {
            activeName: "h5",
            tabs_activeName: 'tabs_1',
            btn_activeName: "1",
            tabbarIndex: -1,
            list: [],
            rules: {},
            form: {
                sync: 1,
                font_color: "#000000",
                font_selected_color: "#333333",
                bg_color: "#ffffff",
            },
        };
    },
    created() {
        this.init()
    },
    methods: {
        init(){
            get("diy", "tabbar").then(res=>{
                if(res.code == 200 && res.data){
                    const { data, btns } = res.data
                    this.form = data
                    this.list = btns
                }
            })
        },
        handleMenuChange() {
            const total = this.form.total;
            if (total === 0) {
                this.list = [];
            } else {
                const currentLength = this.list.length;
                if (currentLength > total) {
                    this.list = this.list.slice(0, total);
                } else {
                    while (this.list.length < total) {
                        this.list.push({
                            pagePath: '',
                            text: '导航名称',
                            selected_text: "导航名称",
                            icon_path: '',
                            icon_selected_path: '',
                            font_size: 12,
                            font_selected_size: 12,
                            icon_size: 24,
                            icon_selected_size: 24,
                        });
                    }
                }
            }
        },
        submit() {
            this.$refs.ruleForm.validate((valid) => {
                if (valid) {
                     save({
                        name: "diy",
                        key: "tabbar",
                        data: {
                            data: this.form,
                            btns: this.list,
                        }
                    }).then(res => {
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                    })
                } else {
                    return false;
                }
            });
        },
    }
};
</script>
<style scoped lang="scss">
@import "@/styles/addons/designer.scss";
.dsn-body{
    margin-top: 200px;
    font-size: 26px;
    color: #ccc;
    width: 100%;
    text-align: center;
}
</style>