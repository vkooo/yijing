<template>
    <div class="app-container">
        <el-tabs v-model="activeName">
            <el-tab-pane label="基本设置" name="basic">
                <basic />
            </el-tab-pane>
            <el-tab-pane label="分销资格" name="relate">
                <relate />
            </el-tab-pane>
            <el-tab-pane label="结算设置" name="settlement">
                <settlement />
            </el-tab-pane>
            <el-tab-pane label="提现设置" name="withdrawal">
                <withdrawal />
            </el-tab-pane>
        </el-tabs>
        
    </div>
</template>

<script>
import basic from './components/set/basic'
import relate from './components/set/relate'
import settlement from './components/set/settlement'
import withdrawal from './components/set/withdrawal'


export default {
    components:{
        basic,
        relate,
        settlement,
        withdrawal,
    },
    data() {
        return {
            activeName: "basic",
        };
    },
    
    methods: {
    }
};
</script>
<style scoped lang="scss"></style>