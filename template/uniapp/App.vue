<script>
	import { getPlatform, getBrand, getUrlQuery } from '@/utils/platform'
	import store from '@/store'
	import { WEBSITE_CACHE_TTL } from '@/store/modules/website'

	let websiteRefreshTimer = null
	const refreshWebsiteConfig = () => {
		store.dispatch('website/init', true).catch(() => {})
	}

	export default {
		globalData: {
			capsuleHeight: 0,
			platform: null,
			brand: null
		},
		onError(err) {
			// #ifdef MP-WEIXIN || APP
		    try {
		      // 挂载devTools全局报错拦截
		      uni.$dev.errorReport(err, "at App.vue onError", "oe");
		    } catch (error) {}
			// #endif
		},
		onLaunch: function(options) {
			// #ifdef MP-WEIXIN || APP
			try {
			  // 挂载APP启动日志提交
			  uni.$dev.logReport("appOnLaunch>" + JSON.stringify(option));
			} catch (error) {}
			// #endif
			let platform = getPlatform()
				, brand = getBrand();
			this.globalData.platform = platform
			this.globalData.brand = brand
			
			this.$store.dispatch("website/init")
			
			// 邀请码
			if(options.query.ii){
				uni.setStorageSync('ii', options.query.ii)
			}else{
				// #ifdef H5
				if (location.href.includes('#/')) {
					const url = location.href;
					const [base, hash] = url.split('#/');
					if (base.includes('?ii=')) {
						const ii = new URL(base).searchParams.get('ii');
						uni.setStorageSync('ii', ii)
						const cleanUrl = location.origin + location.pathname + '#/' + (hash || '');
						history.replaceState(null, '', cleanUrl);
					}
				}
				// #endif
			}
			
			// #ifdef H5
			if(platform == "wx_official" && !store.state.member.hasLogin){
				store.dispatch("member/wxOauth")
				return
			}
			// #endif
			
			// 如果有回调页面
			if(options.query.redirect){
				this.$store.dispatch("member/setRedirect", options.query.redirect)
			}
			
			// #ifdef MP-WEIXIN
			// 胶囊高度
			let systemInfo = uni.getSystemInfoSync()
			let menu = uni.getMenuButtonBoundingClientRect()
			let navigationBarHeight = menu ? (menu.bottom + menu.top - systemInfo.statusBarHeight) : ((systemInfo.statusBarHeight || 0) + 44)
			navigationBarHeight = navigationBarHeight + "px"
			uni.setStorageSync('capsuleHeight', navigationBarHeight)
			this.globalData.capsuleHeight = navigationBarHeight
			// #endif
			
			uni.onNetworkStatusChange(function(res) {
				console.log('onNetworkStatusChange', res);
				if (res.isConnected) {
					uni.reLaunch({
						// url: '/pages/index/index'
					})
				}
			})
			
			
			
			console.log('App Launch')
		},
		onShow: async function() {
			// 缓存用于首屏展示；每次回到前台后从服务端同步最新配置。
			refreshWebsiteConfig()
			if (websiteRefreshTimer) clearInterval(websiteRefreshTimer)
			websiteRefreshTimer = setInterval(refreshWebsiteConfig, WEBSITE_CACHE_TTL)
			if (store.state.member.hasLogin) {
				try {
					await store.dispatch("member/getInfo")
					this.$ws.init()
				} catch (error) {
					console.error('会员信息刷新失败', error)
				}
			}
			console.log('App Show')
		},
		onHide: function() {
			if (websiteRefreshTimer) {
				clearInterval(websiteRefreshTimer)
				websiteRefreshTimer = null
			}
			console.log('App Hide')
		}
	}
</script>

<style lang="scss">
	@import "uview-ui/index.scss";
	@import "@/static/css/common.scss";
	@import "@/static/css/generate.scss";
	@import "@/static/css/layout.scss";

	@import url("static/iconfont/iconfont.css");
	/*每个页面公共css */
	
	.container{
		font-size: $vk-font-size;
	}
	
	.vk-group-info{
		display: flex;
		align-items: center;
		padding: 20rpx 0;
		.f1{
			flex: auto;
			font-size: 15px;
			font-weight: 700;
			color: #333;
		}
	}
	.fixed-bottom-btn-wrap{
		position: fixed;
		bottom: 20px;
		width: 90%;
		transform: translateX(-50%);
		left: 50%;
	}
</style>
