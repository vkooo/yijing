<template>
	<view class="detail-page">
		<u-navbar title="余额明细" :autoBack="true" :placeholder="true" bgColor="#ffffff" />

		<u-sticky bgColor="#ffffff">
			<u-tabs
				:list="tabList"
				:scrollable="false"
				:current="current"
				lineColor="var(--vk-primary)"
				activeStyle="font-weight: 600; color: #222222"
				@change="changeType"
			/>

			<view class="filter-bar flex-between-center p-lr-25">
				<picker mode="date" fields="month" :value="month" @change="changeMonth">
					<view class="filter-select flex-start-center fs-28">
						{{ monthText }}
						<u-icon class="m-l-10" name="arrow-down" size="13" color="#999999" />
					</view>
				</picker>
				<view class="summary fs-24 text-right">
					<view>收入：¥{{ summary.income }}</view>
					<view>支出：¥{{ summary.expense }}</view>
				</view>
			</view>
		</u-sticky>

		<view v-if="list.length" class="record-list p-lr-25">
			<view v-for="item in list" :key="item.id" class="record-row flex-between-center">
				<view class="record-info flex-column-center">
					<view class="record-title fs-30 fw-600">{{ item.memo || item.action_text }}</view>
					<view v-if="item.order_id" class="record-order fs-24 m-t-10">{{ item.order_id }}</view>
					<view class="record-time fs-24 m-t-10">{{ item.created_at }}</view>
				</view>
				<view class="record-amount fs-32 fw-600" :class="{ income: Number(item.type) === 1 }">
					{{ Number(item.type) === 1 ? '+' : '-' }}¥{{ formatAmount(item.money) }}
				</view>
			</view>
			<u-loadmore :status="status" @loadmore="loadList" />
		</view>
		<vk-empty v-else />
	</view>
</template>

<script>
	import { moneyLog } from '@/api/finance'

	export default {
		data() {
			const now = new Date()
			const month = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`
			return {
				page: 1,
				list: [],
				status: 'loadmore',
				month,
				current: 0,
				summary: { income: '0.00', expense: '0.00' },
				tabList: [
					{ name: '全部', type: 0 },
					{ name: '收入', type: 1 },
					{ name: '支出', type: 2 }
				]
			}
		},
		computed: {
			monthText() {
				return this.month.replace('-', '.')
			}
		},
		onLoad() {
			this.getList()
		},
		onReachBottom() {
			this.loadList()
		},
		methods: {
			getList() {
				moneyLog({
					page: this.page,
					type: this.tabList[this.current].type,
					month: this.month
				}).then(res => {
					if (res.code !== 200) return
					const data = res.data || {}
					const rows = data.list || []
					this.list = this.page === 1 ? rows : this.list.concat(rows)
					this.summary = {
						income: this.formatAmount((data.summary || {}).income),
						expense: this.formatAmount((data.summary || {}).expense)
					}
					this.status = this.list.length >= Number(data.total || 0) ? 'nomore' : 'loadmore'
				})
			},
			loadList() {
				if (this.status !== 'loadmore') return
				this.status = 'loading'
				this.page += 1
				this.getList()
			},
			resetList() {
				this.page = 1
				this.list = []
				this.status = 'loadmore'
				this.getList()
			},
			changeType(item) {
				if (item.index === this.current) return
				this.current = item.index
				this.resetList()
			},
			changeMonth(event) {
				this.month = event.detail.value
				this.resetList()
			},
			formatAmount(value) {
				return Number(value || 0).toFixed(2)
			}
		}
	}
</script>

<style lang="scss" scoped>
	.detail-page {
		min-height: 100vh;
		background: #ffffff;
	}

	.filter-bar {
		height: 112rpx;
		border-top: 1rpx solid #f1f1f1;
		border-bottom: 1rpx solid #eeeeee;
	}

	.filter-select {
		min-width: 180rpx;
		height: 70rpx;
	}

	.summary {
		line-height: 1.5;
		color: #999999;
	}

	.record-row {
		min-height: 170rpx;
		border-bottom: 1rpx solid #eeeeee;
	}

	.record-title,
	.record-amount {
		color: #222222;
	}

	.record-order,
	.record-time {
		color: #999999;
	}

	.record-amount.income {
		color: var(--vk-primary);
	}
</style>
