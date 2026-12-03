<template>
	<view class="setting-page">

		<view class="setting-content p-b-44">
			<view class="setting-group" :class="{ 'm-t-18': groupIndex > 0 }" v-for="(group, groupIndex) in settingGroups" :key="groupIndex">
				<view
					class="setting-row flex-between-center p-lr-42"
					v-for="(item, rowIndex) in group"
					:key="item.title"
					@click="handleItemClick(item)"
				>
					<text class="setting-title fs-30">{{ item.title }}</text>
					<view class="setting-right flex-start-center">
						<text class="setting-value fs-30 m-r-14" v-if="getItemRightText(item)">{{ getItemRightText(item) }}</text>
						<u-icon name="arrow-right" color="#9b9b9b" size="15"></u-icon>
					</view>
				</view>
			</view>
		</view>
	</view>
</template>

<script>
	import scrollNavbarMixin from '@/mixins/scrollNavbarMixin';

	const LOCAL_CACHE_PREFIXES = [
		"vk_tabbar_icon_",
		"asset_showcase_",
	]
	const APP_VERSION_NAME = "1.0.0"
	const APP_VERSION_SCOPE = "main"

	export default {
		mixins: [scrollNavbarMixin],
		data() {
			return {
				settingGroups: [
					[
						{ title: "个人资料", url: "/member/info/index" },
						{ title: "账号安全", url: "/member/security" },
					],
					// [
					// 	{ title: "消息通知", url: "/pages/index/message" },
					// ],
					[
						{ title: "帮助中心", url: "/pages/help/index" },
						{ title: "检查更新", action: "checkUpdate", valueKey: "versionName" },
						{ title: "清除缓存", action: "clearCache", valueKey: "cacheSizeText" },
					],
					[
						{ 
							title: "个人信息收集清单" ,
							url: "/pages/common/parse",
							params: {
								configKey: "agreement_config_personal_collection",
								title: "个人信息收集清单"
							},
						},
						{ 
							title: "第三方信息共享清单" ,
							url: "/pages/common/parse",
							params: {
								configKey: "agreement_config_third_sharing",
								title: "第三方信息共享清单"
							},
						},
						{
							title: "关于拼号玩",
							url: "/pages/common/about",
						},
					],
					[
						{ title: "退出登录", action: "logout" },
					],
				],
				versionName: `v${APP_VERSION_NAME}`,
				cacheSizeText: "0B",
			}
		},
		onShow() {
			this.refreshSettingInfo()
		},
		methods: {
			goBack() {
				uni.navigateBack({ delta: 1 })
			},
			refreshSettingInfo() {
				this.getCurrentVersion().then(version => {
					this.versionName = this.formatVersionName(version)
				})
				this.refreshCacheSize()
			},
			formatVersionName(version) {
				const value = String(version || APP_VERSION_NAME)
				return /^v/i.test(value) ? value : `v${value}`
			},
			getItemRightText(item) {
				if (!item.valueKey) return ""
				return this[item.valueKey] || ""
			},
			handleItemClick(item) {
				if (item.action === "clearCache") {
					this.clearCache()
					return
				}
				if (item.action === "checkUpdate") {
					this.checkUpdate()
					return
				}
				if (item.action === "logout") {
					this.$store.dispatch("member/logout")
					return
				}
				if (item.url) {
					this.$utils.navigate(item.url, item.params)
					return
				}
				uni.showToast({
					title: "暂未开放",
					icon: "none",
				})
			},
			checkUpdate() {
				uni.showLoading({
					title: "检查中",
					mask: true,
				})
				Promise.all([
					this.$store.dispatch("website/reload"),
					this.getCurrentVersion(),
				]).then(([website, currentVersion]) => {
					this.versionName = this.formatVersionName(currentVersion)
					uni.hideLoading()
					this.handleVersionResult(website || {}, currentVersion)
				}).catch(() => {
					uni.hideLoading()
					uni.showToast({
						title: "检查更新失败",
						icon: "none",
					})
				})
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
			handleVersionResult(website, currentVersion) {
				const platform = this.getAppPlatform()
				const config = this.getVersionConfig(website, platform)
				const latestVersion = this.getLatestVersion(config, platform)
				const downloadUrl = this.getDownloadUrl(config, platform)
				if (!latestVersion) {
					uni.showToast({
						title: "暂无版本配置",
						icon: "none",
					})
					return
				}
				if (this.compareVersion(latestVersion, currentVersion) <= 0) {
					uni.showToast({
						title: "当前已是最新版本",
						icon: "none",
					})
					return
				}
				uni.showModal({
					title: "发现新版本",
					content: `当前版本：${currentVersion}\n最新版本：${latestVersion}`,
					confirmText: "立即更新",
					success: res => {
						if (res.confirm) {
							this.openDownloadUrl(downloadUrl)
						}
					},
				})
			},
			getAppPlatform() {
				let platform = ""
				try {
					platform = (uni.getSystemInfoSync().platform || "").toLowerCase()
				} catch (e) {
					platform = ""
				}
				return platform === "ios" ? "ios" : "android"
			},
			getVersionConfig(website, platform) {
				const appVersion = website.app_version || {}
				const configKeyPrefix = `version_config_${APP_VERSION_SCOPE}_${platform}`
				const version = website[`${configKeyPrefix}_version`] || appVersion[`${configKeyPrefix}_version`] || ""
				const url = website[`${configKeyPrefix}_url`] || appVersion[`${configKeyPrefix}_url`] || ""
				if (version || url) {
					return { version, url }
				}
				const scopeVersion = appVersion[APP_VERSION_SCOPE] || {}
				if (scopeVersion[platform]) {
					return scopeVersion[platform]
				}
				if (platform === "ios") {
					return appVersion.ios || appVersion.apple || {}
				}
				return appVersion.android || {}
			},
			getLatestVersion(config, platform) {
				if (platform === "ios") {
					return config.apple_version || config.version || config.version_name || ""
				}
				return config.android_version || config.version || config.version_name || ""
			},
			getDownloadUrl(config, platform) {
				if (platform === "ios") {
					return config.apple_download_url || config.download_url || config.url || ""
				}
				return config.android_download_url || config.download_url || config.url || ""
			},
			compareVersion(versionA, versionB) {
				const partsA = this.normalizeVersion(versionA)
				const partsB = this.normalizeVersion(versionB)
				const length = Math.max(partsA.length, partsB.length)
				for (let i = 0; i < length; i += 1) {
					const current = partsA[i] || 0
					const target = partsB[i] || 0
					if (current > target) return 1
					if (current < target) return -1
				}
				return 0
			},
			normalizeVersion(version) {
				return String(version || "0")
					.replace(/^v/i, "")
					.split(".")
					.map(item => Number(String(item).replace(/[^\d]/g, "")) || 0)
			},
			openDownloadUrl(url) {
				if (!url) {
					uni.showToast({
						title: "暂无下载链接",
						icon: "none",
					})
					return
				}
				// #ifdef APP-PLUS
				if (typeof plus !== "undefined" && plus.runtime && plus.runtime.openURL) {
					plus.runtime.openURL(url)
					return
				}
				// #endif
				// #ifdef H5
				window.location.href = url
				return
				// #endif
				uni.setClipboardData({
					data: url,
					success: () => {
						uni.showToast({
							title: "下载链接已复制",
							icon: "none",
						})
					},
				})
			},
			clearCache() {
				uni.showLoading({
					title: "清理中",
					mask: true,
				})
				this.clearLocalCache().then(() => {
					this.refreshCacheSize()
					return this.$store.dispatch("website/reload")
				}).then(() => {
					uni.hideLoading()
					uni.showToast({
						title: "缓存已清除",
						icon: "none",
					})
				}).catch(() => {
					uni.hideLoading()
					uni.showToast({
						title: "缓存已清除，配置刷新失败",
						icon: "none",
					})
				})
			},
			refreshCacheSize() {
				const storageBytes = this.getStorageCacheBytes()
				this.cacheSizeText = this.formatCacheSize(storageBytes)
				this.getSavedFileCacheBytes(savedFileBytes => {
					this.cacheSizeText = this.formatCacheSize(storageBytes + savedFileBytes)
				})
			},
			getStorageCacheBytes() {
				try {
					const info = uni.getStorageInfoSync()
					return Number(info.currentSize || 0) * 1024
				} catch (e) {
					return 0
				}
			},
			getSavedFileCacheBytes(callback) {
				if (typeof uni.getSavedFileList !== "function") {
					callback(0)
					return
				}
				uni.getSavedFileList({
					success: res => {
						const total = (res.fileList || []).reduce((sum, item) => sum + Number(item.size || 0), 0)
						callback(total)
					},
					fail: () => {
						callback(0)
					},
				})
			},
			formatCacheSize(bytes) {
				const size = Number(bytes || 0)
				if (size < 1024) {
					return `${size}B`
				}
				if (size < 1024 * 1024) {
					return `${(size / 1024).toFixed(2)}KB`
				}
				return `${(size / 1024 / 1024).toFixed(2)}MB`
			},
			clearLocalCache() {
				let keys = []
				try {
					keys = (uni.getStorageInfoSync().keys || [])
				} catch (e) {
					keys = []
				}
				const tasks = []
				keys.forEach(key => {
					if (!LOCAL_CACHE_PREFIXES.some(prefix => key.indexOf(prefix) === 0)) return
					const value = this.getStorageValue(key)
					uni.removeStorageSync(key)
					if (key.indexOf("vk_tabbar_icon_") === 0) {
						tasks.push(this.removeSavedFile(value))
					}
				})
				return Promise.all(tasks)
			},
			getStorageValue(key) {
				try {
					return uni.getStorageSync(key)
				} catch (e) {
					return ""
				}
			},
			removeSavedFile(filePath) {
				return new Promise(resolve => {
					if (!filePath || typeof uni.removeSavedFile !== "function") {
						resolve()
						return
					}
					uni.removeSavedFile({
						filePath,
						success: resolve,
						fail: resolve,
					})
				})
			},
		}
	}
</script>

<style lang="scss" scoped>
	.setting-page {
		min-height: 100vh;
	}
	.setting-content{
		border-top: 1rpx solid #f3f3f3;
	}

	.setting-group {
		background: #ffffff;
		overflow: hidden;
	}

	.setting-row {
		position: relative;
		height: 100rpx;
		box-sizing: border-box;
	}

	.setting-title {
		line-height: 1.4;
	}

	.setting-right {
		min-width: 0;
		margin-left: 24rpx;
	}

	.setting-value {
		max-width: 260rpx;
		color: #7f7f7f;
		line-height: 1.4;
		text-align: right;
	}
</style>
