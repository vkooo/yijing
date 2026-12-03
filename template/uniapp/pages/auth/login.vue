<template>
	<view class="auth-page">
		<u-navbar
			leftIcon="arrow-left"
			:fixed="false"
			:border="false"
			bgColor="#ffffff"
			@leftClick="leftClick"
		/>

		<view class="auth-wrap">
			<view class="auth-title-row">
				<view>
					<view class="auth-title">{{ isSmsLogin ? '手机号登录' : '账号登录' }}</view>
					<view v-if="isSmsLogin" class="auth-desc">未注册手机号验证通过后将自动注册</view>
					<view v-else class="auth-desc">请输入账号和密码登录</view>
				</view>
			</view>

			<view class="auth-form m-b-80">
				<block v-if="isSmsLogin">
					<view class="auth-input-row bb-1 flex-start-center">
						<text class="auth-country">+86</text>
						<input
							v-model="mobile"
							class="auth-input"
							type="number"
							maxlength="11"
							placeholder="请输入手机号"
							placeholder-class="auth-placeholder"
						/>
					</view>
					<view class="auth-input-row bb-1 flex-between-center">
						<input
							v-model="code"
							class="auth-input"
							type="number"
							maxlength="6"
							placeholder="请输入验证码"
							placeholder-class="auth-placeholder"
						/>
						<view class="auth-code-box flex-end-center">
							<text class="auth-code-btn" @click="getCode">{{ codeTips }}</text>
						</view>
					</view>
				</block>

				<block v-else>
					<view class="auth-input-row bb-1 flex-between-center">
						<input
							v-model="account"
							class="auth-input"
							type="text"
							placeholder="手机号/邮箱/账号"
							placeholder-class="auth-placeholder"
						/>
						<u-icon name="arrow-down" color="#666666" size="18" />
					</view>
					<view class="auth-input-row bb-1 flex-between-center">
						<input
							v-model="password"
							class="auth-input"
							:password="passwordHidden"
							type="text"
							placeholder="输入登录密码"
							placeholder-class="auth-placeholder"
						/>
						<u-icon
							:name="passwordHidden ? 'eye-off' : 'eye'"
							color="#999999"
							size="18"
							@click="passwordHidden = !passwordHidden"
						/>
					</view>
					<view class="auth-forget flex-end-center">
						<text @click="forgetPassword">忘记密码</text>
					</view>
				</block>
			</view>

			<view class="auth-agreement flex-start-center m-b-35">
				<u-checkbox-group :value="checked" @change="checked = $event">
					<u-checkbox shape="circle" name="1" size="15" />
				</u-checkbox-group>
				<view class="auth-agreement-text">
					我已阅读并同意
					<text class="auth-blue-link" @click="openAgreement('agreement_config_user', '用户协议')">用户协议</text>、
					<text class="auth-blue-link" @click="openAgreement('agreement_config_privacy', '隐私政策')">隐私政策</text>、
					<text class="auth-blue-link" @click="openAgreement('agreement_config_about', '产品服务协议')">产品服务协议</text>
				</view>
			</view>

			<button
				class="auth-primary-btn"
				:class="{ 'auth-btn-disabled': !canSubmit }"
				:disabled="!canSubmit"
				@click="submit"
			>登录</button>

			<button class="auth-outline-btn m-t-35" @click="toggleLoginMode">
				{{ isSmsLogin ? '账号登录' : '手机号登录' }}
			</button>


			<view v-if="showOtherLogin" class="auth-other-title">其他登录方式</view>
			<view v-if="showOtherLogin" class="auth-social-list flex-center">
				<view
					v-for="item in otherLoginList"
					:key="item.key"
					class="auth-social-item flex-column flex-align-center"
					@click="otherLogin(item)"
				>
					<view class="auth-social-circle flex-center">
						<image class="auth-social-img" :src="item.icon" mode="aspectFit" />
					</view>
				</view>
			</view>
		</view>

		<u-code
			ref="smsCode"
			:seconds="60"
			changeText="x秒后重新获取"
			endText="获取验证码"
			@change="codeTips = $event"
		/>
	</view>
</template>

<script>
import { mapState } from 'vuex'
import { getLoginSmsCode } from '@/api/auth.js'

