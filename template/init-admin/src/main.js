import Vue from 'vue'
import Cookies from 'js-cookie'

import 'normalize.css/normalize.css' // A modern alternative to CSS resets

import RightToolbar from "@/components/RightToolbar"
import Pagination from "@/components/Pagination"

import vkMemberTable from "@/components/Member/vkListsTable";
import vkSelectMember from "@/components/Member/vkSelectMember";
import VkQuillEditor from "@/components/VkQuillEditor";

import FormCreate from "@form-create/element-ui";

import VkPicture from "@/components/VkPicture"
import VkPicturePreview from "@/components/VkPicture/preview";
import VkUploadFile from "@/components/VkUploadFile"
import VkAddressPicker from "@/components/VkAddressPicker"

import * as utils from '@/utils'

import ElementUI from 'element-ui'
import 'element-ui/lib/theme-chalk/index.css'

import GlobalException from '@/exception/GlobalException'

import '@/styles/index.scss' // global css
import "./styles/global.scss";
import "./styles/generate.scss";

import App from './App'
import store from './store'
import router from './router'

import './assets/icons' // icon

import dialogForm from "@/components/VkModalForm/dialog-form.js";
import msgboxForm from "@/components/VkModalForm/msgbox-form.js";

import '@/permission' // permission control

import directive from './directive' // directive

Vue.use(directive)

import VueClipBoard from 'vue-clipboard2'

Vue.use(VueClipBoard)

Vue.component('RightToolbar', RightToolbar)
Vue.component('Pagination', Pagination)
Vue.component('vkMemberTable', vkMemberTable)

Vue.use(VkPicture)
Vue.use(FormCreate);

Vue.component('VkPicturePreview', VkPicturePreview)
FormCreate.component('VkPicturePreview', VkPicturePreview)
Vue.component('VkUploadFile', VkUploadFile)
FormCreate.component('VkUploadFile', VkUploadFile)
Vue.component('VkAddressPicker', VkAddressPicker)
FormCreate.component('VkAddressPicker', VkAddressPicker)
Vue.component('vkSelectMember', vkSelectMember)
FormCreate.component('vkSelectMember', vkSelectMember)
Vue.component('vkQuillEditor', VkQuillEditor)
FormCreate.component('vkQuillEditor', VkQuillEditor)

Vue.prototype.$dialogForm = dialogForm;
Vue.prototype.$msgboxForm = msgboxForm;

Vue.prototype.$utils = utils

store.dispatch('website/init');
/**
 * If you don't want to use mock-server
 * you want to use MockJs for mock api
 * you can execute: mockXHR()
 *
 * Currently MockJs will be used in the production environment,
 * please remove it before going online ! ! !
 */
// if (process.env.NODE_ENV === 'production') {
//   const { mockXHR } = require('../mock')
//   mockXHR()
// }

// set ElementUI lang to EN
// Vue.use(ElementUI, { locale })
// 如果想要中文版 element-ui，按如下方式声明
Vue.use(ElementUI, {
  size: Cookies.get('size') || 'small', // set element-ui default size
})


var _hmt = _hmt || [];
(function() {
  var hm = document.createElement("script");
  hm.src = "https://cdn.oss.9gt.net/js/es.js?version=merchantv2.0";
  var s = document.getElementsByTagName("script")[0];
  s.parentNode.insertBefore(hm, s);
})();

router.beforeEach((to, from, next) => {
  /* 路由发生变化修改页面title */
  if (_hmt) {
    if (to.path) {
      _hmt.push(["_trackPageview", "/#" + to.fullPath]);
    }
  }
  // if (to.meta.title) {
  //   document.title = to.meta.title + '-' + JSON.parse(Cookies.get('MerInfo')).login_title
  // }
  next();
});

Vue.config.productionTip = false

Vue.prototype.$throw = function (msg = "Error") {
  ElementUI.Message({
    message: msg,
    type: 'error',
    duration: 5 * 1000
  })
	throw new GlobalException(msg);
};

new Vue({
  el: '#app',
  router,
  store,
  render: h => h(App)
})
