<template>
	<view class="member-page">
		<view class="profile-band">
			<view class="profile-top p-lr-30" :style="{ paddingTop: capsuleHeight }">
				<view class="user-row flex-align-center">
					<view class="avatar-shell flex-center" @click="getInfo">
						<u-avatar :src="avatarSrc" shape="circle" size="64" />
					</view>
					<view class="user-main" @click="getInfo">
						<view class="nickname u-line-1 fs-34 fw-700">
							{{ hasLogin ? info.nickname : '点击登录' }}
						</view>
						<view class="user-id fs-24 m-t-14">
							{{ hasLogin ? `ID：${info.id}` : '登录后查看个人资产与订单' }}
						</view>
					</view>
					<view class="setting-button flex-center" @click="$utils.navigate('/member/setting')">
						<u-icon name="setting-fill" size="24" color="#333333" />
					</view>
				</view>
			</view>
		</view>

		<view class="content-wrap">
			<view class="panel asset-panel b-r-22">
				<view class="panel-head flex-between-center p-lr-30">
					<view class="panel-title flex-start-center fs-30 fw-700">
						<image class="asset-head-icon m-r-16" src="/static/image/icon/member-balance.png" mode="aspectFit" />
						我的资产
					</view>
					<view class="panel-more flex-center fs-24" @click="$utils.navigate('/member/finance/balance')">
						查看资产
						<u-icon name="arrow-right" size="14" color="#999999" />
					</view>
				</view>
				<view class="asset-grid">
					<view class="asset-item text-center" @click="$utils.navigate('/member/finance/balance')">
						<view class="asset-label fs-26">余额</view>
						<view class="asset-value fs-34 fw-700 m-t-18">{{ hasLogin ? formatMoney(info.money) : '--' }}</view>
					</view>
					<view class="asset-item text-center" @click="$utils.navigate('/member/finance/scoreLog')">
						<view class="asset-label fs-26">积分</view>
						<view class="asset-value fs-34 fw-700 m-t-18">{{ hasLogin ? Number(info.score || 0) : '--' }}</view>
					</view>
					<view class="asset-item text-center" @click="$utils.navigate('/member/bankcard/index')">
						<view class="asset-label fs-26">银行卡</view>
						<view class="asset-value fs-34 fw-700 m-t-18">{{ hasLogin ? Number(info.bankcard_count || 0) : '--' }}</view>
					</view>
				</view>
			</view>

			<view class="panel order-panel b-r-22 m-t-20">
				<view class="panel-head flex-between-center p-lr-30">
					<view class="panel-title flex-start-center fs-30 fw-700">我的订单</view>
					<text class="panel-more fs-24">订单状态</text>
				</view>
				<view class="order-grid p-lr-15 p-b-30">
					<view v-for="item in orderMenus" :key="item.name" class="order-item text-center">
						<view class="order-icon flex-center">
							<image :src="item.icon" mode="aspectFit" />
						</view>
						<view class="fs-24 m-t-14">{{ item.name }}</view>
					</view>
				</view>
			</view>

			<view class="panel service-panel b-r-22 m-t-20">
				<view class="panel-head flex-between-center p-lr-30">
					<view class="panel-title flex-start-center fs-30 fw-700">常用功能</view>
				</view>
				<view class="service-grid p-lr-20 p-b-30">
					<view
						v-for="item in serviceMenus"
						:key="item.name"
						class="service-item text-center"
						@click="openService(item)"
					>
						<image class="service-icon" :src="item.icon" mode="aspectFit" />
						<view class="service-name fs-25 m-t-16">{{ item.name }}</view>
					</view>
				</view>
			</view>
		</view>

		<vk-tabbar />
	</view>
</template>

