<template>
	<view class="balance-page">
		<u-navbar
			title="我的余额"
			:autoBack="true"
			:placeholder="true"
			bgColor="#ffffff"
		/>

		<view class="balance-main flex-column-center flex-align-center">
			<view class="fs-32">账户余额</view>
			<view class="balance-value fw-500">
				<text class="currency">¥</text>{{ money }}
			</view>
			<view
				class="detail-link flex-center fs-28"
				@click="$utils.navigate('/member/finance/balanceLog')"
			>
				余额明细
				<u-icon name="arrow-right" size="15" color="#999999" />
			</view>
		</view>

		<view class="balance-actions m-lr-100">
			<u-button
				type="primary"
				text="充值"
				shape="circle"
				@click="$utils.navigate('/member/finance/charge/index')"
			/>
			<u-button
				class="m-t-30"
				text="提现"
				shape="circle"
				:customStyle="withdrawButtonStyle"
				@click="$utils.navigate('/member/finance/withdraw/index')"
			/>
			<view class="security-tip flex-center fs-26 m-t-55">
				<u-icon name="lock-fill" size="17" color="#35b94b" />
				<text class="m-l-10">账户资金安全保障</text>
			</view>
		</view>
	</view>
</template>

<script>
	import { mapState } from 'vuex'

	export default {
		computed: {
			...mapState('member', ['info']),
			money() {
				return Number(this.info.money || 0).toFixed(2)
			},
			withdrawButtonStyle() {
				return {
					color: '#222222',
					background: '#ffffff',
					border: '1rpx solid #bdbdbd'
				}
			}
		}
	}
</script>

<style lang="scss" scoped>
	.balance-page {
		position: relative;
		min-height: 100vh;
		background: #ffffff;
	}

	.balance-main {
		padding-top: 190rpx;
	}

	.balance-value {
		margin: 42rpx 0 34rpx;
		font-size: 96rpx;
		line-height: 1;
		letter-spacing: -3rpx;
	}

	.currency {
		margin-right: 10rpx;
		font-size: 48rpx;
		letter-spacing: 0;
	}

	.detail-link,
	.security-tip {
		color: #999999;
	}

	.balance-actions {
		position: absolute;
		left: 0;
		right: 0;
		bottom: calc(100rpx + env(safe-area-inset-bottom));
	}
</style>
