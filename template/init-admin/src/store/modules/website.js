import { website } from "@/api/common";
let websiteHistory = JSON.parse(localStorage.getItem('adminWebsiteHistory')) || {};
const getDefaultState = () => {
  return {
    data: websiteHistory,
  }
}
const state = getDefaultState()

const mutations = {
  DATA: (state, data) => {
    localStorage.setItem('adminWebsiteHistory', JSON.stringify(data));
    state.data = data
  },
}

const actions = {
  init({ commit }) {
    return new Promise((resolve, reject) => {
      website().then(res=>{
        if(res.code == 200 && res.data){
          commit("DATA", res.data)
        }
        resolve()
      }).catch(error => {
        reject(error)
      })
    })
  },
}

export default {
  namespaced: true,
  state,
  mutations,
  actions
}