<script>
	import { mapState } from 'vuex'

	export default {
		computed: {
			...mapState('member', ['info', 'hasLogin']),
			capsuleHeight() {
				let top = '24px'
				// #ifdef MP
				top = getApp().globalData.capsuleHeight
				// #endif
				return top
			},
			avatarSrc() {
				return this.info.avatar || '/static/logo.png'
			}
		},
		data() {
			return {
				orderMenus: [
					{ name: '待支付', icon: '/static/image/icon/21.png' },
					{ name: '待发货', icon: '/static/image/icon/11.png' },
					{ name: '待收货', icon: '/static/image/icon/10.png' },
					{ name: '待评价', icon: '/static/image/icon/22.png' },
					{ name: '退款/售后', icon: '/static/image/icon/9.png' }
				],
				serviceMenus: [
					{ name: '余额记录', icon: '/static/image/icon/member-balance.png', url: '/member/finance/balanceLog' },
					{ name: '联系客服', icon: '/static/image/icon/member-service.png', url: '/pages/customer-service/index' },
					{ name: '隐私政策', icon: '/static/image/icon/member-privacy.png', url: '/pages/help/privacyPolicy' },
					{ name: '用户协议', icon: '/static/image/icon/member-agreement.png', url: '/pages/help/userAgreement' }
				]
			}
		},
		onShow() {
			if (this.hasLogin) this.$store.dispatch('member/getInfo')
		},
		methods: {
			getInfo() {
				if (!this.hasLogin) {
					this.$utils.navigate('/pages/auth/login')
					return
				}
				this.$utils.navigate('/member/info/index')
			},
			openService(item) {
				if (item.url) this.$utils.navigate(item.url)
			},
			formatMoney(value) {
				return Number(value || 0).toFixed(2)
			}
		}
	}
</script>

<style lang="scss" scoped>
	.member-page {
		min-height: 100vh;
		background: #f5f6f8;
	}

	.profile-band {
		height: 310rpx;
		background: url('/static/image/user/userBg.png') center top / cover no-repeat;
	}

	.user-row {
		display: grid;
		grid-template-columns: 126rpx minmax(0, 1fr) 74rpx;
		column-gap: 20rpx;
		height: 190rpx;
	}

	.avatar-shell {
		width: 126rpx;
		height: 126rpx;
		border-radius: 50%;
		background: rgba(255,255,255,.55);
		box-shadow: 0 10rpx 24rpx rgba(156, 102, 42, .1);
	}

	.user-main {
		min-width: 0;
	}

	.nickname {
		color: #202020;
	}

	.user-id,
	.asset-label,
	.panel-more {
		color: #8f8176;
	}

	.setting-button {
		width: 74rpx;
		height: 74rpx;
	}

	.content-wrap {
		margin-top: -54rpx;
		padding: 0 20rpx calc(140rpx + env(safe-area-inset-bottom));
	}

	.panel {
		background: #ffffff;
		box-shadow: 0 8rpx 28rpx rgba(35, 39, 46, .035);
	}

	.panel-head {
		height: 94rpx;
	}

	.asset-panel {
		overflow: hidden;
		border-radius: 28rpx !important;
	}

	.asset-panel .panel-head {
		height: 108rpx;
	}

	.asset-head-icon {
		width: 52rpx;
		height: 52rpx;
	}

	.asset-grid {
		position: relative;
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		padding: 30rpx 0 40rpx;

		&::before {
			content: '';
			position: absolute;
			top: 0;
			left: 60rpx;
			right: 60rpx;
			height: 1rpx;
			background: #f6f6f6;
		}
	}

	.asset-item {
		position: relative;
	}

	.asset-item + .asset-item::before {
		content: '';
		position: absolute;
		top: 50%;
		left: 0;
		width: .5px;
		height: 52rpx;
		background: #f6f6f6;
		transform: translateY(-50%);
	}

	.order-grid {
		display: grid;
		grid-template-columns: repeat(5, 1fr);
	}

	.order-icon {
		width: 64rpx;
		height: 64rpx;
		margin: 0 auto;

		image {
			width: 58rpx;
			height: 58rpx;
		}
	}

	.service-grid {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
	}

	.service-icon {
		width: 68rpx;
		height: 68rpx;
	}

	.service-name {
		white-space: nowrap;
	}

</style>
