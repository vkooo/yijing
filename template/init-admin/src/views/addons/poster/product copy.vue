<template>
    <div class="app-container">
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
                            <div id="poster" ref="poster">
                                <img class="bg" :src="form.bg" v-if="form.bg">
                                <el-popover
                                    placement="top"
                                    width="160"
                                    v-model="item.visible"
                                    :key="`popover-${index}`"
                                    v-for="(item, index) in items" 
                                    >
                                    <div style="text-align: right; margin: 0">
                                        <el-button size="mini"  @click="item.visible = false">取消</el-button>
                                        <el-button type="danger" size="mini" @click="items.splice(index, 1)">删除</el-button>
                                    </div>  
                                    <div slot="reference" class="drag"
                                        :type="item.type" 
                                        :id="'drag_' + (index + 1)" :ref="'drag_' + (index + 1)"
                                        :key="index" 
                                        @click="dragClick(index)"
                                        @contextmenu.prevent.stop="item.visible = true"
                                        :style="{
                                            height: item.height + 'px',
                                            color: item.color,
                                            fontSize: item.fontSize + 'px',
                                            width: item.width + 'px',
                                            left: item.left + 'px',
                                            top: item.top + 'px',
                                            zIndex: index + 1
                                        }"
                                    >
                                        <img v-if="item.type == 'head'" src="@/assets/images/noface.png" />
                                        <div v-if="item.type == 'text'" :style="{
                                            color: item.color,
                                            fontSize: item.fontSize + 'px'
                                        }">
                                            {{ item.text }}
                                        </div>
                                        <img v-if="item.type == 'img'" :src="item.img">
                                        <img v-if="item.type == 'pro_img'" src="@/assets/logo.png">
                                        <img v-if="item.type == 'qrcode'" src="@/assets/images/qrcode.jpg">
                                        
                                        <div class="rRightDown" :ref="'rRightDown' + (index + 1)"></div>
                                        <div class="rLeftDown" :ref="'rLeftDown' + (index + 1)"></div>
                                        <div class="rRightUp" :ref="'rRightUp' + (index + 1)"></div>
                                        <div class="rLeftUp" :ref="'rLeftUp' + (index + 1)"></div>
                                        <div class="rRight" :ref="'rRight' + (index + 1)"></div>
                                        <div class="rLeft" :ref="'rLeft' + (index + 1)"></div>
                                        <div class="rUp" :ref="'rUp' + (index + 1)"></div>
                                        <div class="rDown" :ref="'rDown' + (index + 1)"></div>
                                    </div>
                                </el-popover>
                            </div>
                        </div>
                        <div class="dsn-phone-bottom"></div>
                    </div>
                </div>
            </el-col>
            <el-col :xl="11" :lg="12" :md="22" :sm="22" :xs="22">
                <el-form :model="form" ref="ruleForm" label-width="100px">
                    <el-form-item label="背景图片" prop="bg">
                        <div class="pic" @click="()=>{
                            $vkPicture(function (data) {
                                $set(form, 'bg', data.urls[0])
                                $forceUpdate()
                            })
                        }">
                            <el-image style="width: 100px; height: 100px" :src="form.bg" />
                        </div>
                        <div class="vk-desc">建议尺寸：宽680像素，高1300像素</div>
                    </el-form-item>
                   
                    <el-form-item label="海报元素">
                        <el-tag type="warning" effect="dark" @click="addItem('head')">头像</el-tag>
                        <el-tag type="warning" effect="dark" @click="addItem('text')">文字</el-tag>
                        <el-tag type="warning" effect="dark" @click="addItem('img')">图片</el-tag>
                        <el-tag type="warning" effect="dark" @click="addItem('pro_img')">商品主图</el-tag>
                    </el-form-item>

                    <el-form-item label="二维码">
                        <el-tag type="warning" effect="dark" @click="addItem('qrcode')">二维码元素</el-tag>
                    </el-form-item>

                    <template v-if="items[index]">
                        <template v-if="items[index].type == 'text'">
                            <el-form-item label="文本内容">
                                <el-input v-model="items[index].text" />
                                <div class="vk-desc">[昵称]、[姓名]、[手机号]、[商城名称]、[商品名称]、[商品销售价]、[商品市场价]会自动替换为当前用户的昵称、姓名、手机号等信息</div>
                            </el-form-item>
                         
                            <el-form-item label="文本颜色">
                                <el-input v-model="items[index].color" />
                                <el-color-picker :predefine="['#000000']" v-model="items[index].color"></el-color-picker>
                            </el-form-item>
                            <el-form-item label="文本大小">
                                <el-input type="number" v-model="items[index].fontSize">
                                    <template slot="append">px</template>
                                </el-input>
                            </el-form-item>
                        </template>
                        <template v-if="items[index].type == 'img'">
                            <el-form-item label="选择图片">
                                <div class="pic" @click="()=>{
                                    $vkPicture(function (data) {
                                        $set(items[index], 'img', data.urls[0])
                                        $forceUpdate()
                                    })
                                }">
                                    <el-image style="width: 100px; height: 100px" :src="items[index].img" />
                                </div>
                            </el-form-item>
                        </template>
                    </template>
                    <el-form-item>
                        <el-button type="primary" v-throttle="2000" @click="submit">保 存</el-button>
                    </el-form-item>
                </el-form>
            </el-col>
       </el-row>
    </div>
