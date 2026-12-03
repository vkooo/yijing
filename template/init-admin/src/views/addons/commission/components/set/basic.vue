<template>
    <div>
        <el-form :model="form" :rules="rules" ref="ruleForm" label-position="top" label-width="100px" >
            <el-form-item label="分销开启" prop="status">
                <el-switch
                    v-model="form.status"
                    active-text="开启"
                    inactive-text="关闭">
                </el-switch>
                <div class="">商城分销功能开启|关闭</div>
            </el-form-item>

            <el-form-item label="分销层级" prop="level">
                <el-radio-group v-model="form.level">
                    <el-radio :label="1">一级分销</el-radio>
                    <el-radio :label="2">二级分销</el-radio>
                    <el-radio :label="3">三级分销</el-radio>
                </el-radio-group>
                <div class="vk-desc">分销层级</div>
            </el-form-item>
            
            <el-form-item label="拉新奖励" prop="agent_reward">
                <el-input type="number" v-model="form.agent_reward" autocomplete="off" />
                <div class="vk-desc">每邀请一个新人的奖励</div>
            </el-form-item>

            <el-form-item label="每天可获取邀请奖励的次数" prop="agent_reward_day">
                <el-input type="number" v-model="form.agent_reward_day" autocomplete="off" />
                <div class="vk-desc">当天超过次数不再享有邀请奖励 0表示不限制</div>
            </el-form-item>

            <el-form-item label="可获取邀请奖励的总次数" prop="agent_reward_count">
                <el-input type="number" v-model="form.agent_reward_count" autocomplete="off" />
                <div class="vk-desc">超过总次数不再享有邀请奖励 0表示不限制</div>
            </el-form-item>
            
            <el-form-item>
                <el-button type="primary" @click="onSubmit" v-throttle="2000">提交</el-button>
                <el-button>取消</el-button>
            </el-form-item>
        </el-form>
    </div>
</template>

<script>
import { save, get } from "@/api/settings";

export default {
    data() {
        return {
            form: {},
            rules: {
               
            },
        };
    },
    created: function(){
        get("commission", "set.basic").then(res=>{
            if(res.data)
                this.form = res.data
        })
    },
    methods: {
        onSubmit(){
            this.$refs.ruleForm.validate((valid) => {
                if(valid){
                    save({
                        name: "commission",
                        key: "set.basic",
                        data: this.form
                    }).then(res=>{
                        if(res.code == 200){
                            this.$message({
                                message: "操作成功",
                                type: "success"
                            })
                        }
                    })
                }
            })
        },
        selectImage(data){
            let _this = this
            _this.$vkPicture(function(data) {
                _this.form.poster = data.urls[0]
                _this.$forceUpdate()
            })
           
        }
    }
};
</script>
<style scoped lang="scss"></style>