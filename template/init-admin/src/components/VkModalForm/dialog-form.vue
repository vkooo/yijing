<template>
  <div>
    <el-dialog
      v-for="modal in modals"
      :key="modal.id"
      :visible.sync="modal.visible"
      :title="modal.title"
      append-to-body
      width="60vw"
      :before-close="(done) => confirmCancel(modal.id, done)"
      @close="close(modal.id)"
    >
      <div class="dialog-content">
        <form-create
          :rule="modal.rule"
          :option="{
            ...modal.option,
            submitBtn: false,
          }"
          @mounted="(f) => onFormMounted(modal, f)"
        />
      </div>
      <span slot="footer" class="dialog-footer">
        <el-button @click="confirmCancel(modal.id)">取 消</el-button>
        <el-button type="primary" @click="submit(modal.id)">确 定</el-button>
      </span>
    </el-dialog>
  </div>
</template>

<script>
import request from '@/utils/request'

export default {
  data() {
    return {
      modals: []
    }
  },
  methods: {
    open(config, resolve) {
      const id = Date.now()
      this.modals.push({
        id,
        visible: true,
        resolve,
        api: null,
        unwatchers: [],
        ...config,
        closing: false,
        rule: this.normalizeRules(config.rule)
      })
    },
    normalizeRules(rules) {
      if (!Array.isArray(rules)) {
        return rules
      }

      return rules.map(rule => this.normalizeRuleDescription(rule))
    },
    normalizeRuleDescription(rule) {
      if (!rule || typeof rule !== 'object') {
        return rule
      }

      const nextRule = { ...rule }
      const description = this.getRuleDescription(nextRule)

      if (nextRule.props) {
        nextRule.props = { ...nextRule.props }
        if (nextRule.props.remoteOptions) {
          nextRule.remoteOptions = nextRule.props.remoteOptions
          delete nextRule.props.remoteOptions
        }
        if (Array.isArray(nextRule.props.rules)) {
          nextRule.props.rules = this.normalizeRules(nextRule.props.rules)
        }
        delete nextRule.props.description
        delete nextRule.props.desc
        delete nextRule.props.help
      }

      if (Array.isArray(nextRule.children)) {
        nextRule.children = nextRule.children.map(child => this.normalizeRuleDescription(child))
      }

      if (Array.isArray(nextRule.control)) {
        nextRule.control = nextRule.control.map(item => ({
          ...item,
          rule: this.normalizeRules(item.rule || [])
        }))
      }

      if (description) {
        const descriptionNode = this.makeDescriptionNode(description)
        nextRule.suffix = nextRule.suffix
          ? {
            type: 'div',
            class: 'vk-modal-field-extra',
            children: [nextRule.suffix, descriptionNode]
          }
          : descriptionNode
      }

      delete nextRule.description
      delete nextRule.desc
      delete nextRule.help

      return nextRule
    },
    getRuleDescription(rule) {
      const props = rule.props || {}
      const description = [
        rule.description,
        rule.desc,
        rule.help,
        props.description,
        props.desc,
        props.help
      ].find(item => item !== undefined && item !== null && String(item).trim() !== '')

      return description === undefined ? '' : String(description).trim()
    },
    makeDescriptionNode(description) {
      return {
        type: 'div',
        class: 'vk-modal-field-description',
        children: [description]
      }
    },
    close(id) {
      const modal = this.modals.find(m => m.id === id)
      if (modal) {
        if (modal.closing) return
        modal.closing = true
        this.disposeModalWatchers(modal)
        modal.visible = false
        setTimeout(() => {
          this.modals = this.modals.filter(m => m.id !== id)
        }, 300)
      }
    },
    confirmCancel(id, done) {
      this.$confirm('是否取消？取消后当前填写内容将不会保留。', '提示', {
        confirmButtonText: '确定取消',
        cancelButtonText: '继续编辑',
        type: 'warning'
      }).then(() => {
        if (typeof done === 'function') {
          done()
          return
        }
        this.close(id)
      }).catch(() => {})
    },
    submit(id) {
      const modal = this.modals.find(m => m.id === id)
      if (modal && modal.api) {
        modal.api.submit((formData) => {
          if (typeof modal.onSubmit === 'function') {
            // 交给 modalForm.js 去处理
            modal.onSubmit(formData, modal.resolve, () => this.close(id))
          } else {
            // 默认只返回数据
            this.close(id)
          }
        }, () => {
          this.$message.warning('请检查表单必填项')
        })
      }
    },
    onFormMounted(modal, api) {
      modal.api = api
      this.setupRemoteOptionLinkage(modal)
    },
    // 通用动态 options：扫描 rule 中的 remoteOptions，并给依赖字段注入 form-create update 回调。
    setupRemoteOptionLinkage(modal) {
      if (!modal.api) {
        return
      }

      const configs = this.collectRemoteOptionRules(modal.rule)
      const triggerMap = {}
      configs.forEach(config => {
        this.getRemoteWatchFields(config).forEach(field => {
          if (!triggerMap[field]) triggerMap[field] = []
          triggerMap[field].push(config)
        })
        this.refreshRemoteOptions(modal, config, false)
      })

      Object.keys(triggerMap).forEach(field => {
        const currentRule = modal.api.getRule(field) || {}
        const oldUpdate = currentRule.update
        modal.api.updateRule(field, {
          update: (value, rule, api, meta) => {
            if (typeof oldUpdate === 'function') {
              oldUpdate(value, rule, api, meta)
            }
            // 依赖字段变化后，刷新所有依赖该字段的远程下拉。
            this.$nextTick(() => {
              triggerMap[field].forEach(config => {
                this.refreshRemoteOptions(modal, config, this.getDependsOnList(config).includes(field) && config.clearOnChange !== false)
              })
            })
          }
        })
      })
    },
    // 按 remoteOptions 请求远程数据，并写回目标 select 的 options。
    refreshRemoteOptions(modal, config, clearValue = false) {
      const api = modal.api
      if (!api || !config.field) {
        return
      }
      if (!this.isRemoteConfigActive(api, config)) {
        return
      }

      const dependsParams = this.getRemoteDependsParams(api, config)
      if (dependsParams === null) {
        api.updateRule(config.field, { options: [] })
        if (clearValue) api.setValue(config.field, '')
        api.refresh()
        return
      }

      const params = {
        ...(config.params || {}),
        ...(dependsParams || {})
      }
      request({
        url: config.url,
        method: config.method || 'get',
        params: (config.method || 'get').toLowerCase() === 'get' ? params : undefined,
        data: (config.method || 'get').toLowerCase() === 'get' ? undefined : params
      }).then(res => {
        if (res.code !== 200 || !modal.api) return
        const options = this.normalizeRemoteOptions(this.getRemoteResponseList(res, config), config)
        api.updateRule(config.field, { options })
        if (clearValue && !options.some(item => String(item.value) === String(api.getValue(config.field) || ''))) {
          api.setValue(config.field, '')
        }
        api.refresh()
      })
    },
    // 递归收集 remoteOptions，支持普通 children 和 form-create 的 control.rule。
    collectRemoteOptionRules(rules) {
      if (!Array.isArray(rules)) return []
      return rules.reduce((list, rule) => {
        if (!rule || typeof rule !== 'object') return list
        const remoteOptions = rule.remoteOptions || (rule.props && rule.props.remoteOptions)
        if (rule.field && remoteOptions) {
          list.push({
            ...remoteOptions,
            field: rule.field
          })
        }
        if (Array.isArray(rule.children)) {
          list.push(...this.collectRemoteOptionRules(rule.children))
        }
        const controlRules = Array.isArray(rule.control)
          ? rule.control.reduce((list, item) => list.concat(item.rule || []), [])
          : []
        if (controlRules.length) {
          list.push(...this.collectRemoteOptionRules(controlRules))
        }
        return list
      }, [])
    },
    // 需要监听的字段 = dependsOn 依赖字段 + activeWhen 激活条件字段。
    getRemoteWatchFields(config) {
      const fields = []
      this.getDependsOnList(config).forEach(field => fields.push(field))
      const activeWhen = Array.isArray(config.activeWhen) ? config.activeWhen : (config.activeWhen ? [config.activeWhen] : [])
      activeWhen.forEach(item => {
        if (item && item.field) fields.push(item.field)
      })
      return [...new Set(fields)]
    },
    // activeWhen 不满足时不请求，比如“字段来源=资产数量”才加载资产类型。
    isRemoteConfigActive(api, config) {
      const activeWhen = Array.isArray(config.activeWhen) ? config.activeWhen : (config.activeWhen ? [config.activeWhen] : [])
      return activeWhen.every(item => {
        if (!item || !item.field) return true
        const value = api.getValue(item.field)
        const expected = Array.isArray(item.value) ? item.value : [item.value]
        return expected.map(String).includes(String(value))
      })
    },
    // dependsOn 可写字符串，也可写数组。
    getDependsOnList(config) {
      if (!config.dependsOn) return []
      return Array.isArray(config.dependsOn) ? config.dependsOn : [config.dependsOn]
    },
    // 将依赖字段当前值组装成接口参数；任一必要依赖为空时返回 null。
    getRemoteDependsParams(api, config) {
      const dependsOnList = this.getDependsOnList(config)
      if (!dependsOnList.length) return {}

      const params = {}
      for (const field of dependsOnList) {
        const value = api.getValue(field)
        if (this.isEmptyDependsValue(field, value)) {
          return null
        }
        params[this.getDependsParamName(config, field)] = this.mapDependsValue(config, field, value)
      }
      return params
    },
    // dependsParam 可把表单字段名映射成接口参数名，例如 { game_id: 'gameId' }。
    getDependsParamName(config, field) {
      if (config.dependsParam && typeof config.dependsParam === 'object') {
        return config.dependsParam[field] || field
      }
      if (typeof config.dependsParam === 'string' && this.getDependsOnList(config).length === 1) {
        return config.dependsParam
      }
      return field
    },
    // dependsValueMap 可把表单值转换成接口需要的值，例如 scene: 1 -> rent。
    mapDependsValue(config, field, value) {
      const valueMap = config.dependsValueMap || config.valueMap || {}
      const fieldMap = valueMap[field] || null
      if (!fieldMap || typeof fieldMap !== 'object') return value
      return Object.prototype.hasOwnProperty.call(fieldMap, value) ? fieldMap[value] : value
    },
    // 默认空值判断；game_id=0 也视为未选择，避免请求全量数据。
    isEmptyDependsValue(field, value) {
      if (value === undefined || value === null || value === '') return true
      if (field === 'game_id' && Number(value) <= 0) return true
      return false
    },
    // 默认读取 res.data；分页接口可配置 dataPath: 'data.list'。
    getRemoteResponseList(res, config) {
      if (config.dataPath === 'data.list') return (res.data && res.data.list) || []
      return Array.isArray(res.data) ? res.data : []
    },
    // 将接口返回列表转成 form-create select 需要的 { label, value }。
    normalizeRemoteOptions(list, config) {
      const valueField = config.valueField || 'id'
      const labelField = config.labelField || 'name'
      const labelFields = Array.isArray(config.labelFields) ? config.labelFields : []
      const labelSeparator = config.labelSeparator || ' - '
      const options = (Array.isArray(list) ? list : []).map(item => ({
        label: labelFields.length
          ? labelFields.map(field => item[field]).filter(value => value !== undefined && value !== null && value !== '').join(labelSeparator)
          : item[labelField],
        value: item[valueField]
      }))
      return [
        ...(Array.isArray(config.prependOptions) ? config.prependOptions : []),
        ...options
      ]
    },
    disposeModalWatchers(modal) {
      if (!Array.isArray(modal.unwatchers)) return
      modal.unwatchers.forEach(unwatch => {
        if (typeof unwatch === 'function') unwatch()
      })
      modal.unwatchers = []
    }
  }
}
</script>

<style scoped>
.modal-form {
  min-width: 500px;
}

.dialog-content ::v-deep .vk-modal-field-description {
  display: block;
  width: 100%;
  margin-top: 6px;
  color: #909399;
  font-size: 12px;
  line-height: 1.5;
}

.dialog-content ::v-deep .vk-modal-field-extra {
  display: block;
  width: 100%;
}
</style>
