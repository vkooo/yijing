<template>
	<view class="withdraw-page">
		<u-navbar title="提现" :autoBack="true" :placeholder="true" bgColor="#ffffff">
			<view
				slot="right"
				class="fs-26"
				@click="$utils.navigate('/member/finance/withdraw/record')"
			>
				提现记录
			</view>
		</u-navbar>

		<view class="amount-card m-20 m-t-0 p-30 b-r-20">
			<view class="section-title fs-32 fw-600">提现金额</view>
			<view class="amount-grid m-t-28">
				<view
					v-for="item in list"
					:key="item.id"
					class="amount-item flex-center fw-600"
					:class="{ active: ruleId === item.id, disabled: item.price > balance }"
					@click="selectAmount(item)"
				>
					<text class="amount-symbol">¥</text>{{ formatAmount(item.price) }}
				</view>
			</view>

			<view class="custom-title fs-30 fw-600 m-t-50">其他金额</view>
			<view class="custom-amount flex-between-center">
				<view class="flex-start-center flex-grow-1">
					<text class="fs-36 fw-600 m-r-12">¥</text>
					<input
						v-model="customAmount"
						type="digit"
						class="amount-input fs-38 fw-600"
						placeholder="请输入提现金额"
						placeholder-class="amount-placeholder"
						@input="selectCustomAmount"
					/>
				</view>
				<text class="all-button fs-28" @click="selectAll">全部提现</text>
			</view>
			<view class="available fs-24 m-t-18">可提现余额 ¥{{ balance.toFixed(2) }}</view>
		</view>

		<view class="method-card m-20 p-lr-30 b-r-20">
			<view class="section-title fs-32 fw-600 p-t-30 p-b-12">提现至</view>
			<view
				v-for="item in methods"
				:key="item.value"
				class="method-row flex-between-center"
				@click="handleMethodClick(item)"
			>
				<view class="flex-start-center">
					<image class="method-icon" :src="item.icon" mode="aspectFit" />
					<view class="m-l-20">
						<view class="fs-30">{{ item.label }}</view>
						<view class="method-description fs-24 m-t-8">
							{{ isMethodBound(item) ? item.description : '未绑定，点击去绑定' }}
						</view>
					</view>
				</view>
				<view v-if="isMethodBound(item)" class="radio-icon flex-center" :class="{ selected: withdrawMethod === item.value }">
					<u-icon v-if="withdrawMethod === item.value" name="checkmark" size="15" color="#ffffff" />
				</view>
				<view v-else class="bind-link flex-center fs-24">
					去绑定
					<u-icon name="arrow-right" size="13" color="var(--vk-primary)" />
				</view>
			</view>
			<vk-empty v-if="methods.length === 0" text="暂无可用提现方式" />
		</view>

		<view v-if="amount" class="arrival-card flex-between-center m-20 p-30 b-r-20">
			<text class="fs-28">预计到账</text>
			<view class="text-right">
				<view class="arrival-amount fs-32 fw-600">¥{{ actualAmount }}</view>
				<view v-if="withdrawObj.fee_rate" class="fs-24 fee-tip m-t-6">
					已扣除{{ withdrawObj.fee_rate }}%手续费
				</view>
			</view>
		</view>

		<view v-if="withdrawObj.desc && withdrawObj.desc.length" class="notice m-lr-30 m-t-30">
			<view class="fs-26 m-b-12">提现说明</view>
			<view v-for="(item, index) in withdrawObj.desc" :key="index" class="fs-24 notice-item">
				{{ index + 1 }}. {{ item }}
			</view>
		</view>

		<view class="submit-area p-lr-40">
			<u-button
				type="primary"
				shape="circle"
				text="确认提现"
				:disabled="!canSubmit"
				:loading="submitting"
				@click="submitWithdraw"
			/>
		</view>
	</view>
</template>

