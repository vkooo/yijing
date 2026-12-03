<template>
    <div class="sms-provider-page aliyun-page">
        <el-form :model="form" :rules="rules" ref="ruleForm" label-position="top">
            <div class="provider-hero">
                <div>
                    <div class="provider-title">阿里云短信</div>
                    <div class="provider-desc">配置短信专用密钥、签名和业务模板。</div>
                </div>
                <div class="hero-actions">
                    <a class="console-link" href="https://dysms.console.aliyun.com/overview" target="_blank" rel="noopener noreferrer">
                        <el-button type="primary" icon="el-icon-position">进入短信控制台</el-button>
                    </a>
                    <el-button
                        icon="el-icon-copy-document"
                        v-clipboard:copy="'https://dysms.console.aliyun.com/overview'"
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
                            <div class="section-title">访问密钥</div>
                            <div class="section-desc">建议创建仅拥有短信发送权限的 RAM 用户密钥。</div>
                        </div>
                    </div>
                    <el-tag size="small" type="warning" effect="plain">敏感信息</el-tag>
                </div>

                <el-row :gutter="18">
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="AccessKey ID" prop="access_key_id">
                            <el-input v-model="form.access_key_id" autocomplete="off" prefix-icon="el-icon-user" placeholder="请输入短信专用 AccessKey ID"></el-input>
                            <div class="field-tip">不与 OSS、实名认证等其他阿里云服务共用。</div>
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="AccessKey Secret" prop="access_key_secret">
                            <el-input
                                v-model="form.access_key_secret"
                                autocomplete="new-password"
                                prefix-icon="el-icon-lock"
                                placeholder="请输入短信专用 AccessKey Secret"
                                show-password
                            ></el-input>
                            <div class="field-tip">密钥属于敏感信息，请勿通过聊天或截图泄露。</div>
                        </el-form-item>
                    </el-col>
                </el-row>

                <div class="security-note">
                    <i class="el-icon-warning-outline"></i>
                    <span>更换密钥后请及时保存；未填写新密钥时，系统会暂时兼容旧的通用云服务密钥。</span>
                </div>
            </div>

            <div class="config-panel">
                <div class="section-head">
                    <div class="section-title-wrap">
                        <div class="section-icon"><i class="el-icon-chat-dot-round"></i></div>
                        <div>
                            <div class="section-title">发送配置</div>
                            <div class="section-desc">填写阿里云审核通过的短信签名。</div>
                        </div>
                    </div>
                </div>

                <div class="single-field">
                    <el-form-item label="短信签名" prop="sign">
                        <el-input v-model="form.sign" autocomplete="off" placeholder="请输入审核通过的短信签名"></el-input>
                        <div class="field-tip">只填写签名文字，不需要输入【】符号。</div>
                    </el-form-item>
                </div>
            </div>

            <div class="config-panel template-panel">
                <div class="section-head template-section-head">
                    <div class="section-title-wrap">
                        <div class="section-icon"><i class="el-icon-tickets"></i></div>
                        <div>
                            <div class="section-title">短信模板</div>
                            <div class="section-desc">业务 key 用于代码匹配模板，变量名必须与阿里云模板保持一致。</div>
                        </div>
                    </div>
                    <div class="template-actions">
                        <el-tag size="small" type="info" effect="plain">{{ form.template.length }} 个模板</el-tag>
                        <el-button size="small" type="primary" icon="el-icon-plus" @click="addTemplate">添加模板</el-button>
                    </div>
                </div>

                <el-alert
                    class="template-alert"
                    type="info"
                    :closable="false"
                    show-icon
                    title="阿里云变量不带 ${}：例如 ${code} 填 code。粘贴模板内容后会自动识别变量。"
                ></el-alert>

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
                                <el-tag size="mini" type="info" v-if="item.remark">{{ item.remark }}</el-tag>
                                <el-tag size="mini" type="success" v-if="item.variables">{{ variableText(item) }}</el-tag>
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
                                    label="模板 CODE"
                                    :prop="'template.' + index + '.value'"
                                    :rules="{ required: true, message: '模板CODE不能为空', trigger: 'blur' }"
                                >
                                    <el-input v-model="item.value" placeholder="如 SMS_489525060"></el-input>
                                    <div class="field-tip">填写阿里云控制台审核通过的模板 CODE。</div>
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <el-row :gutter="18">
                            <el-col :xs="24" :sm="12">
                                <el-form-item label="变量名">
                                    <el-input v-model="item.variables" placeholder="如 code 或 name,password"></el-input>
                                    <div class="field-tip">多个变量使用英文逗号分隔。</div>
                                </el-form-item>
                            </el-col>
                            <el-col :xs="24" :sm="12">
                                <el-form-item label="后台备注">
                                    <el-input v-model="item.remark" placeholder="如 登录验证码、重置密码"></el-input>
                                    <div class="field-tip">只用于后台识别，不参与短信发送。</div>
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <el-form-item label="模板内容" class="content-item">
                            <el-input
                                type="textarea"
                                :rows="3"
                                v-model="item.content"
                                @input="syncVariablesFromContent(item)"
                                placeholder="可选：粘贴阿里云模板内容，例如：您的验证码是 ${code}，5 分钟内有效。"
                            ></el-input>
                            <div class="field-tip">粘贴后会自动解析 ${code}、${time} 这类变量。</div>
                        </el-form-item>

                        <div class="template-footer">
                            <span class="footer-label">发送 key</span>
                            <span class="template-key">{{ item.key || '未填写' }}</span>
                            <span class="footer-divider"></span>
                            <span class="footer-label">参数</span>
                            <span>{{ variableText(item) }}</span>
                        </div>
                    </el-card>

                    <div v-if="!form.template.length" class="template-empty">
                        <div class="empty-icon"><i class="el-icon-message"></i></div>
                        <div class="empty-title">还没有短信模板</div>
                        <div class="empty-desc">添加第一个模板后，就可以通过业务 key 调用发送。</div>
                        <el-button size="small" type="primary" plain icon="el-icon-plus" @click="addTemplate">添加模板</el-button>
                    </div>
                </div>
            </div>

            <div class="submit-bar">
                <div class="submit-tip"><i class="el-icon-info"></i> 保存后立即用于阿里云短信发送</div>
                <el-popconfirm title="确定保存阿里云短信配置吗？" @confirm="onSubmit">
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
                access_key_id: "",
                access_key_secret: "",
                sign: "",
                template: []
            },
            rules: {
                access_key_id: [
                    { required: true, message: "AccessKey ID不能为空", trigger: "blur" }
                ],
                access_key_secret: [
                    { required: true, message: "AccessKey Secret不能为空", trigger: "blur" }
                ],
                sign: [
                    { required: true, message: "短信签名不能为空", trigger: "blur" }
                ]
            },
        };
    },
    created(){
        get("sms", "aliyun").then(res=>{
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
                access_key_id: data.access_key_id || "",
                access_key_secret: data.access_key_secret || "",
                sign: data.sign || "",
                template: template.map(item => ({
                    key: item.key || "",
                    value: item.value || item.code || item.template_code || "",
                    variables: this.normalizeVariables(item.variables || item.params || this.parseVariablesFromContent(item.content)),
                    remark: item.remark || item.name || "",
                    content: item.content || "",
                }))
            }
        },
        normalizeVariables(value) {
            if (Array.isArray(value)) {
                return value.filter(Boolean).join(",")
            }
            return String(value || "")
        },
        addTemplate() {
            this.form.template.push({
                key: "",
                value: "",
                variables: "code",
                remark: "",
                content: "",
            })
        },
        removeTemplate(index) {
            this.form.template.splice(index, 1)
        },
        variableText(item) {
            const variables = this.normalizeVariables(item.variables)
            return variables || "无变量"
        },
        parseVariablesFromContent(content) {
            const matches = String(content || "").match(/\$\{[^}]+\}/g) || []
            return [...new Set(matches.map(item => item.replace(/^\$\{|\}$/g, "").trim()).filter(Boolean))]
        },
        syncVariablesFromContent(item) {
            const variables = this.parseVariablesFromContent(item.content)
            if (variables.length) {
                item.variables = variables.join(",")
            }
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
                        key: "aliyun",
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
