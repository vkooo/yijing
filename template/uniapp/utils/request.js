import { getToken, removeToken } from '../utils/auth';
import env from '@/env';
import getSignatureHeaders from '@/utils/crypto.js'; // 引入上面的签名方法
import { prepareRequestData } from '@/utils/crypto.js';
import { getRedirectUrl } from '@/utils/platform.js';
import store from 'store/index.js';
import logger from './logger';

/**
 * 常规 API 请求封装
 */
export function service(options = {}) {
    let baseUrl = env.baseUrl || "";
    options.url = `${baseUrl}${env.baseApi}${options.url}`;
    
    options.header = options.header || {};
    
    // 1. 设置 Token
    const token = getToken();
    if (token) {
        options.header['Authtoken'] = token;
    }
    options.header['content-type'] = options.header['content-type'] || 'application/json';
    options.method = String(options.method || 'GET').toUpperCase();
    options.data = prepareRequestData(options.data || {}, {
        method: options.method,
        contentType: options.header['content-type'],
    });

    // 2. 获取并合并安全 Headers
    const secureHeaders = getSignatureHeaders(options.data);
    options.header = {
        ...options.header,
        ...secureHeaders
    };

    return new Promise((resolved, rejected) => {
        options.success = (res) => {
            uni.hideLoading();
            
            // 🛠️ 捕获 403 并在控制台高亮打印后端的调试明文
            if (res.data.code === 403 && res.data.debug) {
                const debugInfo = res.data.debug;
				if (!console.group) {
				  console.group = function (...args) {
				    console.log(...args);
				  };
				}
				
				
				logger.group('🚨 [安全拦截] 签名校验失败', () => {
				  console.log('%c【前端传的签名】:', 'color: #1890ff;', debugInfo.client_sign);
				  console.log('%c【后端算的签名】:', 'color: #f5222d;', debugInfo.server_sign);
				  console.log('%c【👇 复制后端明文，去和前端的数据比对 👇】:', 'color: #52c41a; font-weight: bold;');
				  console.log(debugInfo.server_string);
				});
                
                uni.showToast({ title: '签名错误，请看控制台', icon: 'none' });
                return resolved(res.data);
            }

            if (res.data.code !== 200) {
                if (res.data.code === 401) {
                    store.commit("member/CLEAR_USER_INFO");
                    uni.showModal({
                        title: '登录状态已过期',
                        content: '登录状态已过期，请重新登录？',
                        success: function(modalRes) {
                            if (modalRes.confirm) {
                                let url = getRedirectUrl();
                                store.dispatch("member/setRedirect", url);
                                uni.reLaunch({
                                    url: "/pages/auth/login?redirect=" + url
                                });
                            } 
                        }
                    });
                    return;
                } else {
                    uni.showToast({
                        icon: 'none',
                        duration: 3000,
                        title: res.data.msg || '服务器错误,请稍后再试'
                    });
                }
            } 
            resolved(res.data);
        };
        
        options.fail = (err) => {
            uni.hideLoading();
            uni.getNetworkType({
                success: netRes => {
                    if (netRes.networkType === "none") {
                        console.log("当前无网络");
                        rejected(err);
                        return;
                    }
                    uni.showToast({
                        icon: 'none',
                        duration: 3000,
                        title: '服务器错误,请稍后再试'
                    });
                }
            });
            rejected(err);
        };
        
        uni.request(options);
    });
}
export default service;