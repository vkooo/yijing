import { Message } from 'element-ui'
import store from '@/store'
import { getToken } from '../utils/auth'

const CHANNEL = 'kefu'
const HEARTBEAT_DELAY = 25000
const MAX_RECONNECT_ATTEMPTS = 10
const BASE_RECONNECT_DELAY = 1000
const MAX_RECONNECT_DELAY = 30000

function resolveWsUrl() {
  const baseUrl = process.env.VUE_APP_BASE_DOMAIN || window.location.origin
  const wsUrl = new URL(process.env.VUE_APP_WS_URL || '/wss', baseUrl)
  wsUrl.protocol = ['https:', 'wss:'].includes(wsUrl.protocol) ? 'wss:' : 'ws:'
  return wsUrl.toString()
}

function encodeMessage(value) {
  return btoa(unescape(encodeURIComponent(JSON.stringify(value))))
}

function decodeMessage(value) {
  return JSON.parse(decodeURIComponent(escape(atob(value))))
}

class WebSocketService {
  constructor() {
    this.debug = process.env.NODE_ENV !== 'production'
    this.wsUrl = resolveWsUrl()
    this.socket = null
    this.isOpenSocket = false
    this.isConnecting = false
    this.manualClose = false
    this.heartBeatTimer = null
    this.reconnectTimer = null
    this.reconnectAttempts = 0
    this.channelHandlers = {}
    this.bindKefuChannel()
  }

  init() {
    if (this.isOpenSocket || this.isConnecting) return
    if (!getToken() || !store.getters.userInfo || !store.getters.userInfo.id) {
      this.log('客服信息未加载，暂不连接 WebSocket')
      return
    }

    this.manualClose = false
    this.isConnecting = true
    let socket
    try {
      socket = new WebSocket(this.wsUrl)
    } catch (error) {
      this.isConnecting = false
      console.error('WebSocket 创建失败', error)
      this.scheduleReconnect()
      return
    }
    this.socket = socket

    socket.onopen = () => {
      if (socket !== this.socket) return

      this.log('WebSocket 连接成功')
      this.isConnecting = false
      this.isOpenSocket = true
      this.reconnectAttempts = 0
      this.clearReconnectTimer()
      store.dispatch('user/setOnline', true)
      this.startHeartbeat()
    }

    socket.onmessage = (event) => {
      if (socket !== this.socket) return

      try {
        const data = decodeMessage(event.data)
        if (!data || typeof data !== 'object' || Array.isArray(data)) {
          throw new Error('Invalid WebSocket message')
        }
        this.dispatchMessage(data)
      } catch (error) {
        console.error('WebSocket 消息解析失败', error)
      }
    }

    socket.onclose = () => {
      if (socket !== this.socket) return

      this.log('WebSocket 已断开')
      this.isConnecting = false
      this.isOpenSocket = false
      this.stopHeartbeat()
      store.dispatch('user/setOnline', false)
      if (!this.manualClose) this.scheduleReconnect()
    }

    socket.onerror = () => {
      if (socket !== this.socket) return

      this.log('WebSocket 连接错误')
      // close 事件统一负责更新状态和重连，避免启动多个重连定时器。
      socket.close()
    }
  }

  startHeartbeat() {
    this.stopHeartbeat()
    this.send({ channel: CHANNEL, mode: 'PING' }, true)
    this.heartBeatTimer = setInterval(() => {
      this.send({ channel: CHANNEL, mode: 'PING' }, true)
    }, HEARTBEAT_DELAY)
  }

  stopHeartbeat() {
    if (this.heartBeatTimer) clearInterval(this.heartBeatTimer)
    this.heartBeatTimer = null
  }

  send(value, silent = false) {
    if (!this.isOpenSocket || !this.socket || this.socket.readyState !== WebSocket.OPEN) {
      if (!silent) {
        Message({ message: 'WebSocket 尚未连接', type: 'error', duration: 3000 })
      }
      return false
    }

    const payload = {
      ...value,
      token: getToken(),
      req_kefu_id: store.getters.userInfo.id,
      identity: 'kefu',
      channel: value.channel || CHANNEL
    }

    try {
      this.socket.send(encodeMessage(payload))
      this.log('已发送 WebSocket 消息', { channel: payload.channel, mode: payload.mode })
      return true
    } catch (error) {
      console.error('WebSocket 消息发送失败', error)
      return false
    }
  }

  on(channel, handler) {
    if (!this.channelHandlers[channel]) this.channelHandlers[channel] = []
    if (!this.channelHandlers[channel].includes(handler)) {
      this.channelHandlers[channel].push(handler)
    }
    return () => this.off(channel, handler)
  }

  off(channel, handler) {
    if (!this.channelHandlers[channel]) return
    this.channelHandlers[channel] = this.channelHandlers[channel].filter(item => item !== handler)
  }

  dispatchMessage(data) {
    if (!data.channel && ['RECEIVE_MEMBER_MSG', 'UPDATE_MEMBER_ONLINE'].includes(data.mode)) {
      data.channel = CHANNEL
    }

    const handlers = this.channelHandlers[data.channel] || []
    handlers.forEach(handler => {
      try {
        handler(data)
      } catch (error) {
        console.error('WebSocket 频道处理失败', error)
      }
    })
  }

  bindKefuChannel() {
    this.on(CHANNEL, (data) => {
      switch (data.mode) {
        case 'RECEIVE_MEMBER_MSG':
          store.dispatch('chat/receiveMsg', data)
          break
        case 'UPDATE_MEMBER_ONLINE':
          store.dispatch('chat/updateMemberOnline', data)
          break
      }
    })
  }

  scheduleReconnect() {
    if (this.manualClose || this.reconnectTimer || this.isConnecting || this.isOpenSocket) return
    if (this.reconnectAttempts >= MAX_RECONNECT_ATTEMPTS) {
      this.log('WebSocket 重连次数已达上限')
      return
    }

    const delay = Math.min(
      BASE_RECONNECT_DELAY * Math.pow(2, this.reconnectAttempts),
      MAX_RECONNECT_DELAY
    )
    this.reconnectAttempts += 1
    this.reconnectTimer = setTimeout(() => {
      this.reconnectTimer = null
      this.init()
    }, delay)
    this.log(`${delay}ms 后第 ${this.reconnectAttempts} 次重连`)
  }

  clearReconnectTimer() {
    if (this.reconnectTimer) clearTimeout(this.reconnectTimer)
    this.reconnectTimer = null
  }

  completeClose() {
    this.manualClose = true
    this.isConnecting = false
    this.isOpenSocket = false
    this.reconnectAttempts = 0
    this.stopHeartbeat()
    this.clearReconnectTimer()

    const socket = this.socket
    this.socket = null
    if (socket && socket.readyState !== WebSocket.CLOSED) socket.close()
    store.dispatch('user/setOnline', false)
  }

  log(...data) {
    if (this.debug) console.log('[WSDEBUG]', ...data)
  }
}

export default new WebSocketService()
