<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <el-form-item class="vk-flex center space-between" label="类型">
                        <div class="vk-flex ">
                            <el-radio-group v-model="model.type">
                                <el-radio shape="circle" label="hairline">细线</el-radio>
                                <el-radio shape="circle" label="dashed">虚线</el-radio>
                            </el-radio-group>
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="文本位置">
                        <div class="vk-flex ">
                            <el-radio-group v-model="model.textPosition">
                                <el-radio shape="circle" label="center">居中</el-radio>
                                <el-radio shape="circle" label="left">左侧</el-radio>
                                <el-radio shape="circle" label="right">右侧</el-radio>
                            </el-radio-group>
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="文本内容">
                        <el-input v-model="model.text" size="small" />
                    </el-form-item>
                    
                </el-tab-pane>
                <el-tab-pane label="样式">
                    <el-form-item class="vk-flex center space-between" label="文本大小">
                        <el-slider size="small" input-size="mini" v-model="model.textSize" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="文本颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.textColor" size="small" />
                            <el-color-picker v-model="model.textColor" show-alpha />
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="线条颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.lineColor" size="small" />
                            <el-color-picker v-model="model.lineColor" show-alpha />
                        </div>
                    </el-form-item>

                    <common-padding :show="{
                        radius: false,
                        bordertTopRadius: false,
                        bordertBottomRadius: false,
                    }" ref="commonPaddingRef"  />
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
  