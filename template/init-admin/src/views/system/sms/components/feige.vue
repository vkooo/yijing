<template>
    <div class="sms-provider-page feige-page">
        <el-form :model="form" :rules="rules" ref="ruleForm" label-position="top">
            <div class="provider-hero">
                <div>
                    <div class="provider-title">飞鸽短信</div>
                    <div class="provider-desc">配置飞鸽短信接口密钥、签名和业务模板。</div>
                </div>
                <div class="hero-actions">
                    <a class="console-link" href="https://m.feige.cn" target="_blank" rel="noopener noreferrer">
                        <el-button type="primary" icon="el-icon-position">进入飞鸽平台</el-button>
                    </a>
                    <el-button
                        icon="el-icon-copy-document"
                        v-clipboard:copy="'https://m.feige.cn'"
                        v-clipboard:success="firstCopySuccess"
                        v-clipboard:error="firstCopyError"
                    >复制地址</el-button>
                </div>
            </div>

            <div class="config-panel">
                <div class="section-head">
                    <div class="section-title-wrap">
                        <div class="section-icon"><i class="el-icon-key"></i></div>
                        <div>
                            <div class="section-title">接口配置</div>
                            <div class="section-desc">请填写飞鸽平台提供的 APIKey、Secret 和审核通过的短信签名。</div>
                        </div>
                    </div>
                    <el-tag size="small" type="warning" effect="plain">敏感信息</el-tag>
                </div>

                <el-row :gutter="18">
                    <el-col :xs="24" :sm="8">
                        <el-form-item label="APIKey" prop="apikey">
                            <el-input v-model="form.apikey" autocomplete="off" placeholder="请输入飞鸽 APIKey"></el-input>
                            <div class="field-tip">飞鸽平台分配的接口 APIKey。</div>
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="8">
                        <el-form-item label="Secret" prop="secret">
                            <el-input
                                v-model="form.secret"
                                autocomplete="new-password"
                                placeholder="请输入飞鸽 Secret"
                                show-password
                            ></el-input>
                            <div class="field-tip">接口密钥属于敏感信息，请妥善保管。</div>
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="8">
                        <el-form-item label="短信签名 ID" prop="sign">
                            <el-input v-model="form.sign" autocomplete="off" placeholder="请输入飞鸽短信签名 ID"></el-input>
                            <div class="field-tip">填写平台审核通过的签名 ID。</div>
                        </el-form-item>
                    </el-col>
                </el-row>
            </div>

            <div class="config-panel template-panel">
                <div class="section-head template-section-head">
                    <div class="section-title-wrap">
                        <div class="section-icon"><i class="el-icon-tickets"></i></div>
                        <div>
                            <div class="section-title">短信模板</div>
                            <div class="section-desc">业务 key 用于代码匹配飞鸽平台的模板 ID。</div>
                        </div>
                    </div>
                    <div class="template-actions">
                        <el-tag size="small" type="info" effect="plain">{{ form.template.length }} 个模板</el-tag>
                        <el-button size="small" type="primary" icon="el-icon-plus" @click="addTemplate">添加模板</el-button>
                    </div>
                </div>

                <div class="template-list">
                    <el-card
                        v-for="(item, index) in form.template"
                        :key="index"
                        class="template-card"
                        shadow="never"
                    >
                        <div slot="header" class="template-header">
                            <div class="template-meta">
                                <span class="template-index">{{ index + 1 }}</span>
                                <span class="template-title">短信模板</span>
                            </div>
                            <el-button type="text" class="danger-text" icon="el-icon-delete" @click.prevent="removeTemplate(index)">删除</el-button>
                        </div>

                        <el-row :gutter="18">
                            <el-col :xs="24" :sm="12">
                                <el-form-item
                                    label="业务场景"
                                    :prop="'template.' + index + '.key'"
                                    :rules="{ required: true, message: '业务场景不能为空', trigger: 'blur' }"
                                >
                                    <el-input v-model="item.key" placeholder="如 login、modify_mobile、reset_password"></el-input>
                                    <div class="field-tip">发送短信时使用这个 key 匹配模板。</div>
                                </el-form-item>
                            </el-col>
                            <el-col :xs="24" :sm="12">
                                <el-form-item
                                    label="模板 ID"
                                    :prop="'template.' + index + '.value'"
                                    :rules="{ required: true, message: '模板ID不能为空', trigger: 'blur' }"
                                >
                                    <el-input v-model="item.value" placeholder="请输入飞鸽平台模板 ID"></el-input>
                                    <div class="field-tip">填写飞鸽平台审核通过的模板 ID。</div>
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <div class="template-footer">
                            <span class="footer-label">发送 key</span>
                            <span class="template-key">{{ item.key || '未填写' }}</span>
                            <span class="footer-divider"></span>
                            <span class="footer-label">模板 ID</span>
                            <span>{{ item.value || '未填写' }}</span>
                        </div>
                    </el-card>

                    <div v-if="!form.template.length" class="template-empty">
                        <div class="empty-icon"><i class="el-icon-message"></i></div>
                        <div class="empty-title">还没有短信模板</div>
                        <div class="empty-desc">添加业务 key 和飞鸽模板 ID 后即可调用。</div>
                        <el-button size="small" type="primary" plain icon="el-icon-plus" @click="addTemplate">添加模板</el-button>
                    </div>
                </div>
            </div>

            <div class="submit-bar">
                <div class="submit-tip"><i class="el-icon-info"></i> 保存后立即用于飞鸽短信发送</div>
                <el-popconfirm title="确定保存飞鸽短信配置吗？" @confirm="onSubmit">
                    <el-button slot="reference" type="primary" icon="el-icon-check" v-throttle="2000">保存配置</el-button>
                </el-popconfirm>
            </div>
        </el-form>
    </div>
</template>

<script>
import { save, get } from "@/api/settings";

export default {
    data() {
        return {
            form: {
                apikey: "",
                secret: "",
                sign: "",
                template: []
            },
            rules: {
                apikey: [
                    { required: true, message: "APIKey不能为空", trigger: "blur" }
                ],
                secret: [
                    { required: true, message: "Secret不能为空", trigger: "blur" }
                ],
                sign: [
                    { required: true, message: "短信签名ID不能为空", trigger: "blur" }
                ]
            },
        };
    },
    created(){
        get("sms", "feige").then(res=>{
            if(res.code == 200 && res.data){
                this.form = this.normalizeForm(res.data)
            }
        })
    },
    methods: {
        normalizeForm(data = {}) {
            const template = Array.isArray(data.template) ? data.template : []
            return {
                ...data,
                apikey: data.apikey || "",
                secret: data.secret || "",
                sign: data.sign || "",
                template: template.map(item => ({
                    ...item,
                    key: item.key || "",
                    value: item.value || item.code || item.template_id || "",
                }))
            }
        },
        addTemplate() {
            this.form.template.push({
                key: "",
                value: "",
            })
        },
        removeTemplate(index) {
            this.form.template.splice(index, 1)
        },
        firstCopySuccess(e) {
            console.log("copy arguments e:", e);
            this.$message({
                message: "复制成功！",
                type: "success"
            })
        },
        firstCopyError(e) {
            console.log("copy arguments e:", e);
            this.$message({
                message: "复制失败！",
                type: "error"
            })
        },
        onSubmit() {
            this.$refs.ruleForm.validate((valid) => {
                if(valid){
                    save({
                        name: "sms",
                        key: "feige",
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
                }
            })
        },
    }
};
</script>

<style scoped lang="scss">
@use "./sms-provider";
</style>
