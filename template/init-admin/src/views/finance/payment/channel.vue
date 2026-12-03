<template>
  <div class="app-container">
    <el-form inline :model="query" v-if="showSearch">
      <el-form-item label="通道名称"><el-input v-model="query.name" clearable /></el-form-item>
      <el-form-item label="支付类型">
        <el-select v-model="query.provider" clearable>
          <el-option label="支付宝" value="alipay" />
          <el-option label="微信支付" value="wxpay" />
        </el-select>
      </el-form-item>
      <el-button type="primary" icon="el-icon-search" @click="search">搜索</el-button>
      <el-button @click="reset">重置</el-button>
    </el-form>

    <el-row :gutter="10" class="m-b-8">
      <el-col :span="1.5">
        <el-button v-auth="'finance:payment:create'" type="primary" plain icon="el-icon-plus" size="mini" @click="openCreate">新增通道</el-button>
      </el-col>
      <right-toolbar :showSearch.sync="showSearch" @queryTable="getList" />
    </el-row>

    <el-table :data="list" v-fixed-scroll>
      <el-table-column label="ID" prop="id" width="70" />
      <el-table-column label="通道名称" prop="name" />
      <el-table-column label="支付类型" prop="provider_text" />
      <el-table-column label="说明" prop="description" />
      <el-table-column label="排序" prop="sort" width="80" />
      <el-table-column label="状态" width="90">
        <template slot-scope="scope"><el-tag :type="scope.row.status == 1 ? 'success' : 'info'">{{ scope.row.status_text }}</el-tag></template>
      </el-table-column>
      <el-table-column label="操作" fixed="right" width="140">
        <template slot-scope="scope">
          <el-link v-auth="'finance:payment:edit'" type="primary" :underline="false" @click="openEdit(scope.row)">编辑</el-link>
          <el-link v-auth="'finance:payment:delete'" type="danger" :underline="false" @click="remove(scope.row)">删除</el-link>
        </template>
      </el-table-column>
    </el-table>
    <Pagination :total="total" @pageChange="pageChange" />

    <el-dialog :title="form.id ? '编辑支付通道' : '新增支付通道'" :visible.sync="visible" width="720px" append-to-body>
      <el-form ref="channelForm" :model="form" :rules="rules" label-width="130px">
        <el-form-item label="通道名称" prop="name"><el-input v-model="form.name" placeholder="例如：支付宝直营一号" /></el-form-item>
        <el-form-item label="支付类型" prop="provider">
          <el-radio-group v-model="form.provider" :disabled="Boolean(form.id)" @change="resetConfig">
            <el-radio-button label="alipay">支付宝</el-radio-button>
            <el-radio-button label="wxpay">微信支付</el-radio-button>
          </el-radio-group>
        </el-form-item>
        <el-form-item label="前台说明"><el-input v-model="form.description" placeholder="例如：推荐支付宝用户使用" /></el-form-item>
        <el-form-item label="通道图标">
          <VkPicturePreview
            :maxCount="1"
            :value="form.icon"
            @change="handleIconChange"
          />
          <div class="vk-desc">建议上传正方形 PNG 图片</div>
        </el-form-item>

        <template v-if="form.provider === 'alipay'">
          <el-divider content-position="left">支付宝参数</el-divider>
          <el-form-item label="运行模式">
            <el-radio-group v-model="form.config.mode">
              <el-radio-button label="normal">正式模式</el-radio-button>
              <el-radio-button label="dev">沙箱模式</el-radio-button>
              <el-radio-button label="service">服务商模式</el-radio-button>
            </el-radio-group>
          </el-form-item>
          <el-form-item label="App ID"><el-input v-model="form.config.app_id" /></el-form-item>
          <el-form-item label="应用私钥">
            <el-radio-group v-model="privateKeyMode" size="small" @change="changePrivateKeyMode">
              <el-radio-button label="upload">上传文件</el-radio-button>
              <el-radio-button label="input">手动输入</el-radio-button>
            </el-radio-group>
            <div class="private-key-content">
              <VkUploadFile v-if="privateKeyMode === 'upload'" v-model="form.config.private_key" value-field="url" :maxCount="1" accept=".pem" />
              <el-input v-else v-model="form.config.private_key" type="textarea" :rows="5" placeholder="请输入不含头尾标记的应用私钥正文" />
            </div>
            <div class="vk-desc">支持上传 PEM 文件，也可以直接输入支付宝应用私钥正文</div>
          </el-form-item>
          <el-form-item label="签名模式"><el-radio-group v-model="form.config.sign_mode"><el-radio label="PUBLIC_KEY">公钥</el-radio><el-radio label="CERT">证书</el-radio></el-radio-group></el-form-item>
          <el-form-item label="支付宝公钥/证书">
            <VkUploadFile v-model="form.config.ali_public_key" value-field="url" :maxCount="1" accept=".crt,.cer,.pem,.txt" />
          </el-form-item>
          <el-form-item v-if="form.config.sign_mode === 'CERT'" label="应用公钥证书">
            <VkUploadFile v-model="form.config.app_cert_public_key" value-field="url" :maxCount="1" accept=".crt,.cer,.pem" />
          </el-form-item>
          <el-form-item v-if="form.config.sign_mode === 'CERT'" label="支付宝根证书">
            <VkUploadFile v-model="form.config.alipay_root_cert" value-field="url" :maxCount="1" accept=".crt,.cer,.pem" />
          </el-form-item>
        </template>
        <template v-else>
          <el-divider content-position="left">微信支付参数</el-divider>
          <el-form-item label="运行模式">
            <el-radio-group v-model="form.config.mode">
              <el-radio-button label="normal">正式模式</el-radio-button>
              <el-radio-button label="service">服务商模式</el-radio-button>
            </el-radio-group>
          </el-form-item>
          <el-form-item label="商户号"><el-input v-model="form.config.mch_id" /></el-form-item>
          <el-form-item label="API v3 密钥"><el-input v-model="form.config.mch_secret_key" show-password maxlength="32" />
            <div class="vk-desc">填写微信商户平台设置的 32 位 API v3 密钥</div>
          </el-form-item>
          <el-form-item label="公众号 AppID"><el-input v-model="form.config.mp_app_id" /></el-form-item>
          <el-form-item label="小程序 AppID"><el-input v-model="form.config.mini_app_id" /></el-form-item>
          <el-form-item label="APP AppID"><el-input v-model="form.config.app_id" /></el-form-item>
          <el-form-item label="微信公钥 ID"><el-input v-model="form.config.wechat_public_key_id" placeholder="PUB_KEY_ID_… 或平台证书序列号" /></el-form-item>
          <el-form-item label="微信公钥证书">
            <VkUploadFile v-model="form.config.wechat_public_key_path" value-field="url" :maxCount="1" accept=".pem,.crt,.cer" />
          </el-form-item>
          <template v-if="form.config.mode === 'service'">
            <el-form-item label="子商户号"><el-input v-model="form.config.sub_mch_id" /></el-form-item>
            <el-form-item label="子公众号 AppID"><el-input v-model="form.config.sub_mp_app_id" /></el-form-item>
            <el-form-item label="子小程序 AppID"><el-input v-model="form.config.sub_mini_app_id" /></el-form-item>
            <el-form-item label="子 APP AppID"><el-input v-model="form.config.sub_app_id" /></el-form-item>
          </template>
          <el-form-item label="商户证书">
            <VkUploadFile v-model="form.config.cert_client" value-field="url" :maxCount="1" accept=".pem,.crt,.cer" />
          </el-form-item>
          <el-form-item label="商户证书密钥">
            <VkUploadFile v-model="form.config.cert_key" value-field="url" :maxCount="1" accept=".pem,.key" />
          </el-form-item>
        </template>

        <el-form-item label="排序"><el-input-number v-model="form.sort" :min="0" /></el-form-item>
        <el-form-item label="状态"><el-radio-group v-model="form.status"><el-radio :label="1">启用</el-radio><el-radio :label="2">禁用</el-radio></el-radio-group></el-form-item>
      </el-form>
      <span slot="footer"><el-button @click="visible = false">取消</el-button><el-button type="primary" @click="submit">保存</el-button></span>
    </el-dialog>
  </div>
