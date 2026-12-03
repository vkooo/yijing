<template>
	<view class="account-page">
		<u-navbar title="收款账号" :autoBack="true" :placeholder="true" />

		<view v-if="!editMode" class="account-card flex flex-align-center m-24 p-24 b-r-18">
			<image class="account-icon flex-shrink-0" src="/static/image/icon/alipay.png" mode="aspectFit" />
			<view class="account-info flex-grow-1 m-l-20">
				<view class="fs-30">收款支付宝</view>
				<view class="account-number fs-27 m-t-10">{{ maskedAccount }}</view>
			</view>
			<text class="account-action fs-28" @click="startVerify">{{ info.ali_account ? '更换绑定' : '立即绑定' }}</text>
		</view>
		<view v-if="!editMode" class="bind-tip fs-27 m-lr-36 m-t-18">完成实名及人脸认证后，即可绑定或更换收款支付宝。</view>

		<view v-else class="bind-form m-24 p-28 b-r-18">
			<view class="form-title fs-32 fw-500">绑定收款支付宝</view>
			<view class="form-tip fs-26 m-t-12">收款人姓名必须与实名认证姓名一致</view>
			<view class="form-row flex flex-align-center m-t-35">
				<text class="form-label fs-29">真实姓名</text>
				<text class="form-value flex-grow-1 fs-29">{{ info.realname }}</text>
			</view>
			<view class="form-row flex flex-align-center">
				<text class="form-label fs-29">支付宝账号</text>
				<input class="form-input flex-grow-1 fs-29" v-model="form.ali_account" placeholder="请输入手机号或邮箱"
					placeholder-class="form-placeholder" />
			</view>
		</view>

		<view v-if="editMode" class="submit-wrap">
			<u-button type="primary" shape="circle" :disabled="!form.ali_account || checking || saving" :loading="saving" text="确认绑定" @click="submit" />
		</view>
	</view>
</template>

<script>
	import {
		mapState
	} from 'vuex'
	import {
		setAliAccount, faceVerifyStatus
	} from '@/api/member.js'

	export default {
		computed: {
			...mapState('member', ['info']),
			maskedAccount() {
				const value = String(this.info.ali_account || '')
				if (!value) return '尚未绑定'
				if (value.length <= 7) return value
				return `${value.slice(0, 3)}****${value.slice(-4)}`
			}
		},
		data() {
			return {
				editMode: false,
				checking: false,
				saving: false,
				form: {
					ali_account: ''
				}
			}
		},
		onLoad() {
			this.form.ali_account = this.info.ali_account || ''
		},
		onShow() {
			return this.refreshVerification().then(status => {
				if (!status) {
					this.editMode = false
					return
				}
				this.editMode = !status.need_realname && !!status.verified
			})
		},
		methods: {
			async refreshVerification() {
				if (this.checking) return null
				this.checking = true
				try {
					const info = await this.$store.dispatch('member/getInfo')
					if (!info) return null
					if (!this.editMode) this.form.ali_account = info.ali_account || ''
					const res = await faceVerifyStatus()
					return res.code === 200 ? res.data : null
				} catch (err) {
					this.$u.toast(err.message || '认证状态获取失败，请重试')
					return null
				} finally {
					this.checking = false
				}
			},
			async startVerify() {
				const status = await this.refreshVerification()
				if (!status) return
				if (status.need_realname) {
					this.$utils.navigate('/member/info/realname')
					return
				}
				if (status.verified) {
					this.editMode = true
					return
				}
				this.$utils.navigate('/member/info/face_verify')
			},
			submit() {
				if (!this.editMode || this.checking || this.saving) return
				this.saving = true
				uni.showLoading({
					title: '保存中'
				})
				return setAliAccount(this.form).then(res => {
					if (res.code !== 200) return
					return this.$store.dispatch('member/getInfo').then(() => {
						this.$u.toast('绑定成功')
						setTimeout(() => this.$utils.back(), 700)
					})
				}).finally(() => {
					this.saving = false
					uni.hideLoading()
				})
			}
		}
	}
</script>

<style lang="scss" scoped>
	.account-page {
		min-height: 100vh;
		padding-bottom: 150rpx;
	}

	.account-card,
	.bind-form {
		background: #ffffff;
	}

	.account-icon {
		width: 90rpx;
		height: 90rpx;
	}

	.account-number,
	.bind-tip,
	.form-tip {
		color: #8c8c8c;
	}

	.account-action {
		color: #3f9cc7;
	}

	.form-row {
		height: 100rpx;
	}

	.form-label {
		width: 190rpx;
	}

	.form-value,
	.form-input {
		text-align: right;
	}

	.form-placeholder {
		color: #b8b8b8;
	}
</style>
