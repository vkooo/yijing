<template>
    <div>
        <el-form :model="form" :rules="rules" ref="ruleForm" label-width="120px">
            <el-form-item label="自动取消订单" prop="auto_close_minute">
                <el-input class="selWidth" v-model="form.auto_close_minute" type="number" autocomplete="off">
                    <template slot="prepend">创建订单</template>
                    <template slot="append">分钟内未付款，自动取消订单</template>
                </el-input>
                <div class="vk-desc">下单后多久不支付自动关闭订单，释放占用的库存，0为不取消</div>
            </el-form-item>

            <el-form-item label="自动确认收货" prop="auto_finish_day">
                <el-input class="selWidth" v-model="form.auto_finish_day" type="number" min="0" max="30" autocomplete="off">
                    <template slot="prepend">发货后</template>
                    <template slot="append">天，自动确认收货</template>
                </el-input>
                <div class="vk-desc">发货后多少天用户未确认收货自动完成收货，0为不确定自动收货</div>
            </el-form-item>

            <el-form-item label="确认收货后售后" prop="refund_after_finish_day">
                <el-input class="selWidth" v-model="form.refund_after_finish_day" type="number" min="0" max="30" autocomplete="off">
                    <template slot="prepend">确认收货 </template>
                    <template slot="append">天内，可申请售后</template>
                </el-input>
                <div class="vk-desc">确定发货后多少天用户可申请售后，0为不可申请售后</div>
            </el-form-item>


            <el-form-item label="退款图片" prop="refund_after_finish">
                <el-radio-group v-model="form.refund_after_finish">
                    <el-radio :label="1">必填</el-radio>
                    <el-radio :label="2">选填</el-radio>
                </el-radio-group>
                <div class="vk-desc">退款申请是否上传图片</div>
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
            rules: {},
        };
    },
    created(){
        get("vkorder", "setting").then(res=>{
            if(res.code == 200 && res.data){
                this.form = res.data
            }
        })
    },
    methods: {
        onSubmit() {
            this.$refs.ruleForm.validate((valid) => {
                save({
                    name: "vkorder",
                    key: "setting",
                    data: this.form
                }).then(res=>{
                    if(res.code == 200){
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                        this.$store.dispatch('website/init');
                    }
                })
            })
        },
        selectImage(type){
            let _this = this
            _this.$vkPicture(function(data) {
                _this.form[type] = data.urls[0]
                _this.$forceUpdate()
            })
        }
    }
};
</script>