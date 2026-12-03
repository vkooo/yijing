import Cookies from 'js-cookie'

const state = {
  sidebar: {
    // opened: Cookies.get('sidebarStatus') ? !!+Cookies.get('sidebarStatus') : true,
    subOpened: Cookies.get('subSidebarStatus') ? !!+Cookies.get('subSidebarStatus') : true,
    opened: true,
    withoutAnimation: false,
    isMobileCollapse: Cookies.get('isMobileCollapse') ? Cookies.get('isMobileCollapse') : false,
  },
  device: 'desktop',
  sidebarWidth: Cookies.get('sidebarWidth'), 
  subRoutes: [],
}

const mutations = {
  TOGGLE_SIDEBAR: state => {
    // state.sidebar.opened = !state.sidebar.opened
    state.sidebar.subOpened = !state.sidebar.subOpened
    state.sidebar.opened = true
    state.sidebar.withoutAnimation = false
    // if (state.sidebar.opened) {
    //   Cookies.set('sidebarStatus', 1)
    // } else {
    //   Cookies.set('sidebarStatus', 0)
    // }
    if (state.sidebar.subOpened) {
      Cookies.set('subSidebarStatus', 1)
    } else {
      Cookies.set('subSidebarStatus', 0)
    }
  },
  CLOSE_SIDEBAR: (state, withoutAnimation) => {
    // Cookies.set('sidebarStatus', 0)
    Cookies.set('subSidebarStatus', 0)
    // state.sidebar.opened = false
    state.sidebar.subOpened = false
    state.sidebar.opened = false
    state.sidebar.isMobileCollapse = false
    state.sidebar.withoutAnimation = withoutAnimation
  },
  TOGGLE_DEVICE: (state, device) => {
    state.device = device
  },
  SET_SIDEBAR_WIDTH: (state) => {
    // state.sidebarWidth = width;
    let width = 260

    if(state.sidebar.subOpened){
      width = 120
    }else{
      if (state.subRoutes.length > 0) {
        width = 260
      } else {
        width = 120
      }
    }
    state.sidebarWidth = width;
  },
  SET_SUB_ROUTES: (state, routes) => {
    state.subRoutes = routes
  },
  SET_MOBILE_COLLAPSE: (state, bool) => {
    // state.sidebar.subOpened = false
    if (bool) {
      Cookies.set('isMobileCollapse', 1)
    } else {
      Cookies.set('isMobileCollapse', 0)
    }
    state.sidebar.isMobileCollapse = bool
  },
}

const actions = {
  toggleSideBar({ commit }) {
    commit('TOGGLE_SIDEBAR')
  },
  closeSideBar({ commit }, { withoutAnimation }) {
    commit('CLOSE_SIDEBAR', withoutAnimation)
  },
  toggleDevice({ commit }, device) {
    commit('TOGGLE_DEVICE', device)
  },
}

export default {
  namespaced: true,
  state,
  mutations,
  actions
}
