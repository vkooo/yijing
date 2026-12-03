<template>
	<view class="face-page">
		<view class="meta-bridge" :meta-trigger="metaTrigger" :change:meta-trigger="faceMeta.onTrigger" />
		<u-navbar title="身份验证" :autoBack="true" :placeholder="true" />
		<view class="face-content p-lr-36 p-t-55 text-center">
			<view class="face-shield flex-center b-r-30">
				<u-icon name="account-fill" size="72" color="#ffffff" />
			</view>
			<view class="face-title fs-32 m-t-35">为确保本人操作，请完成人脸识别验证</view>
			<view class="face-subtitle fs-27 m-t-12">仅用于身份验证，个人信息加密保护</view>

			<view class="identity-row flex flex-align-center m-t-60 p-lr-28 b-r-10">
				<text class="identity-label fs-29">真实姓名</text>
				<text class="identity-value flex-grow-1 fs-29">{{ maskedName }}</text>
			</view>
			<view class="identity-row flex flex-align-center m-t-20 p-lr-28 b-r-10">
				<text class="identity-label fs-29">身份证号</text>
				<text class="identity-value flex-grow-1 fs-29">{{ maskedIdCard }}</text>
			</view>
		</view>

		<view class="face-bottom p-lr-36">
			<view class="agreement-row flex flex-align-start fs-25" @click="agreed = !agreed">
				<view class="agree-circle flex-shrink-0 m-r-10" :class="{ active: agreed }" />
				<view>我同意将当前提交的信息用于身份核验，已阅读并同意
					<text class="agreement-link" @click.stop="openAgreement('agreement_config_user', '认证服务协议')">《认证服务协议》</text>及
					<text class="agreement-link" @click.stop="openAgreement('agreement_config_privacy', '隐私政策')">《隐私政策》</text>
				</view>
			</view>
			<u-button class="m-t-25" type="primary" shape="circle" :disabled="!agreed || loading || !pageReady" text="开始验证" @click="startVerify" />
		</view>
	</view>
</template>

<script>
	import { mapState } from 'vuex'
	import { faceVerifyInit, faceVerifyResult } from '@/api/member.js'

	const STORAGE_KEY = 'alipay_face_verify_record'
	export default {
		computed: {
			...mapState('member', ['info']),
			maskedName() {
				const value = String(this.info.realname || '')
				return value.length > 1 ? `${value.slice(0, 1)}*${value.slice(-1)}` : value
			},
			maskedIdCard() {
				const value = String(this.info.id_card || '')
				return value.length > 6 ? `${value.slice(0, 3)}***********${value.slice(-2)}` : value
			}
		},
		data() {
			return { agreed: false, loading: false, checking: false, metaTrigger: 0, verifyStarted: false, pageReady: false, verifyToken: '' }
		},
		onLoad(options) {
			if (options.face_return) {
				this.verifyStarted = true
				this.checkResult()
				return
			}
			// 普通进入页面时不续接上一次遗留的认证流程，必须由用户主动点击开始验证。
			uni.removeStorageSync(STORAGE_KEY)
		},
		onShow() {
			// #ifdef APP-PLUS
			if (this.verifyStarted && !this.checking) this.checkResult()
			// #endif
		},
		onReady() {
			// 避免进入页面的那次点击在 H5 上穿透到“开始验证”按钮。
			setTimeout(() => { this.pageReady = true }, 300)
		},
		methods: {
			loadH5MetaInfo() {
				return new Promise((resolve, reject) => {
					if (typeof window.getMetaInfo === 'function') {
						resolve(window.getMetaInfo())
						return
					}
					const existing = document.querySelector('script[data-aliyun-face-meta]')
					const script = existing || document.createElement('script')
					if (!existing) {
						script.src = 'https://o.alicdn.com/yd-cloudauth/cloudauth-cdn/jsvm_all.js'
						script.setAttribute('data-aliyun-face-meta', '1')
						document.head.appendChild(script)
					}
					script.onload = () => typeof window.getMetaInfo === 'function' ? resolve(window.getMetaInfo()) : reject(new Error('MetaInfo组件加载失败'))
					script.onerror = () => reject(new Error('MetaInfo组件加载失败'))
				})
			},
			returnUrl() {
				// #ifdef H5
				return `${window.location.origin}${window.location.pathname}#/member/info/face_verify?face_return=1`
				// #endif
				return ''
			},
			startVerify() {
				if (!this.pageReady || !this.agreed || this.loading) return
				this.verifyStarted = true
				this.verifyToken = `${Date.now()}_${Math.random()}`
				this.loading = true
				// #ifdef H5
				this.loadH5MetaInfo().then(metaInfo => this.initVerify(metaInfo)).catch(err => {
					this.loading = false
					this.$u.toast(err.message || '无法获取设备信息')
				})
				// #endif
				// #ifdef APP-PLUS
				this.metaTrigger = Date.now()
				// #endif
			},
			onMetaInfo(metaInfo) {
				if (!this.verifyStarted) return
				if (!metaInfo) {
					this.loading = false
					this.$u.toast('无法获取设备信息')
					return
				}
				this.initVerify(metaInfo)
			},
			initVerify(metaInfo) {
				if (!this.verifyStarted || !this.verifyToken) {
					this.loading = false
					return
				}
				this.verifyToken = ''
				faceVerifyInit({
					scene: 'alipay_bind',
					return_url: this.returnUrl(),
					meta_info: typeof metaInfo === 'string' ? metaInfo : JSON.stringify(metaInfo)
				}).then(res => {
					const data = res.data || {}
					if (data.verified && !data.need_realname) {
						uni.redirectTo({ url: '/member/info/modify/aliaccount?verified=1' })
						return
					}
					if (!data.certify_url) throw new Error('未获取到认证地址')
					uni.setStorageSync(STORAGE_KEY, { record_id: data.record_id, certify_id: data.certify_id })
					// #ifdef H5
					window.location.href = data.certify_url
					// #endif
					// #ifdef APP-PLUS
					uni.navigateTo({ url: `/pages/common/webview?url=${encodeURIComponent(data.certify_url)}` })
					// #endif
				}).catch(err => this.$u.toast(err.message || '认证初始化失败')).finally(() => {
					this.loading = false
				})
			},
			checkResult() {
				const pending = uni.getStorageSync(STORAGE_KEY)
				if (!pending || this.checking) return
				this.checking = true
				faceVerifyResult({ ...pending, scene: 'alipay_bind' }).then(res => {
					if (res.data && res.data.passed) {
						uni.removeStorageSync(STORAGE_KEY)
						this.$store.dispatch('member/getInfo').then(() => {
							uni.redirectTo({ url: '/member/info/modify/aliaccount?verified=1' })
						})
						return
					}
					uni.removeStorageSync(STORAGE_KEY)
					this.$u.toast((res.data && res.data.message) || '人脸认证未通过')
				}).finally(() => { this.checking = false })
			},
			openAgreement(configKey, title) {
				this.$utils.navigate('/pages/common/parse', { configKey, title })
			}
		}
	}
