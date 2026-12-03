import { login, logout, getInfo } from '@/api/auth'
import { getToken, setToken, removeToken } from '@/utils/auth'
import { resetRouter } from '@/router'
function getSafeUserInfo() {
  const raw = localStorage.getItem('userInfo');
  if (!raw) return {};
  
  try {
    // 处理可能的双重字符串化情况
    const parsed = JSON.parse(raw);
    return typeof parsed === 'object' ? parsed : JSON.parse(parsed);
  } catch (e) {
    console.error('解析 userInfo 失败，已重置', e);
    localStorage.removeItem('userInfo');
    return {};
  }
}


const getDefaultState = () => {
  return {
    userInfo: getSafeUserInfo(),
    token: getToken(),
    name: '',
    avatar: ''
  }
}

const state = getDefaultState()

const mutations = {
  SET_USERINFO: (state, info) => {
    state.userInfo = info
  },
  SET_ONLINE: (state, isOnline) => {
    state.userInfo = {
      ...state.userInfo,
      is_online: isOnline
    }
    localStorage.setItem("userInfo", JSON.stringify(state.userInfo))
  },
  RESET_STATE: (state) => {
    Object.assign(state, getDefaultState())
  },
  SET_TOKEN: (state, token) => {
    state.token = token
  },
  SET_NAME: (state, name) => {
    state.name = name
  },
  SET_AVATAR: (state, avatar) => {
    state.avatar = avatar
  }
}

const actions = {
  // user login
  login({ commit }, userInfo) {
    return new Promise((resolve, reject) => {
      login(userInfo).then(response => {
         const { data } = response

        if (!data) {
          reject('验证失败，请重新登录。')
        }
        commit('SET_TOKEN', data.token)
        commit('SET_NAME', data.name)
        commit('SET_AVATAR', data.avatar)
        commit('SET_USERINFO', data)
        localStorage.setItem("userInfo", JSON.stringify(data))
        setToken(data.token)
        resolve()
      }).catch(error => {
        reject(error)
      })
    })
  },

  // get user info
  getInfo({ commit }) {
    return new Promise((resolve, reject) => {
      getInfo().then(response => {
        const { data } = response

        if (!data) {
          return reject('Verification failed, please Login again.')
        }

        const { name, avatar } = data

        commit('SET_NAME', name)
        commit('SET_AVATAR', avatar)
        commit('SET_USERINFO', data)
        localStorage.setItem("userInfo", JSON.stringify(data))
        resolve(data)
      }).catch(error => {
        reject(error)
      })
    })
  },

  // user logout
  logout({ commit, state }) {
    return new Promise((resolve, reject) => {
      logout(state.token).then(() => {
        require('@/utils/ws').default.completeClose()
        removeToken() // must remove  token  first
        resetRouter()
        commit('RESET_STATE')
        commit('SET_TOKEN', '')
        commit('SET_USERINFO', {})
        localStorage.removeItem('userInfo');
        resolve()
      }).catch(error => {
        reject(error)
      })
    })
  },

  // remove token
  resetToken({ commit }) {
    return new Promise(resolve => {
      require('@/utils/ws').default.completeClose()
      removeToken() // must remove  token  first
      localStorage.removeItem('userInfo')
      commit('RESET_STATE')
      resolve()
    })
  },

  setOnline({ commit }, isOnline) {
    commit('SET_ONLINE', isOnline)
  }
}

export default {
  namespaced: true,
  state,
  mutations,
  actions
}
