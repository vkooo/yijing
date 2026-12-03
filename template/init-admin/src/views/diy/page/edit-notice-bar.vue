<template>
    <div class="diy-editor-content">
        <el-form :model="model" size="small">
            <el-tabs>
                <el-tab-pane label="内容">
                    <div v-for="(item, index) in model.textList" class="diy-group m-b-10 p-10">
                        <el-form-item class="vk-flex center space-between m-b-0" label="公告内容" >
                            <el-input v-model="item.text" />
                        </el-form-item>
                    </div>
                    <div class="diy-btn-center">
                        <el-button type="primary" icon="el-icon-plus" size="mini" @click="model.textList.push({})">添加公告</el-button>
                    </div>
                    <el-form-item class="vk-flex center space-between" label="选择图标">
                        <div class="pic" @click="selectImage">
                            <el-image style="width: 80px; height: 80px"
                                @click="selectImage"
                                :src="model.icon">
                            </el-image>
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="滚动模式">
                        <div class="vk-flex ">
                            <el-radio-group v-model="model.direction">
                                <el-radio shape="circle" label="row">横向</el-radio>
                                <el-radio shape="circle" label="column">竖向</el-radio>
                            </el-radio-group>
                        </div>
                    </el-form-item>
                    <el-form-item v-if="model.direction == 'row'" class="vk-flex center space-between" label="步进滚动">
                        <el-radio-group v-model="model.step">
                            <el-radio shape="circle" label="1">是</el-radio>
                            <el-radio shape="circle" label="2">否</el-radio>
                        </el-radio-group>
                    </el-form-item> 
                    <el-form-item class="vk-flex center space-between" label="滚动速度">
                        <el-slider size="small" input-size="mini" v-model="model.speed" show-input />
                    </el-form-item>
                    
                    <el-form-item class="vk-flex center space-between" label="跳转链接">
                        <el-input size="small" v-model="model.url" />
                    </el-form-item>
                </el-tab-pane>
                <el-tab-pane label="样式">
                    <el-form-item class="vk-flex center space-between" label="文字大小">
                        <el-slider size="small" input-size="mini" v-model="model.fontSize" show-input />
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="背景颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.bgColor" size="small" />
                            <el-color-picker v-model="model.bgColor" show-alpha />
                        </div>
                    </el-form-item>
                    <el-form-item class="vk-flex center space-between" label="文字颜色">
                        <div class="vk-flex ">
                            <el-input v-model="model.textColor" size="small" />
                            <el-color-picker v-model="model.textColor" show-alpha />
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
  