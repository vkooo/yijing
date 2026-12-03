import App from './App'

import uView from "uview-ui";
import store from 'store/index.js'
import { isMiniProgram, isWechat } from '@/utils/platform'
import ws from '@/utils/ws.js'
import env from "@/env";
import * as utils from '@/utils'
import * as upload from '@/utils/upload'
import '@/components/u-parse/u-parse.css'
import '@/static/css/quill/snow.scss'
import GlobalException from '@/exception/GlobalException.js';
Vue.prototype.$utils = utils
Vue.prototype.$upload = upload

// #ifdef MP-WEIXIN || APP
import devTools from "./devTools/index.js";
import devToolsConfig from './devTools/config.js';
// #endif

import priceFormat from '@/components/priceFormat.vue';
// <priceFormat v-if="business_partner_price" :price="business_partner_price" weight intSize="58" floatSize="40" labelSize="32" />
Vue.component('priceFormat', priceFormat)

// #ifdef MP-WEIXIN
//注册小程序端专用的拖动浮标组件
import mpDevBubble from './devTools/core/components/mpDevBubble.vue'
Vue.component("mpDevBubble", mpDevBubble)
// #endif


Vue.use(uView);
// #ifdef MP-WEIXIN || APP
Vue.use(devTools, devToolsConfig)
// #endif

Vue.prototype.$throw = function (message) {
	this.$u.toast(message)
	throw new GlobalException(message);
};

Vue.prototype.$env = env
Vue.prototype.$ws = ws
Vue.prototype.$env = env

// #ifndef VUE3
import Vue from 'vue'
Vue.config.productionTip = false
App.mpType = 'app'

try {
	function isPromise(obj) {
		return (
			!!obj &&
			(typeof obj === "object" || typeof obj === "function") &&
			typeof obj.then === "function"
		);
	}

	// 统一 vue2 API Promise 化返回格式与 vue3 保持一致
	uni.addInterceptor({
		returnValue(res) {
			if (!isPromise(res)) {
				return res;
			}
			return new Promise((resolve, reject) => {
				res.then((res) => {
					if (res[0]) {
						reject(res[0]);
					} else {
						resolve(res[1]);
					}
				});
			});
		},
	});
} catch (error) {}

const app = new Vue({
	...App,
	store
})
app.$mount()
// #endif

// #ifdef VUE3
import {
	createSSRApp
} from 'vue'
export function createApp() {
	const app = createSSRApp(App)
	return {
		app
	}
}
// #endif
