<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <el-form-item class="vk-flex center space-between" label="图片高度">
                        <el-slider size="small" input-size="mini" v-model="model.height" :max="800" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="选择图片">
                        <div class="pic">
                            <el-image style="width: 80px; height: 80px"
                                @click="selectImage"
                                :src="model.src">
                            </el-image>
                        </div>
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
    methods: {
        selectImage() {
            let _this = this
            _this.$vkPicture(function(data) {
                _this.model.src = data.urls[0]
                _this.$forceUpdate()
            })
        }
    },
}
</script>
  
<style scoped lang="scss">
@import "@/styles/diy.scss";

</style>
  