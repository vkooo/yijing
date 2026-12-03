<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <el-form-item class="vk-flex center space-between" label="标题名称">
                        <el-input v-model="model.text" size="small" maxlength="15" show-word-limit />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="对齐方式">
                        <el-radio-group v-model="model.align">
                            <el-radio shape="circle" label="center">居中</el-radio>
                            <el-radio shape="circle" label="left">居左</el-radio>
                            <el-radio shape="circle" label="right">居右</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="跳转链接">
                        <el-input size="small" v-model="model.url" />
                    </el-form-item>
                </el-tab-pane>
                <el-tab-pane label="样式">
                    <el-form-item class="vk-flex center space-between" label="文字粗细">
                        <el-radio-group v-model="model.fontWeight">
                            <el-radio shape="circle" label="normal">常规</el-radio>
                            <el-radio shape="circle" label="bold">加粗</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="字体大小">
                        <el-slider size="small" input-size="mini" v-model="model.fontSize" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="字体颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.textColor" size="small" />
                            <el-color-picker v-model="model.textColor" show-alpha />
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
}
</script>
  
<style scoped lang="scss">
@import "@/styles/diy.scss";

</style>
  