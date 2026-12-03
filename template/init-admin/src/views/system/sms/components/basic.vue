<template>
    <div class="sms-basic-page">
        <el-form :model="form" :rules="rules" ref="ruleForm" label-position="top">
            <div class="hero-panel">
                <div>
                    <div class="hero-title">短信服务配置</div>
                    <div class="hero-desc">选择当前发送通道，并统一管理验证码有效期、发送上限和校验锁定策略。</div>
                </div>
                <el-tag type="success" effect="dark">当前启用：{{ currentProvider.name }}</el-tag>
            </div>

            <el-form-item prop="type" class="provider-form-item">
                <div class="provider-grid">
                    <div
                        class="provider-card"
                        :class="{ active: form.type === item.value }"
                        v-for="item in providers"
                        :key="item.value"
                        @click="form.type = item.value"
                    >
                        <div class="provider-card-head">
                            <div class="provider-logo">{{ item.logo }}</div>
                            <div class="provider-check" v-if="form.type === item.value">
                                <i class="el-icon-check"></i>
                            </div>
                        </div>
                        <div class="provider-name">{{ item.name }}</div>
                        <div class="provider-desc">{{ item.desc }}</div>
                    </div>
                </div>
            </el-form-item>

            <el-alert
                class="provider-alert"
                type="info"
                :closable="false"
                show-icon
                :title="providerTip"
            ></el-alert>

            <div class="section-title">验证码策略</div>

            <div class="setting-grid">
                <el-form-item class="setting-card" prop="expire">
                    <div class="setting-label">验证码有效期</div>
                    <div class="setting-desc">用于验证码缓存；会自动填入 time、minute、minutes、expire、valid_time。腾讯云 1,2 这类位置变量会把第 2 位作为有效期。</div>
                    <el-input type="number" v-model="form.expire" placeholder="默认 5">
                        <template slot="append">分钟</template>
                    </el-input>
                </el-form-item>

                <el-form-item class="setting-card" prop="maxTheDayNum">
                    <div class="setting-label">手机号日上限</div>
                    <div class="setting-desc">同一个手机号当天最多发送验证码短信数量。</div>
                    <el-input type="number" v-model="form.maxTheDayNum" placeholder="默认 10">
                        <template slot="append">条</template>
                    </el-input>
                </el-form-item>

                <el-form-item class="setting-card" prop="maxIpNum">
                    <div class="setting-label">IP 日上限</div>
                    <div class="setting-desc">同一个 IP 当天最多发送验证码短信数量。</div>
                    <el-input type="number" v-model="form.maxIpNum" placeholder="默认 10">
                        <template slot="append">条</template>
                    </el-input>
                </el-form-item>

                <el-form-item class="setting-card" prop="maxAttempts">
                    <div class="setting-label">最大验证次数</div>
                    <div class="setting-desc">验证码输错达到次数后进入锁定状态。</div>
                    <el-input type="number" v-model="form.maxAttempts" placeholder="默认 5">
                        <template slot="append">次</template>
                    </el-input>
                </el-form-item>

                <el-form-item class="setting-card" prop="lockMinute">
                    <div class="setting-label">锁定时间</div>
                    <div class="setting-desc">超过最大验证次数后的锁定时长。</div>
                    <el-input type="number" v-model="form.lockMinute" placeholder="默认 30">
                        <template slot="append">分钟</template>
                    </el-input>
                </el-form-item>
            </div>

            <div class="submit-bar">
                <el-popconfirm title="确定保存设置吗？" @confirm="onSubmit">
                    <el-button slot="reference" type="primary" v-throttle="2000">保存配置</el-button>
                </el-popconfirm>
            </div>
        </el-form>
    </div>
</template>

<script>
import { save, get } from "@/api/settings";

const defaultForm = {
    type: "aliyun",
    expire: 5,
    maxTheDayNum: 10,
    maxIpNum: 10,
    maxAttempts: 5,
    lockMinute: 30,
}

