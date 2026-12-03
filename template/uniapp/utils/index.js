import env from '@/env';
import store from '@/store';

export function getLocation() {
	uni.getLocation({
		type: 'wgs84',
		success: function(res) {
			uni.setStorageSync('lng', res.longitude)
			uni.setStorageSync('lat', res.latitude)
		},
		fail(err) {
			console.log(err)
		}
	});
}
export function getCurrentTime() {
	let date = new Date()
	let Y = date.getFullYear()
	let M = date.getMonth() + 1 < 10 ? '0' + (date.getMonth() + 1) : (date.getMonth() + 1)
	let D = date.getDate() < 10 ? ('0' + date.getDate()) : date.getDate()
	let hours = date.getHours() < 10 ? ('0' + date.getHours()) : date.getHours()
	let minutes = date.getMinutes() < 10 ? ('0' + date.getMinutes()) : date.getMinutes()
	date = Y + '-' + M + '-' + D + ' ' + hours + ':' + minutes
	// console.log(date) //2019-10-12 15:19
	return date
}

export function getStickyOffsetTop() {
	let offsetTop = 0
	// #ifdef MP
	const capsuleHeight = uni.getStorageSync('capsuleHeight')
	if (capsuleHeight) {
		offsetTop = parseFloat(capsuleHeight) || 0
	} else {
		const systemInfo = uni.getSystemInfoSync()
		const menuButton = uni.getMenuButtonBoundingClientRect && uni.getMenuButtonBoundingClientRect()
		if (menuButton) {
			offsetTop = menuButton.bottom + menuButton.top - (systemInfo.statusBarHeight || 0)
		} else {
			offsetTop = (systemInfo.statusBarHeight || 0) + 44
		}
	}
	// #endif
	return offsetTop
}

export function copy(data) {
	// #ifdef MP || APP-PLUS
	uni.setClipboardData({
		data: data,
		success: function(res) {
			uni.showToast({
				title: "复制成功",
				icon: "none",
				mask: true
			})
		}
	})
	// #endif
	// #ifdef H5
	// 需要转化成字符串
	const textString = data.toString();
	let input = document.querySelector('#copy-input');
	if (!input) {
		input = document.createElement('input');
		input.id = "copy-input";
		input.readOnly = "readOnly"; // 防止ios聚焦触发键盘事件
		input.style.position = "absolute";
		input.style.left = "-1000px";
		input.style.zIndex = "-1000";
		document.body.appendChild(input)
	}
	input.value = textString;
	// ios必须先选中文字且不支持 input.select();
	selectText(input, 0, textString.length);
	if (document.execCommand('copy')) {
		document.execCommand('copy');
		uni.showToast({
			title: "复制成功",
			icon: "none",
			mask: true
		})
	}
	input.blur();
	// input自带的select()方法在苹果端无法进行选择
	// 选择文本。createTextRange(setSelectionRange)是input方法
	function selectText(textbox, startIndex, stopIndex) {
		if (textbox.createTextRange) { //ie
			const range = textbox.createTextRange();
			range.collapse(true);
			range.moveStart('character', startIndex); //起始光标
			range.moveEnd('character', stopIndex - startIndex); //结束光标
			range.select(); //不兼容苹果
		} else { //firefox/chrome
			textbox.setSelectionRange(startIndex, stopIndex);
			textbox.focus();
		}
	}
	// #endif
}

export function paste() {
	// #ifdef MP || APP-PLUS
	return new Promise((resolve, reject) => {
	    uni.getClipboardData({
			success: (res) => resolve(res.data),
			fail: (err) => reject(err)
	    });
	});
	// #endif
	// #ifdef H5
	try {
	    return navigator.clipboard.readText();
	} catch (err) {
	    console.error('H5粘贴失败:', err);
	}
	// #endif
}

export function back(timeout = 1000) {
	setTimeout(function(){
		// if (getCurrentPages().length > 1) {
		// 	uni.navigateBack()
		// } else {
		// 	const homePath = store.getters["website/tabbar"].btns[0].pagePath;
		// 	reLaunch(homePath);
		// }
		 try {
		    const pages = getCurrentPages();
		    if (pages.length > 1) {
				uni.navigateBack();
		    } else {
		        const targetPath = fallbackPath || getDefaultHomePath();
		        uni.reLaunch({ url: targetPath });
		    }
		} catch (error) {
		    console.error('返回操作失败:', error);
		    // 降级处理：尝试跳转到默认首页
		    uni.reLaunch({ url: getDefaultHomePath() });
		}
	}, timeout)
}
/**
 * 获取TabBar首页路径（封装以复用和容错）
 */
