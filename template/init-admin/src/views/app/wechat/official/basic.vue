<template>
    <div class="app-container">
        <el-tabs v-model="activeName" @tab-click="handleClick">
            <el-tab-pane label="基本配置" name="basic">
                <basic />
            </el-tab-pane>
            <el-tab-pane label="消息推送配置" name="msgpush">
                <msgpush />
            </el-tab-pane>
            <el-tab-pane label="底部菜单" name="menus">
                <menus />
            </el-tab-pane>
            <el-tab-pane label="上传校验文件" name="file">
                <file />
            </el-tab-pane>
        </el-tabs>
    </div>
</template>
<script>
import basic from "./basicComponents/basic"
import msgpush from "./basicComponents/msgpush"
import menus from "./basicComponents/menus"
import file from "./basicComponents/file"

export default {
    components:{basic, msgpush, menus, file},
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