</script>

<!-- #ifdef APP-PLUS -->
<script module="faceMeta" lang="renderjs">
	export default {
		methods: {
			onTrigger(value) {
				if (!value) return
				this.loadScript().then(() => {
					const metaInfo = typeof window.getMetaInfo === 'function' ? window.getMetaInfo() : null
					this.$ownerInstance.callMethod('onMetaInfo', metaInfo)
				}).catch(() => this.$ownerInstance.callMethod('onMetaInfo', null))
			},
			loadScript() {
				return new Promise((resolve, reject) => {
					if (typeof window.getMetaInfo === 'function') return resolve()
					let script = document.querySelector('script[data-aliyun-face-meta]')
					if (!script) {
						script = document.createElement('script')
						script.src = 'https://o.alicdn.com/yd-cloudauth/cloudauth-cdn/jsvm_all.js'
						script.setAttribute('data-aliyun-face-meta', '1')
						document.head.appendChild(script)
					}
					script.onload = resolve
					script.onerror = reject
				})
			}
		}
	}
</script>
<!-- #endif -->

<style lang="scss" scoped>
	.face-page { min-height: 100vh; padding-bottom: 240rpx; background: #ffffff; }
	.meta-bridge { width: 0; height: 0; }
	.face-shield { width: 170rpx; height: 190rpx; margin: 0 auto; background: linear-gradient(180deg, #7acdf8, #4ba8e9); border-radius: 85rpx 85rpx 45rpx 45rpx; }
	.face-subtitle, .agreement-row { color: #999999; }
	.identity-row { height: 100rpx; background: #fafafa; text-align: left; }
	.identity-label { width: 180rpx; }
	.identity-value { text-align: left; }
	.face-bottom { position: fixed; right: 0; bottom: calc(34rpx + env(safe-area-inset-bottom)); left: 0; }
	.agreement-row { line-height: 1.6; }
	.agree-circle { width: 28rpx; height: 28rpx; margin-top: 5rpx; border: 2rpx solid #aaaaaa; border-radius: 50%; }
	.agree-circle.active { background: var(--vk-primary); border-color: var(--vk-primary); box-shadow: inset 0 0 0 6rpx #ffffff; }
	.agreement-link { color: #3998bd; }
</style>
