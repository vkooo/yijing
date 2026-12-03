<template>
    <div class="app-container">
        <el-tabs v-model="activeName" @tab-click="handleClick">
            <el-tab-pane label="交易设置" name="basic">
                <basic />
            </el-tab-pane>
        </el-tabs>
    </div>
</template>
<script>
import basic from "./components/setting/basic"

export default {
    components:{basic},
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