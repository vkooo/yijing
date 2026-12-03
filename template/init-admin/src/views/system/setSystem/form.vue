<template>
  <div class="app-container">

    <form-create
        v-if="FromData"
        :option="option"
        :rule="FromData.rule"
        @submit="onSubmit"
      />
      <el-skeleton v-else :rows="6" animated />
  </div>
</template>
<script>
import request from '@/utils/request'
import { configApi } from '@/api/settings/sys_config'
export default {
  data() {
    return {
      FromData: null,
      option: {
        form: {
          labelWidth: '120px'
        },
        global: {
          upload: {
            props: {
              onSuccess(rep, file) {
                if (rep.status === 200) {
                  file.url = rep.data.src
                }
              }
            }
          }
        }
      }
    }
  },
  computed: {
    pageTitle() {
      return this.FromData && this.FromData.title ? this.FromData.title : '系统配置'
    }
  },
  watch: {
    '$route.path': {
      handler: function() {
        this.setTagsViewTitle()
        this.getFrom()
      },
      immediate: false,
      deep: true
    }
  },
  mounted() {
    this.setTagsViewTitle()
    this.getFrom()
  },
  methods: {
    getFrom() {
      const currentRouteLastSegment = this.$route.path.split('/').pop()
      configApi(currentRouteLastSegment, { 'tab_id': this.$route.params.tab })
        .then(async res => {
          this.FromData = {
            ...res.data,
            rule: this.normalizeRules(res.data.rule)
          }
        })
        .catch(res => {
          this.$message.error(res.message)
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
      const fieldName = this.getRuleField(nextRule)
      const extraNodes = []

      if (nextRule.props) {
        nextRule.props = { ...nextRule.props }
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

      if (fieldName) {
        extraNodes.push(this.makeFieldNode(fieldName))
      }

      if (description) {
        extraNodes.push(this.makeDescriptionNode(description))
      }

      if (extraNodes.length) {
        nextRule.suffix = this.mergeSuffixExtra(nextRule.suffix, extraNodes)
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
    getRuleField(rule) {
      if (!rule.field || rule.type === 'hidden') {
        return ''
      }
      return String(rule.field).trim()
    },
    mergeSuffixExtra(suffix, extraNodes) {
      if (!suffix && extraNodes.length === 1) {
        return extraNodes[0]
      }

      return {
        type: 'div',
        class: 'system-config-field-extra',
        children: suffix ? [suffix, ...extraNodes] : extraNodes
      }
    },
    makeFieldNode(fieldName) {
      return {
        type: 'div',
        class: 'system-config-field-name',
        attrs: {
          title: '字段名，可复制'
        },
        children: [
          {
            type: 'span',
            class: 'system-config-field-name-label',
            children: ['field']
          },
          {
            type: 'code',
            class: 'system-config-field-name-code',
            children: [fieldName]
          }
        ]
      }
    },
    makeDescriptionNode(description) {
      return {
        type: 'div',
        class: 'system-config-field-description',
        children: [description]
      }
    },
    onSubmit(formData) {
      request[this.FromData.method.toLowerCase()](this.FromData.api, formData)
        .then(res => {
          this.$message.success(res.msg || '提交成功')
        })
        .catch(err => {
          this.$message.error(err.msg || '提交失败')
        })
    },
    setTagsViewTitle() {
      // this.$store.dispatch("tagsView/updateVisitedView", route);
    }
  }
}
</script>
<style lang="scss">
.system-config-field-description {
  display: flex;
  align-items: flex-start;
  width: 100%;
  margin-top: 8px;
  padding: 7px 10px;
  color: #6b7280;
  font-size: 12px;
  line-height: 1.6;
  background: #f8fafc;
  border-left: 3px solid #d6e4ff;
  border-radius: 4px;
}

.system-config-field-extra {
  display: block;
  width: 100%;
}

.system-config-field-name {
  display: flex;
  align-items: center;
  width: fit-content;
  max-width: 100%;
  margin-top: 8px;
  padding: 3px 8px 3px 6px;
  color: #475569;
  font-size: 12px;
  line-height: 1.5;
  background: #eef6ff;
  border: 1px solid #cfe7ff;
  border-radius: 4px;
  user-select: text;
}

.system-config-field-name-label {
  margin-right: 8px;
  padding: 0 5px;
  color: #2563eb;
  font-size: 11px;
  font-weight: 600;
  background: #fff;
  border-radius: 3px;
}

.system-config-field-name-code {
  max-width: 100%;
  overflow: hidden;
  color: #1e293b;
  font-family: Menlo, Monaco, Consolas, "Courier New", monospace;
  font-size: 12px;
  text-overflow: ellipsis;
  white-space: nowrap;
  background: transparent;
}

</style>
