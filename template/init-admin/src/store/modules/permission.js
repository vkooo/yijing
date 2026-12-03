import { asyncRoutes, constantRoutes } from '@/router'
import Layout from '@/layout'
import { getRouters } from '@/api/auth/user'
import { Message } from "element-ui";

/**
 * Use meta.role to determine if the current user has permission
 * @param authorization
 * @param route
 */
function hasAuthorization(authorization, route) {
  if (route.meta && route.meta.perms) {
    const allAuth = "*:*:*",
      auth = route.meta.perms
    if (auth && auth.length > 0) {
      return authorization.some(v => {
        return allAuth === v || v === auth
      })
    }
  }
  return true
}

function isPlainObject(value) {
  if (value === null || typeof value !== "object") {
      return false;
  }
  return Object.getPrototypeOf(value) === Object.prototype;
}


/**
 * 后台查询的菜单数据拼装成路由格式的数据
 * @param data
 */
export function generaMenu(data) {
  data.forEach(item => {
    
    if(item.type == 2 && item.children && item.alwaysShow && item.children.length > 0){
      item.component = loadView("components/nested")
    }else{
      if(item.component){
        item.component = loadComponent(item.component)
      }
    }
    if (item.children) {
      item.children = generaMenu(item.children)
    }
  })
  return data
}
export function loadComponent(component) {
  if (component === '#' ){
    return Layout;
  }else{
    return loadView(component);
  }
}

/**
 * 静态路由懒加载
 * @param view  格式必须为 xxx/xxx 开头不要加斜杠
 * @returns
 */
 export const loadView = (view) => {
  return (resolve) => require([`@/views/${view}.vue`], resolve)
}

/**
 * Filter asynchronous routing tables by recursion
 * @param routes asyncRoutes
 * @param auths
 */
export function filterAsyncRoutes(routes, auths) {
  const res = []

  routes.forEach(route => {
    const tmp = { ...route }
    if (hasAuthorization(auths, tmp)) {
      if (tmp.children) {
        tmp.children = filterAsyncRoutes(tmp.children, auths)
      }
      res.push(tmp)
    }
  })

  return res
}

const state = {
  routes: [],
  addRoutes: [],
}

const mutations = {
  SET_ROUTES: (state, routes) => {
    state.addRoutes = routes
    state.routes = constantRoutes.concat(routes)
  },
}

const actions = {
  generateRoutes({ commit }, auths) {
    return new Promise(resolve => {
      let loadMenuData = []
      // 先查询后台并返回左侧菜单数据并把数据添加到路由
      getRouters(state.token).then(response => {
        const { data } = response
        if (response.code !== 200) {
          Message({
            message: response.msg || 'Error',
            type: 'error',
            duration: 5 * 1000
          })
        } else {
          Object.assign(loadMenuData, data? data: [])
          loadMenuData = loadMenuData.concat(asyncRoutes)

          let accessedRoutes , getMenu = generaMenu(loadMenuData)
          accessedRoutes = filterAsyncRoutes(getMenu, auths)
          accessedRoutes.push({
            path:'*',
            redirect:'/404',
          })
          commit('SET_ROUTES', accessedRoutes)
          resolve(accessedRoutes)
        }
      }).catch(error => {
        console.log(error)
      })
    })
  }
}

export default {
  namespaced: true,
  state,
  mutations,
  actions
}
