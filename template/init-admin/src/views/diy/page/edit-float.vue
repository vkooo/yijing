<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <el-form-item class="vk-flex center space-between" label="组件形状">
                        <el-radio-group v-model="model.shape">
                            <el-radio shape="circle" label="round">圆形</el-radio>
                            <el-radio shape="circle" label="square">方形</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="自动停靠">
                        <el-radio-group v-model="model.canDocking">
                            <el-radio shape="circle" :label="true">自动贴靠</el-radio>
                            <el-radio shape="circle" :label="false">不贴靠</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="选择图标">
                        <div class="pic" @click="selectImage">
                            <el-image style="width: 80px; height: 80px"
                                @click="selectImage"
                                :src="model.icon">
                            </el-image>
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="图标大小">
                        <el-slider size="small" input-size="mini" v-model="model.iconSize" show-input />
                    </el-form-item>
                   
                    <el-form-item class="vk-flex center space-between" label="是否拖动">
                        <el-radio-group v-model="model.disabled">
                            <el-radio shape="circle" :label="false">启用拖动</el-radio>
                            <el-radio shape="circle" :label="true">禁止拖动</el-radio>
                        </el-radio-group>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="跳转链接">
                        <el-input size="small" v-model="model.url" />
                    </el-form-item>
                </el-tab-pane>
                <el-tab-pane label="样式">
                    <el-form-item class="vk-flex center space-between" label="组件大小">
                        <el-slider size="small" input-size="mini" v-model="model.size" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="底部高度">
                        <el-slider size="small" input-size="mini" v-model="model.bottomPx" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="贴靠边距">
                        <el-slider size="small" input-size="mini" v-model="model.sidePx" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="背景颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.bgColor" size="small" />
                            <el-color-picker v-model="model.bgColor" show-alpha />
                        </div>
                    </el-form-item>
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
                _this.model.icon = data.urls[0]
                _this.$forceUpdate()
            })
        }
    },
}
</script>
  
<style scoped lang="scss">
@import "@/styles/diy.scss";

</style>
  