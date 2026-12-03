// +----------------------------------------------------------------------
// | CRMEB [ CRMEB赋能开发者，助力企业发展 ]
// +----------------------------------------------------------------------
// | Copyright (c) 2016~2023 https://www.crmeb.com All rights reserved.
// +----------------------------------------------------------------------
// | Licensed CRMEB并不是自由软件，未经许可不能去掉CRMEB相关版权
// +----------------------------------------------------------------------
// | Author: CRMEB Team <admin@crmeb.com>
// +----------------------------------------------------------------------
import Element from 'element-ui'
import VkPicture from './index.vue'
import Vue from 'vue'
import Cookies from 'js-cookie'
import { getToken } from '@/utils/auth'


Vue.use(Element, {
  size: Cookies.get('size') || 'medium', // set element-ui default size
  zIndex: 800
})
const i = {}
i.install = function(Vue, options) {
  const ToastConstructor = Vue.extend(VkPicture)
  // 生成一个该子类的实例
  const instance = new ToastConstructor()
  instance.$mount(document.createElement('div'))
  document.body.appendChild(instance.$el)
  Vue.prototype.$vkPicture = function(callback, params = {
    maxCount: 1,
    fileSize: "",
  }) {
    instance.dialogVisible = true
    instance.callback = callback
    instance.maxCount = params.maxCount || 1
    instance.fileSize = params.fileSize || ""
    instance.headers = {
        Authorization: "Bearer " + getToken()
    }
  }
}
export default i
