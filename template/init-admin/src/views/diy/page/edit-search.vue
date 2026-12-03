<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <el-form-item class="vk-flex center space-between" label="搜索形状">
                        <el-radio-group v-model="model.shape">
                            <el-radio shape="circle" label="round">圆形</el-radio>
                            <el-radio shape="circle" label="square">方形</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="左侧图标">
                        <div class="pic" >
                            <el-image style="width: 80px; height: 80px"
                                @click="selectImage"
                                :src="model.searchIcon">
                            </el-image>
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="图标大小">
                        <el-slider size="small" input-size="mini" v-model="model.searchIconSize" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="占位内容">
                        <el-input size="small" v-model="model.placeholder" />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="清除控件">
                        <el-radio-group v-model="model.clearabled">
                            <el-radio shape="circle" :label="true">启用清除控件</el-radio>
                            <el-radio shape="circle" :label="false">禁用清除控件</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="右侧搜索">
                        <el-radio-group v-model="model.showAction">
                            <el-radio shape="circle" :label="true">显示</el-radio>
                            <el-radio shape="circle" :label="false">隐藏</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item v-if="model.showAction" class="vk-flex center space-between" label="右侧文字">
                        <el-input size="small" v-model="model.actionText" />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="对齐方式">
                        <el-radio-group v-model="model.align">
                            <el-radio shape="circle" label="center">居中</el-radio>
                            <el-radio shape="circle" label="left">居左</el-radio>
                            <el-radio shape="circle" label="right">居右</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="是否禁用">
                        <el-radio-group v-model="model.disabled">
                            <el-radio shape="circle" :label="false">启用输入框</el-radio>
                            <el-radio shape="circle" :label="true">禁用输入框</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="控件高度">
                        <el-slider size="small" input-size="mini" v-model="model.height" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="跳转链接">
                        <el-input size="small" v-model="model.url" />
                    </el-form-item>
                </el-tab-pane>
                <el-tab-pane label="样式">
                    <el-form-item class="vk-flex center space-between" label="字体大小">
                        <el-slider size="small" input-size="mini" v-model="model.fontSize" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="图标颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.searchIconColor" size="small" />
                            <el-color-picker v-model="model.searchIconColor" show-alpha />
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="字体颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.textColor" size="small" />
                            <el-color-picker v-model="model.textColor" show-alpha />
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="占位颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.placeholderColor" size="small" />
                            <el-color-picker v-model="model.placeholderColor" show-alpha />
                        </div>
                    </el-form-item>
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
        selectImage() {
            let _this = this
            _this.$vkPicture(function(data) {
                _this.model.searchIcon = data.urls[0]
                _this.$forceUpdate()
            })
        }
    },
}
</script>
  
<style scoped lang="scss">
@import "@/styles/diy.scss";

</style>
  