export default {
	data() {
		return {
			mode: 'sms',
			checked: [],
			mobile: '',
			code: '',
			account: '',
			password: '',
			passwordHidden: true,
			codeTips: '获取验证码',
			otherLoginTypes: [
				{ key: 'wechat', icon: '/static/image/auth/wechat.png' },
				{ key: 'apple', icon: '/static/image/auth/apple.png' },
				{ key: 'qq', icon: '/static/image/auth/qq.png' },
				{ key: 'quick', icon: '/static/image/auth/mobile.png' }
			]
		}
	},
	computed: {
		isSmsLogin() {
			return this.mode === 'sms'
		},
		hasCheckedAgreement() {
			return this.checked.indexOf('1') > -1
		},
		canSubmit() {
			if (!this.hasCheckedAgreement) return false
			if (this.isSmsLogin) {
				return this.$u.test.mobile(this.mobile) && !this.$utils.isEmpty(this.code)
			}
			return !this.$utils.isEmpty(this.account) && !this.$utils.isEmpty(this.password)
		},
		getPlatform() {
			return getApp().globalData.platform
		},
		showOtherLogin() {
			return this.otherLoginList.length > 0
		},
		otherLoginList() {
			if (['wx_official', 'wx_mini'].indexOf(this.getPlatform) > -1) {
				return this.otherLoginTypes.filter(item => item.key === 'wechat')
			}
			if (['ios', 'android'].indexOf(this.getPlatform) > -1) {
				return this.otherLoginTypes.filter(item => ['apple', 'qq', 'quick'].indexOf(item.key) > -1)
			}
			return []
		},
		...mapState('member', ['hasLogin']),
		...mapState('website', ['website'])
	},
	onLoad() {
		if (this.hasLogin) {
			uni.reLaunch({
				url: '/pages/index/index'
			})
		}
	},
	methods: {
		leftClick() {
			this.$utils.reLaunch('/pages/index/index')
		},
		toggleLoginMode() {
			this.mode = this.isSmsLogin ? 'account' : 'sms'
		},
		getCode() {
			if (!this.$u.test.mobile(this.mobile)) {
				uni.$u.toast('请输入正确的手机号')
				return
			}
			if (!this.$refs.smsCode.canGetCode) {
				uni.$u.toast('倒计时结束后再发送')
				return
			}
			uni.showLoading({
				title: '正在获取验证码'
			})
			getLoginSmsCode({
				mobile: this.mobile
			}).then(res => {
				if (res.code === 200) {
					uni.$u.toast('验证码已发送')
					this.$refs.smsCode.start()
				}
				uni.hideLoading()
			}).catch(() => {
				uni.hideLoading()
			})
		},
		submit() {
			if (!this.canSubmit) return
			if (this.isSmsLogin) {
				this.$store.dispatch('member/loginBySms', {
					mobile: this.mobile,
					code: this.code
				})
				return
			}
			this.$store.dispatch('member/login', {
				account: this.account,
				password: this.password
			})
		},
		otherLogin(item) {
			if (item.key === 'wechat') {
				this.$store.dispatch('member/wxOauth')
				return
			}
			uni.$u.toast('暂未开放')
		},
		forgetPassword() {
			uni.$u.toast('请联系管理员重置密码')
		},
		ramLogin() {
			uni.$u.toast('请使用分配的机构账号登录')
		},
		openAgreement(configKey, title) {
			this.$utils.navigate('/pages/common/parse', {
				configKey,
				title
			})
		}
	}
}
</script>

<style lang="scss" scoped>
.auth-page{
	min-height: 100vh;
	background: #ffffff;
}

.auth-wrap{
	padding: 84rpx 50rpx 0;
}

.auth-title-row{
	margin-bottom: 92rpx;
}

.auth-title{
	font-size: 50rpx;
	line-height: 1.2;
	font-weight: 800;
	letter-spacing: 0;
}

.auth-desc{
	margin-top: 28rpx;
	font-size: 28rpx;
	line-height: 1.4;
	color: #999999;
}

.auth-blue-link{
	font-size: 26rpx;
	line-height: 1.4;
	color: #1976c9;
}

.auth-input-row{
	height: 104rpx;
}

.auth-input{
	flex: 1;
	height: 104rpx;
	font-size: 30rpx;
	line-height: 104rpx;
	color: #000;
}

.auth-placeholder{
	font-size: 30rpx;
	color: #d0d0d0;
}

.auth-country{
	margin-right: 34rpx;
	font-size: 32rpx;
	color: #000;
}

.auth-code-box{
	width: 230rpx;
	height: 48rpx;
	border-left: 1rpx solid #e1e1e1;
}

.auth-code-btn{
	font-size: 28rpx;
	color: #6f9bd6;
}

.auth-forget{
	height: 86rpx;
	font-size: 26rpx;
	color: #8c8c8c;
}

.auth-agreement-text{
	flex: 1;
	font-size: 25rpx;
	line-height: 1.6;
}

.auth-primary-btn,
.auth-outline-btn{
	width: 100%;
	height: 86rpx;
	padding: 0;
	font-size: 30rpx;
	line-height: 86rpx;
	text-align: center;
	border-radius: 14rpx;
}

.auth-primary-btn{
	color: #ffffff;
	background: #82aef2;
}

.auth-btn-disabled{
	color: rgba(255,255,255,.5) !important;
	background: #82aef2 !important;
}

.auth-outline-btn{
	background: #ffffff;
	border: 1rpx solid #dddddd;
}

.auth-ram-center{
	margin-top: 32rpx;
	text-align: center;
}

.auth-other-title{
	margin-top: 112rpx;
	margin-bottom: 40rpx;
	font-size: 26rpx;
	text-align: center;
	color: #999999;
}

.auth-social-list{
	width: 100%;
	align-items: flex-start;
}

.auth-social-item{
	margin: 0 16rpx;
}

.auth-social-circle{
	width: 82rpx;
	height: 82rpx;
	background: #f7f9fc;
	border-radius: 50%;
}

.auth-social-img{
	width: 44rpx;
	height: 44rpx;
}
</style>
