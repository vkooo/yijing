<template>
    <div>
        <el-form-item class="vk-flex center space-between" 
            v-if="show.paddingTop !== false"
            label="上边距">
            <el-slider size="small" input-size="mini" v-model="model.paddingTop" show-input />
        </el-form-item>
        <el-form-item class="vk-flex center space-between" 
            v-if="show.paddingBottom !== false"
            label="下边距">
            <el-slider size="small" input-size="mini" v-model="model.paddingBottom" show-input />
        </el-form-item>
        <el-form-item class="vk-flex center space-between"
            v-if="show.paddingSide !== false"
            label="左右边距">
            <el-slider size="small" input-size="mini" v-model="model.paddingSide" show-input />
        </el-form-item>
        <el-form-item class="vk-flex center space-between"
            v-if="show.radius !== false"
            label="统一圆角">
            <el-slider size="small" input-size="mini" v-model="model.radius"
                @input="(e)=>{
                    model.bordertTopRadius = e,
                    model.bordertBottomRadius = e
                }"
                show-input />
        </el-form-item>
        <el-form-item class="vk-flex center space-between"
            v-if="show.bordertTopRadius !== false"
            label="上圆角">
            <el-slider size="small" input-size="mini" v-model="model.bordertTopRadius" show-input />
        </el-form-item>
        <el-form-item class="vk-flex center space-between"
            v-if="show.bordertBottomRadius !== false"
             label="下圆角">
            <el-slider size="small" input-size="mini" v-model="model.bordertBottomRadius" show-input />
        </el-form-item>
    </div>
</template>
  
<script>
export default {
    props: {
        show: {
            type: Object,
            default: function(){
                return {
                    paddingTop: true,
                    paddingBottom: true,
                    radius: true,
                    bordertTopRadius: true,
                    bordertBottomRadius: true,
                }
            }
        },
    },
    data() {
        return {
            model: {},
        }
    },
    // watch: {
    //     model: {
    //         handler(newVal, oldVal){
    //             this.$emit("updated", newVal)
    //         },
    //         deep: true,
    //     },
    // },
    methods: {
        setModel(model){
            this.model = model
        }
    },
}
</script>