function getDefaultHomePath() {
	try {
		const tabbar = store.getters["website/tabbar"]?.btns;
		return tabbar?.[0]?.pagePath || '/pages/index/index';
	} catch {
		return '/pages/index/index'; // 极端情况下回退到默认路径
	}
}

export function getCurrentPage() {
	const pages = getCurrentPages(); //获取加载的页面
	const currentPage = pages[pages.length - 1]; //获取当前页面的对象
	const currentUrl = '/' + (currentPage.route ? currentPage.route : currentPage.__route__); //当前页面url 
	// opts = currentPage.$vm.opt;
	return currentUrl;
}

export function buildUrl(url, params = {}) {
    const queryString = Object.entries(params)
    	.filter(([_, value]) => value != null) // 过滤 null/undefined
    	.map(([key, value]) => 
    		`${encodeURIComponent(key)}=${encodeURIComponent(value)}` // 编码键和值
    	)
    	.join('&');
    const targetUrl = url + (queryString ? `?${queryString}` : '');
	return targetUrl
}

export function navigateTime(url, params = {}, timeout = 1000) {
	setTimeout(function() {
		navigate(url, params)
	}, timeout)
}

export function navigate(url, params = {}) {
	uni.navigateTo({
		url: buildUrl(url, params),
		success(e) {
			console.log(e)
		},
		fail(err) {
			console.log(err)
		}
	})
}

export function reLaunch(url) {
	uni.reLaunch({
		url: url
	})
}


export function redirectTo(url, params) {
	uni.redirectTo({
		url: buildUrl(url, params),
		success(e) {
			console.log(e)
		},
		fail(err) {
			console.log(err)
		}
	});
}

export function switchTab(url) {
	uni.switchTab({
		url: url
	});
}

export function callPhone(phone) {
	uni.makePhoneCall({
		phoneNumber: phone,//电话号码
		success:function(e){
			console.log(e);
		},
		fail:function(e){
			console.log(e);
		}
	})
}

export function hideKeyboard(){
	uni.hideKeyboard()
}

export function timeFormart(value, format = "yyyy-mm-dd") {
	const fun = uni.$u.timeFormat;
	console.log(timeFormat(value, 'yyyy-mm-dd'));
	console.log(timeFormat(value, 'yyyy-mm-dd hh:MM'));
	console.log(timeFormat(value, 'yyyy-mm'));
	return fun(value, format);
}

export function setAvatar(avatar){
	return avatar? avatar: '../../static/image/avatar.png'
}

export function minYear(min = 100){
	let currentDate = new Date();
	// 获取当前年份
	let currentYear = currentDate.getFullYear();
	// 将当前年份减去100
	let newYear = currentYear - min;
	// 将当前时间设置为减去100年后的时间
	currentDate.setFullYear(newYear);
	let timestamp = currentDate.getTime();
	return timestamp
}

export function objectToUrl(obj){
	return Object.keys(obj)
    .map(key => {
        if (obj[key]) {
            return `${encodeURIComponent(key)}=${encodeURIComponent(obj[key])}`;
        } else {
            return '';
        }
    })
    .filter(param => param !== '') // 过滤掉空参数
    .join('&');
}

/**
 * 获取元素信息
 * let rectOther = await this.getRect(".other")
 * @param {Object} selector
 */
export function getRect(selector){
	return new Promise((resolve,reject)=>{
		let view =  uni.createSelectorQuery().in(this)
		view.select(selector).boundingClientRect(rect=>{
			resolve(rect)
		}).exec();
	})
}

export function previewImg(imgsArray, index = 0){
	uni.previewImage({
	    current: imgsArray[index],
	    urls: imgsArray
	});
}

export function isEmpty(value, checkArr) {
	if (checkArr) {
		if (Array.isArray(value)) {
			if (!value.length) {
				return true;
			}
		}
	}
	return value === '' || value === ' ' || value === undefined || value === null || value === 'null'
}

export function deepClone(obj) {
    return JSON.parse(JSON.stringify(obj));
}

export function dateToTimestamp(dateStr, ex = ""){
	if(!dateStr) return
	if(ex){
		dateStr = dateStr.replace(/^(\d{4})(\d{2})(\d{2})$/, '$1-$2-$3');
	}
	const timestamp = new Date(dateStr).getTime();
	return timestamp
}