</template>

<script>
import { lists, findById, create, update, del } from '@/api/finance/payment/channel'
import { confirm } from '@/utils/message-box.js'

export default {
  data() {
    return {
      query: { name: '', provider: '', page: 1 }, list: [], total: 0, showSearch: true,
      visible: false, form: this.emptyForm(), privateKeyMode: 'upload',
      rules: { name: [{ required: true, message: '请输入通道名称' }], provider: [{ required: true, message: '请选择支付类型' }] }
    }
  },
  created() { this.getList() },
  methods: {
    emptyForm() { return { name: '', provider: 'alipay', icon: '', description: '', config: this.defaultConfig('alipay'), sort: 0, status: 1 } },
    defaultConfig(provider) { return provider === 'alipay' ? { mode: 'normal', app_id: '', private_key: '', sign_mode: 'PUBLIC_KEY', ali_public_key: '' } : { mode: 'normal', mch_id: '', mch_secret_key: '', mp_app_id: '', mini_app_id: '', app_id: '', cert_client: '', cert_key: '', wechat_public_key_id: '', wechat_public_key_path: '' } },
    resetConfig(provider) { this.form.config = this.defaultConfig(provider); this.form.icon = '' },
    handleIconChange(value) { this.$set(this.form, 'icon', value) },
    changePrivateKeyMode() { this.$set(this.form.config, 'private_key', '') },
    getList() { lists(this.query).then(res => { this.list = res.data.list; this.total = res.data.total }) },
    search() { this.query.page = 1; this.getList() },
    reset() { this.query = { name: '', provider: '', page: 1 }; this.getList() },
    pageChange(page) { this.query.page = page; this.getList() },
    openCreate() { this.form = this.emptyForm(); this.privateKeyMode = 'upload'; this.visible = true },
    openEdit(row) {
      findById(row.id).then(res => {
        this.form = res.data
        const config = this.form.config || {}
        if (this.form.provider === 'wxpay' && config.mp_app_id === undefined) {
          config.mp_app_id = config.app_id || ''
          config.app_id = config.appid || ''
          config.mini_app_id = config.miniapp_id || ''
        }
        this.form.config = { ...this.defaultConfig(this.form.provider), ...config }
        this.privateKeyMode = /\.pem$/i.test(this.form.config.private_key || '') ? 'upload' : 'input'
        this.visible = true
      })
    },
    submit() { this.$refs.channelForm.validate(valid => { if (!valid) return; const action = this.form.id ? update : create; action(this.form).then(() => { this.$message.success('保存成功'); this.visible = false; this.getList() }) }) },
    remove(row) { confirm('确定删除该支付通道？', () => del(row.id).then(() => { this.$message.success('删除成功'); this.getList() })) }
  }
}
</script>

<style scoped>
.private-key-content {
  margin-top: 12px;
}
</style>
