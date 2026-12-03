<template>
    <div class="app-container">

        <el-tabs v-model="activeName" @tab-click="handleClick">
            <el-tab-pane label="安卓" name="android">
                <android />
            </el-tab-pane>
            <el-tab-pane label="苹果" name="apple">
                <apple />
            </el-tab-pane>
        </el-tabs>
    </div>
</template>

<script>
import android from "./versionComponents/android"
import apple from "./versionComponents/apple"

export default {
    components:{android, apple},
    data() {
        return {
            activeName: 'android'
        };
    },
    methods: {
        handleClick(tab, event) {
        }
    }
};
</script>