</template>

<script>
import designer from "@/utils/designer"
import { save, get } from "@/api/settings";

export default {
    data() {
        return {
            items: [
                {
                    height: 99,
                    width: 99,
                    left: 225,
                    top: 444,
                    type: "qrcode",
                },
                {
                    height: 57,
                    width: 57,
                    left: 21,
                    top: 448,
                    type: "head",
                },
                {
                    color: "#333333",
                    text: "[昵称]",
                    fontSize: 16,
                    height: 23,
                    width: 73,
                    left: 89,
                    top: 456,
                    type: "text",
                },
                {
                    color: "#B6B6B6",
                    text: "推荐给你一个宝贝",
                    fontSize: 12,
                    height: 17,
                    width: 99,
                    left: 88,
                    top: 488,
                    type: "text",
                },
                {
                    color: "#FD0000",
                    text: "￥[商品销售价]",
                    fontSize: 20,
                    height: 31,
                    width: 136,
                    left: 21,
                    top: 515,
                    type: "text",
                },
                {
                    color: "#BBBBBB",
                    text: "原价:￥[商品市场价]",
                    fontSize: 14,
                    height: 19,
                    width: 128,
                    left: 158,
                    top: 524,
                    type: "text",
                },
                {
                    height: 302,
                    width: 302,
                    left: 20,
                    top: 65,
                    type: "pro_img",
                },
                {
                    color: "#000000",
                    text: "[商品名称]",
                    fontSize: 16,
                    height: 42,
                    width: 302,
                    left: 20,
                    top: 386,
                    type: "text",
                },
            ],
            form: {},
            index: null,
        };
    },
    
    created(){
        get("poster", "product").then(res=>{
            if(res.data){
                this.items = res.data
            }
            for (let index = 0; index < this.items.length; index++) {
                this.createDom(index + 1, this.items[index].type)
            }
        })
    },
    methods: {
        dragClick(index){
            this.index = index
        },
        addItem(type) {
            const newItem = {
                type: type,
                text: "SG网络",
                color: "000000",
                fontSize: "16",
            };
            this.items.push(newItem);

            const index = this.items.length;
            
            this.createDom(index, type)

        },
        createDom(index, type){
            this.$nextTick(function(){
                let obj = this.$refs['drag_' + index]
                const rs = new designer.Resize(obj, { Max: true, mxContainer: "poster" });
                rs.Set(this.$refs['rRightDown' + index], "right-down");
                rs.Set(this.$refs['rLeftDown' + index], "left-down");
                rs.Set(this.$refs['rRightUp' + index], "right-up");
                rs.Set(this.$refs['rLeftUp' + index], "left-up");
                rs.Set(this.$refs['rRight' + index], "right");
                rs.Set(this.$refs['rLeft' + index], "left");
                rs.Set(this.$refs['rUp' + index], "up");
                rs.Set(this.$refs['rDown' + index], "down"); 
                rs.Scale = false;

                if(type=='head' || type=='qrcode'){
                    rs.Scale = true;
                }
                new designer.Drag(obj, { Limit: true, mxContainer: "poster" });
                
            })
            this.index = (index - 1)
        },
        submit(){
            for (let index = 0; index < this.items.length; index++) {
                const element = this.items[index]
                
                let dom = window.getComputedStyle(this.$refs[`drag_${index + 1}`][0]);
                element.left = dom.left
                element.top = dom.top;
                element.width = dom.width;
                element.height = dom.height;
            }
            save({
                name: "poster",
                key: "product",
                data: this.items
            }).then(res=>{
                if(res.code == 200){
                    this.$message({
                        message: "操作成功",
                        type: "success"
                    })
                }
            })
        }
    }
};
</script>
<style scoped lang="scss">

</style>