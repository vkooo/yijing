// logger.js
import env from '@/env';
const isDev = env.debug
function safeGroup(title) {
	if (!isDev) return;
	
	if (typeof console !== 'undefined' && console.group) {
		console.group(title);
	} else {
		console.log('==== ' + title + ' ====');
	}
}

function safeGroupEnd() {
	if (!isDev) return;

	if (typeof console !== 'undefined' && console.groupEnd) {
		console.groupEnd();
	} else {
		console.log('======================');
	}
}

function log(...args) {
	if (!isDev) return;
	console.log(...args);
}

function error(...args) {
	if (!isDev) return;
	console.error(...args);
}

export default {
	group(title, fn) {
		safeGroup(title);
		try {
			fn && fn();
		} catch (e) {
			console.error('log group error:', e);
		}
		safeGroupEnd();
	},
	log,
	error
};