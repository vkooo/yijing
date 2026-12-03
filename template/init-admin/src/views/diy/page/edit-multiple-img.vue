<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <el-form-item class="vk-flex center space-between" label="布局方式">
                        <el-radio-group v-model="model.layout">
                            <el-radio shape="circle" :label="2">堆积两列</el-radio>
                            <el-radio shape="circle" :label="3">堆积三列</el-radio>
                            <el-radio shape="circle" :label="4">堆积四列</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <div v-for="(item, index) in model.list" class="diy-group m-b-10 p-10">
                        <el-form-item class="vk-flex center space-between" label="选择图片">
                            <div class="pic" >
                                <el-image style="width: 80px; height: 80px"
                                    @click.native="selectImage(item)"
                                    :src="item.src">
                                </el-image>
                            </div>
                        </el-form-item>
                        <el-form-item class="vk-flex center space-between m-b-0" label="跳转链接">
                            <el-input size="small" v-model="item.url" />
                        </el-form-item>
                    </div>
                    <div class="diy-btn-center">
                        <el-button type="primary" icon="el-icon-plus" size="mini" @click="model.list.push({})">添加图片</el-button>
                    </div>
                    
                </el-tab-pane>
                <el-tab-pane label="样式">
                    <el-form-item class="vk-flex center space-between" label="背景颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.bgColor" size="small" />
                            <el-color-picker v-model="model.bgColor" show-alpha />
                        </div>
                    </el-form-item>
                    <common-padding ref="commonPaddingRef"  />
                </el-tab-pane>
            </el-tabs>
        </el-form>
    </div>
</template>
  
<script>
import { mixin } from "./mixin";
export default {
    mixins: [mixin],
    methods: {
        /**
         * 初始化事件
         */
        handleInit(){
            this.$nextTick(function(){
                this.model.list.push({
                    src: '//vk.ak7.cc/images/no-default.jpg'
                }, {
                    src: '//vk.ak7.cc/images/no-default.jpg'
                }) 
            })
        },
        selectImage(item) {
            let _this = this
            _this.$vkPicture(function(data) {
                _this.$set(item, 'src', data.urls[0])
                _this.$forceUpdate()
            })
        }
    },
}
</script>
  
<style scoped lang="scss">
@import "@/styles/diy.scss";

</style>
  