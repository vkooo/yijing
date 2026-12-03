import env from '../env.js'
import store from '@/store'
import { getToken } from '../utils/auth'

const DEFAULT_CHANNEL = 'system'
const HEARTBEAT_DELAY = 25000
const MAX_RECONNECT_ATTEMPTS = 10
const BASE_RECONNECT_DELAY = 1000
const MAX_RECONNECT_DELAY = 30000

let socketTask = null
let isOpenSocket = false
let isConnecting = false
let manualClose = false
let heartBeatTimer = null
let reconnectTimer = null
let reconnectAttempts = 0
const channelHandlers = {}

const ws = {
	socketTask: null,
	init,
	send,
	on,
	off,
	completeClose
}

function encodeMessage(value) {
	return btoa(unescape(encodeURIComponent(JSON.stringify(value))))
}

function decodeMessage(value) {
	return JSON.parse(decodeURIComponent(escape(atob(value))))
}

function init() {
	if (isOpenSocket || isConnecting) return
	if (!getToken() || !store.state.member.info.id) {
		log('会员信息未加载，暂不连接 WebSocket')
		return
	}

	manualClose = false
	isConnecting = true
	let task
	try {
		task = uni.connectSocket({
			url: env.wsUrl,
			complete: () => {}
		})
	} catch (error) {
		isConnecting = false
		log('WebSocket 创建失败', error)
		scheduleReconnect()
		return
	}
	socketTask = task
	ws.socketTask = task

	task.onOpen(() => {
		if (task !== socketTask) return

		log('WebSocket 连接成功')
		isConnecting = false
		isOpenSocket = true
		reconnectAttempts = 0
		clearReconnectTimer()
		startHeartbeat()
	})

	task.onMessage((res) => {
		if (task !== socketTask) return

		try {
			const data = decodeMessage(res.data)
			if (!data || typeof data !== 'object' || Array.isArray(data)) {
				throw new Error('Invalid WebSocket message')
			}
			dispatchMessage(data)
		} catch (error) {
			log('WebSocket 消息解析失败', error)
		}
	})

	task.onClose(() => {
		if (task !== socketTask) return

		log('WebSocket 已断开')
		isConnecting = false
		isOpenSocket = false
		stopHeartbeat()
		if (!manualClose) scheduleReconnect()
	})

	task.onError((error) => {
		if (task !== socketTask) return

		log('WebSocket 连接错误', error)
		isConnecting = false
		isOpenSocket = false
		stopHeartbeat()
		if (!manualClose) scheduleReconnect()
	})
}

function startHeartbeat() {
	stopHeartbeat()
	send({ channel: DEFAULT_CHANNEL, mode: 'PING' }, true)
	heartBeatTimer = setInterval(() => {
		send({ channel: DEFAULT_CHANNEL, mode: 'PING' }, true)
	}, HEARTBEAT_DELAY)
}

function stopHeartbeat() {
	if (heartBeatTimer) clearInterval(heartBeatTimer)
	heartBeatTimer = null
}

function send(value, silent = false) {
	if (!isOpenSocket || !socketTask) {
		if (!silent) {
			uni.showToast({ title: 'WebSocket 尚未连接', icon: 'none' })
		}
		return false
	}

	const payload = {
		...value,
		token: getToken(),
		req_member_id: store.state.member.info.id,
		identity: 'member',
		channel: value.channel || DEFAULT_CHANNEL
	}

	try {
		socketTask.send({
			data: encodeMessage(payload),
			fail(error) {
				log('WebSocket 消息发送失败', error)
			}
		})
		log('已发送 WebSocket 消息', { channel: payload.channel, mode: payload.mode })
		return true
	} catch (error) {
		log('WebSocket 消息发送失败', error)
		return false
	}
}

function on(channel, handler) {
	if (!channelHandlers[channel]) channelHandlers[channel] = []
	if (!channelHandlers[channel].includes(handler)) {
		channelHandlers[channel].push(handler)
	}
	return function unsubscribe() {
		off(channel, handler)
	}
}

function off(channel, handler) {
	if (!channelHandlers[channel]) return
	channelHandlers[channel] = channelHandlers[channel].filter(item => item !== handler)
}

function dispatchMessage(data) {
	if (!data.channel && data.mode === 'RECEIVE_KEFU_MSG') data.channel = 'kefu'

	const handlers = channelHandlers[data.channel] || []
	handlers.forEach(handler => {
		try {
			handler(data)
		} catch (error) {
			log('WebSocket 频道处理失败', error)
		}
	})
}

function scheduleReconnect() {
	if (manualClose || reconnectTimer || isConnecting || isOpenSocket) return
	if (reconnectAttempts >= MAX_RECONNECT_ATTEMPTS) {
		log('WebSocket 重连次数已达上限')
		return
	}

	const delay = Math.min(
		BASE_RECONNECT_DELAY * Math.pow(2, reconnectAttempts),
		MAX_RECONNECT_DELAY
	)
	reconnectAttempts += 1
	reconnectTimer = setTimeout(() => {
		reconnectTimer = null
		init()
	}, delay)
	log(`${delay}ms 后第 ${reconnectAttempts} 次重连`)
}

function clearReconnectTimer() {
	if (reconnectTimer) clearTimeout(reconnectTimer)
	reconnectTimer = null
}

function completeClose() {
	manualClose = true
	isConnecting = false
	isOpenSocket = false
	reconnectAttempts = 0
	stopHeartbeat()
	clearReconnectTimer()

	const task = socketTask
	socketTask = null
	ws.socketTask = null
	if (task) task.close()
}

function log(...data) {
	if (env.debug) console.log('[WSDEBUG]', ...data)
}

module.exports = ws
