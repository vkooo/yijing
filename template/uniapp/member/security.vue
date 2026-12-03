<template>
	<view class="security-page">
		<view class="security-group">
			<view class="security-row flex-between-center">
				<text class="security-label fs-30">ID</text>
				<text class="security-value">{{ userIdText }}</text>
			</view>
		</view>

		<view class="security-group">
			<view class="security-row flex-between-center" @click="openMobileConfirm">
				<text class="security-label fs-30">手机号</text>
				<view class="security-value-wrap">
					<text class="security-value">{{ mobileText }}</text>
					<u-icon name="arrow-right" color="#8f8f8f" size="17"></u-icon>
				</view>
			</view>
			<view class="security-row flex-between-center" @click="modifyPassword">
				<text class="security-label fs-30">登录密码</text>
				<view class="security-value-wrap">
					<text class="security-value">{{ passwordText }}</text>
					<u-icon name="arrow-right" color="#8f8f8f" size="17"></u-icon>
				</view>
			</view>
			<view class="security-row flex-between-center" @click="modifyPayPassword">
				<text class="security-label fs-30">支付密码</text>
				<view class="security-value-wrap">
					<text class="security-value">{{ passwordText }}</text>
					<u-icon name="arrow-right" color="#8f8f8f" size="17"></u-icon>
				</view>
			</view>
			<view class="security-row flex-between-center" @click="$utils.navigate('/member/info/modify/aliaccount')">
				<text class="security-label fs-30">支付宝</text>
				<view class="security-value-wrap">
					<text class="security-value">{{ alipayText }}</text>
					<u-icon name="arrow-right" color="#8f8f8f" size="17"></u-icon>
				</view>
			</view>
			<!-- <view class="security-row flex-between-center" @click="showComingSoon">
				<text class="security-label fs-30">登录设备管理</text>
				<view class="security-value-wrap">
					<u-icon name="arrow-right" color="#8f8f8f" size="17"></u-icon>
				</view>
			</view> -->
		</view>

		<view class="security-group">
			<view class="security-row flex-between-center" @click="$utils.navigate('/member/info/realname')">
				<text class="security-label fs-30">实名认证</text>
				<view class="security-value-wrap">
					<text class="security-value">{{ realnameText }}</text>
					<u-icon name="arrow-right" color="#8f8f8f" size="17"></u-icon>
				</view>
			</view>
			<!-- <view class="security-row flex-between-center" @click="showComingSoon">
				<text class="security-label fs-30">商家认证</text>
				<view class="security-value-wrap">
					<text class="security-value merchant-value">适合企业、个体工商户申请</text>
					<u-icon name="arrow-right" color="#8f8f8f" size="17"></u-icon>
				</view>
			</view> -->
		</view>

		<view class="security-group">
			<view class="security-row flex-between-center" @click="cancelCurrentAccount">
				<text class="security-label fs-30">账号注销</text>
				<view class="security-value-wrap">
					<u-icon name="arrow-right" color="#8f8f8f" size="17"></u-icon>
				</view>
			</view>
		</view>

		<vk-confirm-popup
			:show="showMobileConfirm"
			title="换绑手机"
			content="确定更换绑定的手机号？"
			@close="closeMobileConfirm"
			@confirm="confirmMobileChange"
		/>
	</view>
</template>

<script>
	import { mapState } from "vuex"
	import { cancelAccount } from '@/api/member.js';

	export default {
		data() {
			return {
				showMobileConfirm: false,
			}
		},
		computed: {
			...mapState('member', ["info", "hasLogin"]),
			userIdText() {
				return this.info.id || '---'
			},
			mobileText() {
				return this.maskMobile(this.info.mobile)
			},
			passwordText() {
				return this.info.mobile ? '修改' : '请先绑定手机号'
			},
			alipayText() {
				const account = String(this.info.ali_account || '')
				if (!account) {
					return '去绑定'
				}
				if (account.length === 11 && /^\d+$/.test(account)) {
					return this.maskMobile(account)
				}
				if (account.length <= 4) {
					return account
				}
				return `${account.slice(0, 3)}****${account.slice(-4)}`
			},
			realnameText() {
				if (this.info.is_realname == 1 && this.info.realname) {
					return this.maskName(this.info.realname)
				}
				return '未认证'
			},
		},
		onShow() {
			if (this.hasLogin) {
				this.$store.dispatch("member/getInfo")
			}
		},
		methods: {
			maskMobile(value) {
				const mobile = String(value || '')
				if (mobile.length !== 11) {
					return mobile || '去绑定'
				}
				return `${mobile.slice(0, 3)}****${mobile.slice(7)}`
			},
			maskName(value) {
				const name = String(value || '')
				if (!name) {
					return '已认证'
				}
				if (name.length <= 1) {
					return name
				}
				return `${name.slice(0, 1)}*${name.slice(-1)}`
			},
			showComingSoon() {
				uni.showToast({
					title: '暂未开放',
					icon: 'none',
				})
			},
			openMobileConfirm() {
				if (!this.info.mobile) {
					this.$utils.navigate('/member/info/modify/mobile')
					return
				}
				this.showMobileConfirm = true
			},
			modifyPassword() {
				this.$utils.navigate(this.info.mobile ? '/member/info/modify/password' : '/member/info/modify/mobile')
			},
			modifyPayPassword() {
				this.$utils.navigate(this.info.mobile ? '/member/info/modify/pay_password' : '/member/info/modify/mobile')
			},
			closeMobileConfirm() {
				this.showMobileConfirm = false
			},
			confirmMobileChange() {
				this.closeMobileConfirm()
				this.$utils.navigate('/member/info/modify/mobile')
			},
			cancelCurrentAccount() {
				uni.showModal({
					title: '账号注销',
					content: '注销前需无进行中订单、余额收益和上架账号。注销后账号将无法继续登录，确定注销当前账号吗？',
					confirmText: '确认注销',
					confirmColor: '#dd3333',
					success: res => {
						if (!res.confirm) return
						uni.showLoading({
							title: '注销中',
							mask: true,
						})
						cancelAccount().then(result => {
							if (result.code == 200) {
								this.$store.commit("member/CLEAR_USER_INFO")
								uni.hideLoading()
								uni.showToast({
									title: '账号已注销',
									icon: 'none',
								})
								setTimeout(() => {
									uni.reLaunch({
										url: '/pages/auth/login',
									})
								}, 800)
							}
						}).catch(() => {
							uni.hideLoading()
						})
					},
				})
			},
		}
	}
</script>

<style lang="scss" scoped>
	.security-page {
		min-height: 100vh;
	}

	.security-group {
		margin-bottom: 14rpx;
		background-color: #ffffff;
	}

	.security-row {
		box-sizing: border-box;
		height: 100rpx;
		padding: 0 38rpx;
		background-color: #ffffff;
	}

	.security-label {
		flex-shrink: 0;
		line-height: 1;
	}

	.security-value-wrap {
		display: flex;
		align-items: center;
		justify-content: flex-end;
		min-width: 0;
	}

	.security-value {
		max-width: 500rpx;
		margin-right: 18rpx;
		overflow: hidden;
		font-size: 28rpx;
		line-height: 1;
		color: #777777;
		text-align: right;
		text-overflow: ellipsis;
		white-space: nowrap;
	}

	.security-row > .security-value {
		margin-right: 0;
	}

	.merchant-value {
		max-width: 420rpx;
	}

</style>
