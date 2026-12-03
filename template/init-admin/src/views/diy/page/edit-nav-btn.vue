<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <el-form-item class="vk-flex center space-between" label="排版模式">
                        <el-radio-group v-model="model.layout">
                            <el-radio shape="circle" label="row">横排</el-radio>
                            <el-radio shape="circle" label="column">竖排</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="选择模式">
                        <el-radio-group v-model="model.layout">
                            <el-radio shape="circle" label="row">图文导航</el-radio>
                            <el-radio shape="circle" label="column">图片导航</el-radio>
                            <el-radio shape="circle" label="column">文字导航</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="显示方式">
                        <el-radio-group v-model="model.layout">
                            <el-radio shape="circle" label="row">单行</el-radio>
                            <el-radio shape="circle" label="column">多行</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="展示风格">
                        <el-radio-group v-model="model.layout">
                            <el-radio shape="circle" label="row">固定显示</el-radio>
                            <el-radio shape="circle" label="column">分页滑动</el-radio>
                        </el-radio-group>
                    </el-form-item> 
                    <el-form-item class="vk-flex center space-between" label="每行数量">
                        <el-radio-group v-model="model.layout">
                            <el-radio shape="circle" label="row">3个</el-radio>
                            <el-radio shape="circle" label="column">4个</el-radio>
                            <el-radio shape="circle" label="column">5个</el-radio>
                        </el-radio-group>
                    </el-form-item> 
                    <el-divider content-position="center">导航设置</el-divider>
                    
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
}
</script>
  
<style scoped lang="scss">
@import "@/styles/diy.scss";

</style>
  