export default {
    data() {
        return {
            form: { ...defaultForm },
            providers: [
                {
                    name: "阿里云",
                    value: "aliyun",
                    logo: "阿",
                    desc: "适合使用阿里云短信模板与签名。",
                },
                {
                    name: "腾讯云",
                    value: "tencent",
                    logo: "腾",
                    desc: "适合使用腾讯云短信模板 ID。",
                },
                {
                    name: "飞鸽",
                    value: "feige",
                    logo: "飞",
                    desc: "适合使用飞鸽短信通道。",
                },
            ],
            rules: {
                type: [
                    { required: true, message: "请选择短信服务商", trigger: "change" }
                ],
                expire: [
                    { required: true, message: "请填写验证码有效期", trigger: "blur" }
                ],
                maxTheDayNum: [
                    { required: true, message: "请填写手机号日上限", trigger: "blur" }
                ],
                maxIpNum: [
                    { required: true, message: "请填写IP日上限", trigger: "blur" }
                ],
                maxAttempts: [
                    { required: true, message: "请填写最大验证次数", trigger: "blur" }
                ],
                lockMinute: [
                    { required: true, message: "请填写锁定时间", trigger: "blur" }
                ],
            },
        };
    },
    computed: {
        currentProvider() {
            return this.providers.find(item => item.value === this.form.type) || this.providers[0]
        },
        providerTip() {
            const map = {
                aliyun: "当前启用阿里云，请确认“阿里云”页签里的签名和模板配置完整。",
                tencent: "当前启用腾讯云，请确认“腾讯云”页签里的应用、签名、区域和模板配置完整。",
                feige: "当前启用飞鸽，请确认“飞鸽”页签里的 apikey、secret 和签名配置完整。",
            }
            return map[this.form.type] || "请选择短信服务商。"
        },
    },
    created(){
        get("sms", "basic").then(res=>{
            if(res.code == 200 && res.data){
                this.form = {
                    ...defaultForm,
                    ...res.data,
                    type: res.data.type || defaultForm.type,
                }
            }
        })
    },
    methods: {
        onSubmit() {
            this.$refs.ruleForm.validate((valid) => {
                if(!valid) return
                save({
                    name: "sms",
                    key: "basic",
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
    }
};
</script>

<style scoped lang="scss">
.sms-basic-page {
    max-width: 1080px;
}

.hero-panel {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 24px;
    border-radius: 8px;
    background: linear-gradient(135deg, #f5f9ff 0%, #eef6ff 55%, #f8fbff 100%);
    border: 1px solid #e2efff;
}

.hero-title {
    font-size: 20px;
    font-weight: 700;
    color: #1f2d3d;
}

.hero-desc {
    margin-top: 8px;
    font-size: 13px;
    color: #6b778c;
}

.provider-form-item {
    margin-top: 20px;
    margin-bottom: 14px;
}

.provider-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    max-width: 780px;
}

.provider-card {
    padding: 12px 14px;
    border: 1px solid #e5e9f2;
    border-radius: 8px;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.2s ease;
}

.provider-card:hover {
    border-color: #8cc5ff;
    box-shadow: 0 8px 24px rgba(64, 158, 255, 0.08);
}

.provider-card.active {
    border-color: #409eff;
    background: #f4f9ff;
    box-shadow: 0 10px 28px rgba(64, 158, 255, 0.12);
}

.provider-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.provider-logo {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ecf5ff;
    color: #409eff;
    font-weight: 700;
    font-size: 15px;
}

.provider-check {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #409eff;
    color: #ffffff;
}

.provider-name {
    margin-top: 10px;
    font-size: 15px;
    font-weight: 700;
    color: #1f2d3d;
}

.provider-desc {
    margin-top: 5px;
    min-height: 18px;
    font-size: 12px;
    line-height: 1.4;
    color: #7a869a;
}

.provider-alert {
    margin: 4px 0 22px;
}

.section-title {
    margin-bottom: 14px;
    font-size: 16px;
    font-weight: 700;
    color: #1f2d3d;
}

.setting-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.setting-card {
    margin-bottom: 0;
    padding: 18px;
    border: 1px solid #e8edf5;
    border-radius: 8px;
    background: #ffffff;
}

.setting-card ::v-deep .el-form-item__content {
    line-height: normal;
}

.setting-label {
    font-size: 15px;
    font-weight: 700;
    color: #1f2d3d;
}

.setting-desc {
    min-height: 36px;
    margin: 8px 0 12px;
    font-size: 13px;
    line-height: 1.4;
    color: #7a869a;
}

.submit-bar {
    margin-top: 22px;
}
</style>
