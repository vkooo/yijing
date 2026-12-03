import request from './../utils/request';

export function website() {
	return request({
		url: '/website',
		method: 'GET',
	})
}

export function emoji() {
	return request({
		url: '/emoji',
		method: 'GET',
	})
}

export function address() {
	return request({
		url: '/common/address',
		method: 'GET',
	})
}

export function configRichText(key) {
	return request({
		url: '/config_rich_text/' + key,
		method: 'GET',
	})
}

export function article(id) {
	return request({
		url: '/article/' + id,
		method: 'GET',
	})
}