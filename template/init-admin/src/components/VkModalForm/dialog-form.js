import Vue from 'vue'
import request from '@/utils/request'
import ModalFormContainer from './dialog-form.vue'

let instance

function getInstance() {
  if (!instance) {
    const ModalCtor = Vue.extend(ModalFormContainer)
    instance = new ModalCtor()
    instance.$mount()
    document.body.appendChild(instance.$el)
  }
  return instance
}
export default function modalForm(formRequestPromise, config = {}) {
  return new Promise((resolve, reject) => {
    formRequestPromise.then(({ data }) => {
      getInstance().open({
        title: data.title,
        rule: data.rule,
        option: data.config,
        resolve,   // 🔥 把 resolve 存进去
        reject,
        onSubmit: (formData, modalResolve, close) => {
          request[data.method.toLowerCase()](data.api, formData)
            .then((res) => {
              Vue.prototype.$message.success(res.msg || '提交成功')
              resolve(res)          // 触发外部 then
              modalResolve(res)     // 通知组件关闭
              close()
            })
            .catch((err) => {
              Vue.prototype.$message.error(err.msg || '提交失败')
            })
        },
        onClose: () => {
          reject(new Error('用户取消'))
        }
      })
    }).catch((e) => {
      Vue.prototype.$message.error(e.msg)
      reject(e)
    })
  })
}