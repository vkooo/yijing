<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <el-form-item class="vk-flex center space-between" label="内容">
                        <vk-quill-editor v-model="model.content" @updateValue="(content)=>{
                            model.content = content
                        }"/>
                    </el-form-item>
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
  