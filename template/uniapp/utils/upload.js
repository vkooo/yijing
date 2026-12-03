import env from '@/env';
import { getToken } from '../utils/auth';
// 👇 1. 引入签名加密方法（注意替换成你的实际路径）
import getSignatureHeaders from '@/utils/crypto.js';

/*
 * 单图上传
 * @param object opt
 * @param callable successCallback 成功执行方法 data 
 * @param callable errorCallback 失败执行方法 
 *
 let that = this
 this.$upload.uploadImage({
	count: count, // 默认1
	sizeType: ['compressed'], // 是否压缩
	sourceType: ['album', 'camera'], // 选择位置
 }, function(res) {
 	let url = res.full_url
 	setProfile({
 		avatar: url
 	}).then(res=>{
 		that.avatar = url
 		that.$forceUpdate()
 	})
 })
 
 */

/*
 * 单图上传
 * @param object opt
 * @param callable successCallback 成功执行方法 data 
 * @param callable errorCallback 失败执行方法 
 */
export function uploadFile(opt, successCallback, errorCallback) {
	let that = this;
	if (typeof opt === 'string') {
		let url = opt;
		opt = {};
		opt.url = url;
	}
	let count = opt.count || 1,
		type = opt.type || "all",
		sourceType = opt.sourceType || [],
		is_load = opt.is_load || true;

	uni.chooseFile({
		count: count, 
		type: type, 
		sourceType: sourceType, 
		success: async function(res) {
			uni.showLoading({
				title: '文件上传中',
			});
			
			let arr = []
			for(let i in res.tempFilePaths){
                // 默认不传额外的 formData，所以传个空对象 {}
				let uploadApiRes = await uploadApi(res.tempFilePaths[i], {})
				
				if(uploadApiRes.statusCode == 200){
					let data = uploadApiRes.data ? JSON.parse(uploadApiRes.data) : {};
                    
                    // 🚨 拦截 403 签名错误并打印底层明文（极客调试模式）
                    if (data.code === 403 && data.debug) {
                        console.group('%c 🚨 [上传拦截] 签名校验失败', 'color: white; background: red; padding: 2px 6px;');
                        console.log('%c【前端传的签名】:', 'color: #1890ff;', data.debug.client_sign);
                        console.log('%c【后端算的签名】:', 'color: #f5222d;', data.debug.server_sign);
                        console.log('%c【👇 复制后端明文，去和前端的数据比对 👇】:', 'color: #52c41a; font-weight: bold;');
                        console.log(data.debug.server_string);
                        console.groupEnd();
                        uni.showToast({ title: '上传签名错误，请看控制台', icon: 'none' });
                        continue;
                    }

					if(data.code == 200){
						arr.push(data.data)
					} else {
                        // 处理其他业务报错
                        uni.showToast({ title: data.msg || '上传失败', icon: 'none' });
                    }
				}
			}
			
			uni.hideLoading();
			if(count == 1){
				return successCallback && successCallback(arr[0])
			}
			successCallback && successCallback(arr);
		},
		fail: function(res) {
			uni.hideLoading();
			console.log(res)
		}
	})
}

export function uploadImage(opt, successCallback, errorCallback) {
	let that = this;
	if (typeof opt === 'string') {
		let url = opt;
		opt = {};
		opt.url = url;
	}
	let count = opt.count || 1,
		sizeType = opt.sizeType || ['compressed'],
		sourceType = opt.sourceType || ['album', 'camera'],
		is_load = opt.is_load || true;
	
	uni.chooseImage({
		count: count, 
		sizeType: sizeType, 
		sourceType: sourceType, 
		success: async function(res) {
			uni.showLoading({
				title: '图片上传中',
			});
			
			let arr = []
			for(let i in res.tempFilePaths){
                // 默认不传额外的 formData，传 {}
				let uploadApiRes = await uploadApi(res.tempFilePaths[i], {})
				
				if(uploadApiRes.statusCode == 200){
					let data = uploadApiRes.data ? JSON.parse(uploadApiRes.data) : {};

                    // 🚨 拦截 403 签名错误并打印底层明文
                    if (data.code === 403 && data.debug) {
                        console.group('%c 🚨 [上传拦截] 签名校验失败', 'color: white; background: red; padding: 2px 6px;');
                        console.log('%c【前端传的签名】:', 'color: #1890ff;', data.debug.client_sign);
                        console.log('%c【后端算的签名】:', 'color: #f5222d;', data.debug.server_sign);
                        console.log('%c【👇 复制后端明文，去和前端的数据比对 👇】:', 'color: #52c41a; font-weight: bold;');
                        console.log(data.debug.server_string);
                        console.groupEnd();
                        uni.showToast({ title: '上传签名错误，请看控制台', icon: 'none' });
                        continue;
                    }

					if(data.code == 200){
						arr.push(data.data)
					} else {
                        uni.showToast({ title: data.msg || '图片上传失败', icon: 'none' });
                    }
				}
			}
			uni.hideLoading();
			if(count == 1){
				return successCallback && successCallback(arr[0])
			}
			successCallback && successCallback(arr);
		},
        fail: function(res) {
			uni.hideLoading();
			console.log(res)
		}
	})
}

// 👇 2. 改造底层 API，接收 formData 并签名
export async function uploadApi(filePath, formData = {}) {
	let baseUrl = ""
	if(env.baseUrl){
		baseUrl = env.baseUrl
	}
	let url = baseUrl + env.baseApi + '/upload'
    
    // 💡 3. 生成安全签名 (专门针对附带的文本参数 formData 进行签名)
    const secureHeaders = getSignatureHeaders(formData);

	return uni.uploadFile({
		url: url,
		filePath: filePath,
		name: "file",
        formData: formData, // 把 formData 传给后端（虽然这里默认是空对象）
		header: {
			// #ifdef MP
			"Content-Type": "multipart/form-data",
			// #endif
			"Authtoken": `${getToken() || ''}`,
            // 💡 4. 把 VK-SK, VK-Timestamp, VK-Nonce 合并进请求头
            ...secureHeaders 
		}
	})
}