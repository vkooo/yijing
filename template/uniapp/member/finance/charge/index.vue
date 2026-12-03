<template>
	<view class="recharge-page">
		<u-navbar title="充值" :autoBack="true" :placeholder="true" bgColor="#ffffff">
			<view
				slot="right"
				class="fs-26"
				@click="$utils.navigate('/member/finance/charge/record')"
			>
				充值记录
			</view>
		</u-navbar>

		<view class="amount-card m-20 p-30 b-r-20">
			<view class="section-title fs-30 fw-600">充值金额</view>
			<view class="amount-grid m-t-28">
				<view
					v-for="(item, ind) in amountOptions"
					:key="item.id"
					class="amount-item flex-center fw-600"
					:class="{ active: index === ind }"
					@click="selectAmount(ind, item)"
				>
					<text class="amount-symbol">¥</text>{{ formatAmount(item.price) }}
				</view>
			</view>

			<view class="other-title fs-30 fw-600 m-t-50 m-b-10">其他金额</view>
			<view class="selected-amount flex-start-center">
				<text class="fs-36 fw-600 m-r-12">¥</text>
				<input
					v-model="customAmount"
					type="digit"
					class="custom-input fs-38 fw-600"
					placeholder="请输入充值金额"
					placeholder-class="selected-placeholder"
					@input="selectCustomAmount"
				/>
			</view>
		</view>

		<view class="payment-card m-20 p-lr-30 b-r-20">
			<view class="section-title fs-30 fw-600 p-t-30 p-b-12">选择支付方式</view>
			<view
				v-for="item in channels"
				:key="item.id"
				class="payment-row flex-between-center"
				@click="channelId = item.id"
			>
				<view class="flex-start-center">
					<u-image
						v-if="item.icon && isImageUrl(item.icon)"
						:src="item.icon"
						width="35px"
						height="35px"
						mode="aspectFit"
					/>
					<view v-else class="pay-icon flex-center" :class="item.provider">
						<u-icon
							:name="item.provider === 'wxpay' ? 'weixin-fill' : 'zhifubao'"
							size="30"
							color="#ffffff"
						/>
					</view>
					<view class="m-l-20">
						<view class="fs-30">{{ item.name }}</view>
						<view v-if="item.description" class="pay-description fs-24 m-t-8">
							{{ item.description }}
						</view>
					</view>
				</view>
				<view class="radio-icon flex-center" :class="{ selected: channelId === item.id }">
					<u-icon v-if="channelId === item.id" name="checkmark" size="15" color="#ffffff" />
				</view>
			</view>
			<vk-empty v-if="channels.length === 0" text="暂无可用支付方式" />
		</view>

		<view class="submit-area p-lr-40">
			<u-button
				type="primary"
				shape="circle"
				text="充值"
				:disabled="!canSubmit"
				:loading="submitting"
				@click="submitCharge"
			/>
			<view class="submit-tip fs-24 text-center m-t-20">
				充值如有延迟，请稍后查看充值记录
			</view>
		</view>
	</view>
</template>

<script>
	import { chargeInit, chargeSubmit } from '@/api/finance'
	import { handlePayment } from '@/utils/payment'
	import { getPlatform } from '@/utils/platform'

	export default {
		computed: {
			chargeAmount() {
				return this.obj.id ? Number(this.obj.price || 0) : Number(this.customAmount || 0)
			},
			canSubmit() {
				return this.chargeAmount > 0 && !!this.channelId
			}
		},
		data() {
			return {
				index: -1,
				obj: {},
				customAmount: '',
				amountOptions: [],
				channels: [],
				channelId: 0,
				submitting: false
			}
		},
		onLoad() {
			this.init()
		},
		methods: {
			init() {
				chargeInit().then(res => {
					if (res.code !== 200) return
					this.amountOptions = res.data.list || []
					this.channels = res.data.channels || []
					if (this.amountOptions.length) this.selectAmount(0, this.amountOptions[0])
					if (this.channels.length) this.channelId = this.channels[0].id
				})
			},
			selectAmount(index, item) {
				this.index = index
				this.obj = item
				this.customAmount = ''
			},
			selectCustomAmount(event) {
				this.index = -1
				this.obj = {}
				this.customAmount = event.detail.value
			},
			formatAmount(value) {
				const amount = Number(value || 0)
				return Number.isInteger(amount) ? amount : amount.toFixed(2)
			},
			isImageUrl(value) {
				return /^(https?:\/\/|\/)/i.test(value || '')
			},
			submitCharge() {
				if (!this.canSubmit || this.submitting) return
				const channel = this.channels.find(item => item.id === this.channelId)
				if (!channel) return
				const payment = {
					provider: channel.provider,
					channel_id: channel.id,
					env: getPlatform()
				}
				this.submitting = true
				chargeSubmit({
					...payment,
					ruleId: this.obj.id || null,
					amount: this.chargeAmount
				}).then(res => {
					handlePayment({ res, item: payment, vm: this })
				}).finally(() => {
					this.submitting = false
				})
			}
		}
	}
</script>

<style lang="scss" scoped>
	.recharge-page {
		min-height: 100vh;
		padding: 20rpx 0 210rpx;
		background: #f6f7fa;
	}

	.amount-card,
	.payment-card {
		background: #ffffff;
	}

	.amount-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 20rpx;
	}

	.amount-item {
		height: 112rpx;
		border: 2rpx solid transparent;
		border-radius: 14rpx;
		font-size: 34rpx;
		background: #fafafa;
	}

	.amount-item.active {
		border-color: var(--vk-primary);
		background: var(--vk-tag-active-bgColor);
		box-shadow: 0 10rpx 24rpx rgba(255, 0, 0, 0.14);
	}

	.amount-symbol {
		margin-right: 2rpx;
		font-size: 24rpx;
	}

	.selected-amount {
		height: 112rpx;
		border-bottom: 1rpx solid #eeeeee;
	}

	.custom-input {
		width: 100%;
		height: 112rpx;
		font-weight: 600;
	}

	.selected-placeholder,
	.pay-description,
	.submit-tip {
		color: #aaaaaa;
	}

	.payment-row {
		min-height: 116rpx;
		padding: 14rpx 0;
		border-bottom: 1rpx solid #f2f2f2;
	}

	.payment-row:last-child {
		border-bottom: 0;
	}

	.pay-icon {
		width: 76rpx;
		height: 76rpx;
		border-radius: 12rpx;
		background: #1677ff;
	}

	.pay-icon.wxpay {
		background: #18bf45;
	}

	.radio-icon {
		width: 42rpx;
		height: 42rpx;
		border: 3rpx solid #d8d8d8;
		border-radius: 50%;
	}

	.radio-icon.selected {
		border-color: var(--vk-primary);
		background: var(--vk-primary);
	}

	.submit-area {
		position: fixed;
		left: 0;
		right: 0;
		bottom: 0;
		padding-top: 24rpx;
		padding-bottom: calc(24rpx + env(safe-area-inset-bottom));
		background: #ffffff;
		box-shadow: 0 -6rpx 24rpx rgba(0, 0, 0, 0.04);
	}
</style>