<script>
	import { mapState, mapGetters } from 'vuex'
	import { withdrawInit, withdrawSubmit } from '@/api/finance'

	export default {
		computed: {
			...mapState('member', ['info']),
			...mapGetters('website', ['withdrawObj']),
			balance() {
				return Number(this.info.money || 0)
			},
			actualAmount() {
				const feeRate = Number(this.withdrawObj.fee_rate || 0)
				return (Number(this.amount || 0) * (1 - feeRate / 100)).toFixed(2)
			},
			canSubmit() {
				const amount = Number(this.amount || 0)
				const method = this.methods.find(item => item.value === this.withdrawMethod)
				return amount > 0 && amount <= this.balance && !!method && this.isMethodBound(method)
			},
			accountPage() {
				return this.methods.find(item => item.value === this.withdrawMethod) || {}
			}
		},
		data() {
			return {
				list: [],
				amount: null,
				customAmount: '',
				ruleId: null,
				withdrawMethod: 0,
				submitting: false,
				methods: [
					{
						label: '支付宝',
						value: 1,
						page: '/member/info/modify/aliaccount',
						icon: '/static/image/icon/alipay.png',
						description: '提现至已绑定的支付宝账户'
					},
					{
						label: '银行卡',
						value: 2,
						page: '/member/bankcard/index',
						icon: '/static/image/icon/bankcard.png',
						description: '提现至默认银行卡'
					}
				]
			}
		},
		onLoad() {
			this.init()
		},
		onShow() {
			this.$store.dispatch('member/getInfo')
		},
		methods: {
			init() {
				withdrawInit().then(res => {
					if (res.code !== 200) return
					this.list = (res.data.list || []).map(item => ({
						...item,
						price: Number(item.price)
					}))
					this.methods = this.safeMethodCheck(this.methods, res.data.methods)
					const boundMethod = this.methods.find(item => this.isMethodBound(item))
					this.withdrawMethod = boundMethod ? boundMethod.value : 0
				})
			},
			safeMethodCheck(methods, targetValues) {
				if (!Array.isArray(targetValues)) return []
				return methods.filter(item => [1, 2].includes(item.value) && targetValues.includes(item.value))
			},
			isMethodBound(item) {
				if (item.value === 1) return !!this.info.ali_account
				if (item.value === 2) return Number(this.info.bankcard_count || 0) > 0
				return false
			},
			handleMethodClick(item) {
				if (!this.isMethodBound(item)) {
					this.$utils.navigate(item.page)
					return
				}
				this.withdrawMethod = item.value
			},
			selectAmount(item) {
				if (item.price > this.balance) return
				this.ruleId = item.id
				this.amount = item.price
				this.customAmount = ''
			},
			selectCustomAmount(event) {
				this.ruleId = null
				this.amount = Number(event.detail.value || 0)
			},
			selectAll() {
				this.ruleId = null
				this.amount = this.balance
				this.customAmount = this.balance.toFixed(2)
			},
			formatAmount(value) {
				const amount = Number(value || 0)
				return Number.isInteger(amount) ? amount : amount.toFixed(2)
			},
			submitWithdraw() {
				if (!this.canSubmit || this.submitting) return
				this.submitting = true
				withdrawSubmit({
					ruleId: this.ruleId,
					amount: this.amount,
					method: this.withdrawMethod
				}).then(res => {
					this.$u.toast(res.msg)
					if (res.code === 200) {
						this.$store.dispatch('member/getInfo')
					}
				}).finally(() => {
					this.submitting = false
				})
			}
		}
	}
</script>

<style lang="scss" scoped>
	.withdraw-page {
		min-height: 100vh;
		padding: 20rpx 0 210rpx;
		background: #f6f7fa;
	}

	.amount-card,
	.method-card,
	.arrival-card {
		background: #ffffff;
	}

	.amount-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 20rpx;
	}

	.amount-item {
		height: 100rpx;
		border: 2rpx solid transparent;
		border-radius: 14rpx;
		font-size: 32rpx;
		background: #fafafa;
	}

	.amount-item.active {
		border-color: var(--vk-primary);
		background: var(--vk-tag-active-bgColor);
	}

	.amount-item.disabled {
		color: #cccccc;
		background: #f7f7f7;
	}

	.amount-symbol {
		margin-right: 2rpx;
		font-size: 23rpx;
	}

	.custom-amount {
		height: 112rpx;
		border-bottom: 1rpx solid #eeeeee;
	}

	.amount-input {
		width: 100%;
		height: 112rpx;
	}

	.all-button,
	.arrival-amount,
	.bind-link {
		color: var(--vk-primary);
	}

	.available,
	.method-description,
	.fee-tip,
	.notice {
		color: #999999;
	}

	.method-row {
		min-height: 116rpx;
		padding: 14rpx 0;
		border-bottom: 1rpx solid #f2f2f2;
	}

	.method-row:last-child {
		border-bottom: 0;
	}

	.method-icon {
		width: 76rpx;
		height: 76rpx;
		border-radius: 12rpx;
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

	.notice-item {
		line-height: 1.8;
	}

	.submit-area {
		position: fixed;
		left: 0;
		right: 0;
		bottom: 0;
		padding-top: 24rpx;
		padding-bottom: calc(20rpx + env(safe-area-inset-bottom));
		background: #ffffff;
		box-shadow: 0 -6rpx 24rpx rgba(0, 0, 0, 0.04);
	}
</style>
