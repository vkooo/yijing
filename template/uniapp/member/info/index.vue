<template>
	<view class="profile-page">
		<view class="profile-panel">
			<view class="profile-row flex-between-center avatar-row m-b-20" @click="upload">
				<text class="profile-label fs-30">头像</text>
				<image class="profile-avatar" :src="avatarSrc" mode="aspectFill" />
			</view>

			<view class="profile-row flex-between-center info-row" @click="$utils.navigate('/member/info/modify/nickname')">
				<text class="profile-label fs-30">ID</text>
				<view class="profile-value-wrap flex-end-center">
					<text class="profile-value">{{ info.id }}</text>
					<u-icon name="arrow-right" color="#b8b8b8" size="17" />
				</view>
			</view>

			<view class="profile-row flex-between-center info-row" @click="$utils.navigate('/member/info/modify/nickname')">
				<text class="profile-label fs-30">昵称</text>
				<view class="profile-value-wrap flex-end-center">
					<text class="profile-value">{{ nicknameText }}</text>
					<u-icon name="arrow-right" color="#b8b8b8" size="17" />
				</view>
			</view>

			<view class="profile-row flex-between-center info-row" @click="selectSex">
				<text class="profile-label fs-30">性别</text>
				<view class="profile-value-wrap flex-end-center">
					<text class="profile-value">{{ sexText }}</text>
					<u-icon name="arrow-right" color="#b8b8b8" size="17" />
				</view>
			</view>

			<view class="profile-row flex-between-center info-row" @click="$utils.navigate('/member/info/modify/birthday')">
				<text class="profile-label fs-30">出生日期</text>
				<view class="profile-value-wrap flex-end-center">
					<text class="profile-value">{{ birthdayText }}</text>
					<u-icon name="arrow-right" color="#b8b8b8" size="17" />
				</view>
			</view>

			<view class="profile-row flex-between-center info-row" @click="$utils.navigate('/member/address/index')">
				<text class="profile-label fs-30">收货地址</text>
				<view class="profile-value-wrap flex-end-center">
					<text class="profile-value">立即前往</text>
					<u-icon name="arrow-right" color="#b8b8b8" size="17" />
				</view>
			</view>
		</view>
	</view>
</template>

<script>
	import { setProfile } from '@/api/member.js';
	
	import {
		mapState
	} from "vuex"
	export default {
		computed: {
			...mapState('member', ["hasLogin", "info"]),
			avatarSrc() {
				return this.avatar || this.info.avatar || '/static/image/avatar.png'
			},
			nicknameText() {
				return this.info.nickname || '游客'
			},
			birthdayText() {
				return this.info.birthday || '未设置'
			},
			sexText() {
				const sex = this.info.sex !== undefined ? this.info.sex : this.info.gender
				if (sex === 1 || sex === '1' || sex === '男' || sex === 'male') {
					return '男'
				}
				if (sex === 2 || sex === '2' || sex === '女' || sex === 'female') {
					return '女'
				}
				return '女'
			},
		},
		data() {
			return {
				avatar: ""
			}
		},
		onLoad() {
			
		},
		onShow() {
			this.$store.dispatch("member/getInfo").then(res=>{
				this.avatar = this.info.avatar
			})
		},
		methods: {
			selectSex() {
				uni.showActionSheet({
					itemList: ['男', '女'],
					success: res => {
						const sex = res.tapIndex === 0 ? 1 : 2
						setProfile({ sex }).then(result => {
							if (result.code == 200) {
								this.$store.dispatch("member/getInfo")
								this.$u.toast("操作成功")
							}
						})
					},
				})
			},
			upload(){
				let that = this
				this.$upload.uploadImage({}, function(res) {
					let url = res.full_url
					setProfile({
						avatar: url
					}).then(res=>{
						that.avatar = url
						that.$forceUpdate()
					})
				})
			},
		}
	}
</script>

<style lang="scss" scoped>
	.profile-page {
		min-height: 100vh;
	}
	.profile-row {
		box-sizing: border-box;
		padding: 0 30rpx;
		background-color: #ffffff;
	}
	.avatar-row {
		height: 188rpx;
	}
	.info-row {
		height: 100rpx;
		border-bottom: 1rpx solid #f3f3f3;
	}
	.profile-label {
		flex-shrink: 0;
		line-height: 1;
	}
	.profile-avatar {
		width: 96rpx;
		height: 96rpx;
		border-radius: 50%;
		overflow: hidden;
		background-color: #f0f0f0;
	}
	.profile-value-wrap {
		min-width: 0;
	}
	.profile-value {
		max-width: 500rpx;
		margin-right: 16rpx;
		overflow: hidden;
		font-size: 28rpx;
		line-height: 1;
		color: #8a8a8a;
		text-align: right;
		text-overflow: ellipsis;
		white-space: nowrap;
	}
</style>
