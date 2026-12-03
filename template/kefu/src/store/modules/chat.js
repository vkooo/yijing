import { init, sendApi, history, memberLists } from '@/api/chat';
import { generateUniqueId } from '@/utils';
import { Notification } from 'element-ui';

const PAGE_SIZE = 20

function getMessagePreview(message) {
	const contentType = Number(message.content_type)
	if (contentType === 2) return '[图片]'
	if (contentType !== 3) return message.content

	let content = message.content || {}
	if (typeof content === 'string') {
		try {
			content = JSON.parse(content)
		} catch (error) {
			return message.content
		}
	}

	const text = content.text || ''
	const imageCount = Array.isArray(content.images) ? content.images.length : 0
	return [text, imageCount ? `[${imageCount}张图片]` : ''].filter(Boolean).join(' ')
}

const state = {
	users: [],
	userTotal: 0,
	userPage: 1,
	userLimit: 20,
	userKeyword: '',
	userListLoading: false,
	userListHasMore: true,
    messages: [],
	session_id: null,
    hasMore: false,
    scrollToBottomUUID: ""
}

const mutations = {
    /**
	 * 初始化
	 * @param {Object} state
	 */
	INIT(state, { session_id = null }) {
		state.session_id = session_id
	},

    /**
	 * 往前添加聊天记录
	 * @param {Object} state
	 */
	SET_MESSAGE_LIST(state, { message = [], hasMore = true }) {
		state.messages = [...message, ...state.messages]
		state.hasMore = hasMore
	},

	/**
	 * 追加数据
	 * @param {Object} state
	 * @param {Object} message
	 */
	PUSH_MSG(state, message){
		// 如果接收 用户消息则刷新到底部
        if(message.mode === 'RECEIVE_MEMBER_MSG'){
			state.scrollToBottomUUID = generateUniqueId()
		}
		state.messages = [...state.messages, message]
	},
	/**
	 * 清空数据
	 * @param {Object} state
	 */
	RESET_CLEAR(state){
		state.messages = []
		state.session_id = null
	},

	/**
	 * 设置用户列表数据
	 * @param {Object} state
	 * @param {Object} users
	 */
	SET_USER_LIST_LOADING(state, loading){
		state.userListLoading = loading
	},

	/**
	 * 设置用户列表数据
	 * @param {Object} state
	 * @param {Object} payload
	 */
	SET_USER_LISTS(state, payload){
		const { list = [], total = 0, page = 1, limit = state.userLimit, keyword = '', append = false } = payload
		state.users = append ? [...state.users, ...list] : list
		state.userTotal = total
		state.userPage = page
		state.userLimit = limit
		state.userKeyword = keyword
		state.userListHasMore = state.users.length < total && list.length > 0
	},

	/**
	 * 新会话插入用户列表顶部
	 * @param {Object} state
	 * @param {Object} user
	 */
	PREPEND_USER(state, user){
		state.users = [
			user,
			...state.users.filter(item => item.session_id !== user.session_id)
		]
		state.userTotal += 1
		state.userListHasMore = state.users.length < state.userTotal
	},

	/**
	 * 更新用户在线状态
	 * @param {Object} state
	 * @param {Object} payload
	 */
	UPDATE_MEMBER_ONLINE_STATUS(state, payload) {
		const user = state.users.find(u => u.session_id === payload.session_id);
		if (user) {
			Object.assign(user, {
				is_online: payload.is_online,
			});
		}
	},

	/**
	 * 更新用户最后一条数据
	 * @param {Object} state
	 * @param {Object} payload
	 */
	UPDATE_MEMBER_LAST_MSG(state, payload) {
		const user = state.users.find(u => u.session_id === payload.session_id);
		if (user) {
			Object.assign(user, {
				lastMessage: getMessagePreview(payload),
				lastMessageTime: payload.created_at,
			});
		}
	}
}

const actions = {
	async getUserLists({ commit, state }, params = {}){
		if (state.userListLoading) return

		const page = params.page || 1
		const limit = params.limit || state.userLimit
		const keyword = typeof params.keyword === 'string' ? params.keyword : state.userKeyword
		const append = params.append === true && page > 1

		if (append && !state.userListHasMore) return

		commit('SET_USER_LIST_LOADING', true)
		try {
			const res = await memberLists({ page, limit, keyword })
			if(res.code == 200){
				const { list = [], total = 0 } = res.data
				commit('SET_USER_LISTS', { list, total, page, limit, keyword, append })
			}
		} finally {
			commit('SET_USER_LIST_LOADING', false)
		}
	},
    async init({ commit }, param){
		commit('RESET_CLEAR')

		const res = await init(param)
        if(res.code == 200){
            const { session_id } = res.data
            commit('INIT', {
                session_id: session_id
            })
        }
	},
    // 上拉加载聊天记录
	async loadMore({ commit, state }, params){
		if(state.messages.length > 0){
			const minIdItem = state.messages.reduce((min, current) => 
				current.id < min.id ? current : min
			);
			params.conversation_id = minIdItem.id
			// console.log(params.conversation_id)
		}
		const res = await history(params)
		if(res.code == 200){
			const { list = [], total } = res.data
			commit('SET_MESSAGE_LIST', {
				message: list,
				hasMore: list.length >= PAGE_SIZE
			})
		}
	},
	// 给用户推送消息
	async sendMsg({ commit, state }, message){
		message.session_id = state.session_id
		await sendApi(message)
        commit('PUSH_MSG', message)
	},
	// 接受用户推送消息
	receiveMsg({ commit, state }, message){
		const { member } = message
		const messagePreview = getMessagePreview(message)
		
		Notification({
			dangerouslyUseHTMLString: true,
			message: `
				<div style="display: flex; align-items: center;">
				<img src="${member.avatar}" style="width: 36px; height: 36px; border-radius: 50%; margin-right: 10px;" />
				<div>
					<div style="font-weight: bold;">${member.nickname || member.realname || member.mobile}</div>
					<div style="color: #606266;">${messagePreview}</div>
				</div>
				</div>
			`,
		});

		// 如果是当前用户发送的消息追加进去
        if(message.session_id === state.session_id){
            commit('PUSH_MSG', {
                ...message,
            })
        }else{
			// 如果用户列表不存在添加 添加到用户聊天列表
			const exists = state.users.some(item => item.session_id === message.session_id);
			if (!exists) {
				const newUser = {
					session_id: message.session_id,
					is_online: true,
					lastMessage: getMessagePreview(message),
					lastMessageTime: message.created_at,
					...member
				};
				commit('PREPEND_USER', newUser);
				return
			}
		}

		commit("UPDATE_MEMBER_LAST_MSG", message)
	},
	// 更新用户在线状态
	updateMemberOnline({ commit }, { session_id, is_online }){
		commit('UPDATE_MEMBER_ONLINE_STATUS', {
			session_id,
			is_online
		});
	},
	// 发送后状态
	updateMsgStatus({ commit }, message) {
		const { status, mode } = message
		if(status == "success" && mode == "SEND"){
			commit('PUSH_MSG', message)
		}
	    // state.messages = state.messages.map(msg => 
	    //   (msg.id === id || msg.timestamp === id) ? { ...msg, status } : msg
	    // );
	},
}

export default {
  namespaced: true,
  state,
  mutations,
  actions
}
