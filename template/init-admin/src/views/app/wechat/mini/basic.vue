<template>
    <div class="app-container">
        <el-tabs v-model="activeName" @tab-click="handleClick">
            <el-tab-pane label="基本配置" name="basic">
                <basic />
            </el-tab-pane>
            <el-tab-pane label="消息推送配置" name="msgpush">
                <msgpush />
            </el-tab-pane>
        </el-tabs>
    </div>
</template>
<script>
import basic from "./basicComponents/basic"
import msgpush from "./basicComponents/msgpush"

export default {
    components:{basic, msgpush},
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