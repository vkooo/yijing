<template>
	<view class="about-page flex flex-column">
		<view class="about-main flex-grow-1">
			<view class="brand-block flex flex-column flex-align-center p-t-80 p-b-44">
				<image class="brand-mascot" src="/static/logo.png" mode="aspectFit" />
				<view class="brand-version text-center fs-32 m-t-38">{{website.name}} {{ versionName }}</view>
			</view>

			<view class="about-list">
				<view
					class="about-row flex-between-center p-lr-40"
					v-for="item in links"
					:key="item.title"
					@click="handleLink(item)"
				>
					<text class="fs-30">{{ item.title }}</text>
					<u-icon name="arrow-right" color="#8e8e8e" size="15" />
				</view>
			</view>
		</view>

		<view class="icp-text text-center fs-26 p-t-44 p-b-42">{{website.beian}}</view>
	</view>
</template>

<script>
	import { logout as logoutApi } from '@/api/auth.js'
	import { mapState } from 'vuex'
	const APP_VERSION_NAME = "1.0.0"
	
	export default {
		computed: {
			...mapState('website', ['website']),
		},
		data() {
			return {
				versionName: `V${APP_VERSION_NAME}`,
				links: [
					{
						title: "用户协议",
						url: "/pages/common/parse",
						params: {
							configKey: "agreement_config_user",
							title: "用户协议"
						},
					},
					{
						title: "隐私政策",
						url: "/pages/common/parse",
						params: {
							configKey: "agreement_config_privacy",
							title: "隐私政策"
						},
					},
					{
						title: "撤回同意隐私政策",
						action: "revokePrivacy",
					},
				],
			}
		},
		onLoad() {
			this.getCurrentVersion().then(version => {
				this.versionName = this.formatVersionName(version)
			})
		},
		methods: {
			handleLink(item) {
				if (item.action === "revokePrivacy") {
					this.revokePrivacy()
					return
				}
				this.$utils.navigate(item.url, item.params)
			},
			getCurrentVersion() {
				return new Promise(resolve => {
					// #ifdef APP-PLUS
					if (typeof plus !== "undefined" && plus.runtime && plus.runtime.getProperty) {
						plus.runtime.getProperty(plus.runtime.appid, widgetInfo => {
							resolve(widgetInfo.version || APP_VERSION_NAME)
						})
						return
					}
					// #endif
					resolve(APP_VERSION_NAME)
				})
			},
			formatVersionName(version) {
				const value = String(version || APP_VERSION_NAME)
				return /^v/i.test(value) ? value.toUpperCase() : `V${value}`
			},
			revokePrivacy() {
				uni.showModal({
					title: "撤回同意隐私政策",
					content: "撤回后将清除当前用户信息并退出登录，部分功能将无法继续使用。",
					confirmText: "确认撤回",
					success: res => {
						if (!res.confirm) return
						this.logoutForPrivacy()
					},
				})
			},
			logoutForPrivacy() {
				uni.showLoading({
					title: "处理中",
					mask: true,
				})
				logoutApi().catch(() => {}).then(() => {
					this.clearPrivacyAgreement()
					this.$store.commit("member/CLEAR_USER_INFO")
					uni.hideLoading()
					uni.reLaunch({
						url: "/pages/auth/login"
					})
				})
			},
			clearPrivacyAgreement() {
				const keys = [
					"privacy_agreed",
					"privacyAgreement",
					"agreement_privacy",
					"agreement_config_privacy",
				]
				keys.forEach(key => {
					try {
						uni.removeStorageSync(key)
					} catch (e) {}
				})
			},
		},
	}
</script>

<style lang="scss" scoped>
	.about-page {
		min-height: 100vh;
		background: #ffffff;
	}

	.brand-block {
		border-bottom: 16rpx solid #f7f8fa;
	}

	.brand-mascot {
		width: 350rpx;
	}

	.brand-version {
		color: #222222;
		line-height: 50rpx;
	}

	.about-row {
		height: 100rpx;
		color: #000000;
		box-sizing: border-box;
	}

	.icp-text {
		color: #8c8c8c;
		line-height: 38rpx;
	}
</style>
