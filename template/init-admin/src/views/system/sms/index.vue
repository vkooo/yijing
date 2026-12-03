<template>
     <div class="app-container">
        <el-tabs v-model="activeName" @tab-click="handleClick">
            <el-tab-pane label="基本配置" name="basic">
                <basic />
            </el-tab-pane>
            <el-tab-pane label="阿里云" name="aliyun">
                <aliyun />
            </el-tab-pane>
            <el-tab-pane label="腾讯云" name="tencent">
                <tencent />
            </el-tab-pane>
            <el-tab-pane label="飞鸽" name="feige">
                <feige />
            </el-tab-pane>
        </el-tabs>
    </div>
    
</template>
<script>
import aliyun from "./components/aliyun"
import tencent from "./components/tencent"
import feige from "./components/feige"

import basic from "./components/basic"

export default {
    components:{aliyun, tencent, feige, basic},
    data() {
        return {
            activeName: 'basic'
        };
    },
    methods: {
        handleClick(tab, event) {
        }
    }
};
</script>