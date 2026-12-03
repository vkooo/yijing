import { website as websiteApi } from "@/api/common.js"

const WEBSITE_CACHE_KEY = 'vk_website_cache'
export const WEBSITE_CACHE_TTL = 5 * 60 * 1000
let initPromise = null

function readWebsiteCache() {
	try {
		const cache = uni.getStorageSync(WEBSITE_CACHE_KEY)
		if (!cache || !cache.data) return null
		return cache
	} catch (e) {
		return null
	}
}

function writeWebsiteCache(data) {
	try {
		uni.setStorageSync(WEBSITE_CACHE_KEY, {
			data,
			time: Date.now()
		})
	} catch (e) {}
}

function removeWebsiteCache() {
	try {
		uni.removeStorageSync(WEBSITE_CACHE_KEY)
	} catch (e) {}
}

function isFreshCache(cache) {
	return cache && cache.time && Date.now() - Number(cache.time) < WEBSITE_CACHE_TTL
}

const state = {
	website: (readWebsiteCache() || {}).data || {}
},
getters = {
	website(state) {
		return state.website;
	},
	tabbar(state){
		return state.website.tabbar || {};
	},
	scoreObj(state){
		return state.website.score || {};
	},
	balanceObj(state){
		return state.website.balance || {};
	},
	withdrawObj(state){
		return state.website.withdraw || {};
	},
	publishDiyObj(state){
		return state.website.publish_diy || {};
	},

},
mutations = {
	SET_DATA(state, data){
		state.website = data;
	}
}
, actions = {
	init({ commit }, force = false){
		const cache = readWebsiteCache()
		if (cache && cache.data) {
			commit('SET_DATA', cache.data)
			if (!force && isFreshCache(cache)) {
				return Promise.resolve(cache.data)
			}
		}
		if (initPromise) {
			return initPromise
		}
		initPromise = websiteApi().then(res=>{
			if (res && res.data) {
				commit('SET_DATA', res.data)
				writeWebsiteCache(res.data)
			}
			return res.data
		}).finally(() => {
			initPromise = null
		})
		return initPromise
	},
	reload({ commit, dispatch }){
		initPromise = null
		removeWebsiteCache()
		commit('SET_DATA', {})
		return dispatch('init', true)
	}
};

export default {
    namespaced: true,
	state,
	getters,
	mutations,
    actions
}
