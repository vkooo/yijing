<template>
	<view class="realname-page">
		<u-navbar title="实名认证" :autoBack="true" :placeholder="true" />

		<view class="realname-content p-t-70 p-lr-28">
			<view class="identity-illustration flex-center b-r-14">
				<view class="identity-avatar m-r-28">
					<view class="identity-head" />
					<view class="identity-body" />
				</view>
				<view class="identity-lines">
					<view class="identity-line identity-line--short" />
					<view class="identity-line" />
					<view class="identity-line" />
				</view>
			</view>

			<view class="policy-text m-t-52 m-lr-18 fs-29">
				根据国家相关政策要求，为保证服务的正常使用，请您完成实名认证。
			</view>

			<view class="identity-card m-t-70 p-t-30 p-lr-24 p-b-14 b-r-18">
				<view class="privacy-text p-b-28 fs-28">请使用真实身份信息认证，此信息仅用于身份验证，平台将严格保密。</view>
				<view class="identity-field flex flex-align-center">
					<text class="identity-label flex-shrink-0 fs-30">真实姓名</text>
					<input class="identity-input flex-grow-1 fs-29" v-model="form.realname" :disabled="isLocked" placeholder="请输入姓名" placeholder-class="identity-placeholder" />
				</view>
				<view class="identity-field flex flex-align-center">
					<text class="identity-label flex-shrink-0 fs-30">身份证号</text>
					<input class="identity-input flex-grow-1 fs-29" v-model="form.idcard" :disabled="isLocked" maxlength="18" placeholder="请输入身份证号" placeholder-class="identity-placeholder" />
				</view>
				<view v-if="form.status == 3" class="reject-reason p-t-14 p-b-18 fs-25">驳回原因：{{ form.remark }}</view>
			</view>
		</view>

		<view class="submit-wrap">
			<u-button type="primary" shape="circle" :disabled="disabled" :text="submit_text" @click="submit" />
		</view>
	</view>
</template>

<script>
	import { getRealname, setRealname } from '@/api/member.js';
	
	import {
		mapState
	} from "vuex"
	
	export default {
		computed: {
			...mapState('member', ["hasLogin", "info"]),
			isLocked() {
				return this.info.is_realname == 1 || this.form.status == 1 || this.form.status == 2
			},
			disabled(){
				if(this.info.is_realname == 1) return true
				if(this.form.status == 1 || this.form.status == 2) return true
				if(!this.form.realname || !this.form.idcard) return true
				return false
			},
			submit_text(){
				if(this.info.is_realname == 1)
					return "实名认证完成"
				if(this.form.status == 1)
					return "正在审核中"
				if(this.form.status == 2)
					return "实名认证完成"
				if(this.form.status == 3)
					return "已驳回，重新提交"
					
				return "提交认证"
			}
		},
		data() {
			return {
				form: {},
			}
		},
		mounted() {
			this.init()
		},
		methods: {
			init(){
				const that = this
				getRealname().then(res=>{
					if(res.code == 200 && res.data){
						that.form = res.data
					}
				})
			},
			// 提交实名认证
			submit(){
				const that = this
				uni.showLoading({
					title: '加载中',
				});
				setRealname(this.form).then(res=>{
					this.$u.toast(res.msg)
					return this.$store.dispatch('member/getInfo')
				}).then(() => that.init()).finally(() => {
					uni.hideLoading()
				})
			},
		}
	}
</script>

<style lang="scss" scoped>
	.realname-page {
		box-sizing: border-box;
		min-height: 100vh;
		padding-bottom: 150rpx;
	}
	.identity-illustration {
		box-sizing: border-box;
		width: 300rpx;
		height: 174rpx;
		margin: 0 auto;
		background: linear-gradient(135deg, #e8f6ff, #d8efff);
		border: 1rpx solid #bcdff5;
		box-shadow: 0 8rpx 24rpx rgba(52, 148, 234, 0.14);
	}
	.identity-avatar {
		position: relative;
		width: 92rpx;
		height: 104rpx;
	}
	.identity-head {
		width: 54rpx;
		height: 54rpx;
		margin: 0 auto;
		background: #409eff;
		border-radius: 50%;
	}
	.identity-body {
		position: absolute;
		bottom: 0;
		left: 0;
		width: 92rpx;
		height: 54rpx;
		background: #409eff;
		border-radius: 54rpx 54rpx 14rpx 14rpx;
	}
	.identity-lines {
		width: 124rpx;
	}
	.identity-line {
		height: 14rpx;
		margin-top: 18rpx;
		background: #409eff;
		border-radius: 5rpx;
	}
	.identity-line:first-child {
		margin-top: 0;
	}
	.identity-line--short {
		width: 58rpx;
	}
	.policy-text {
		line-height: 1.75;
		color: #444444;
	}
	.identity-card {
		background: #ffffff;
	}
	.privacy-text {
		line-height: 1.7;
		color: #555555;
	}
	.identity-field {
		height: 100rpx;
	}
	.identity-label {
		width: 180rpx;
	}
	.identity-input {
		text-align: right;
	}
	.identity-placeholder {
		color: #b8b8b8;
	}
	.reject-reason {
		color: #f56c6c;
	}
</style>
