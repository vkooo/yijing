<template>
	<view class="finance-record-page">
		<u-navbar title="提现记录" :autoBack="true" :placeholder="true" bgColor="#ffffff" />
		<u-sticky bgColor="#ffffff">
			<u-tabs
				:list="tabList"
				:scrollable="false"
				:current="current"
				lineColor="var(--vk-primary)"
				activeStyle="font-weight: 600; color: #222222"
				@change="change"
			/>
		</u-sticky>

		<view v-if="list.length" class="finance-record-list p-lr-25">
			<view v-for="item in list" :key="item.id" class="finance-record-row flex-between-center">
				<view class="finance-record-info flex-column-center">
					<view class="finance-record-title fs-30 fw-600">提现至{{ item.method_text }}</view>
					<view class="finance-record-order fs-24 m-t-10">{{ item.order_sn }}</view>
					<view class="finance-record-time fs-24 m-t-10">{{ item.created_at }}</view>
				</view>
				<view class="text-right">
					<view class="finance-record-amount fs-32 fw-600">-¥{{ formatAmount(item.real_amount) }}</view>
					<view class="finance-record-status fs-24 m-t-10" :class="statusClass(item.status)">
						{{ item.status_text }}
					</view>
				</view>
			</view>
			<u-loadmore :status="status" @loadmore="loadList" />
		</view>
		<vk-empty v-else />
	</view>
</template>

<script>
	import { withdrawLists } from '@/api/finance'

	export default {
		data() {
			return {
				page: 1,
				list: [],
				current: 0,
				status: 'loadmore',
				tabList: [
					{ name: '全部', value: 0 },
					{ name: '审核中', value: 1 },
					{ name: '已打款', value: 2 },
					{ name: '已驳回', value: 3 }
				]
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
				withdrawLists({ page: this.page, status: this.tabList[this.current].value }).then(res => {
					if (res.code !== 200) return
					const data = res.data || {}
					const rows = data.list || []
					this.list = this.page === 1 ? rows : this.list.concat(rows)
					this.status = this.list.length >= Number(data.total || 0) ? 'nomore' : 'loadmore'
				})
			},
			loadList() {
				if (this.status !== 'loadmore') return
				this.status = 'loading'
				this.page += 1
				this.getList()
			},
			change(item) {
				if (item.index === this.current) return
				this.current = item.index
				this.page = 1
				this.list = []
				this.status = 'loadmore'
				this.getList()
			},
			formatAmount(value) {
				return Number(value || 0).toFixed(2)
			},
			statusClass(status) {
				return Number(status) === 2 ? 'is-success' : Number(status) === 3 ? 'is-failed' : ''
			}
		}
	}
</script>
