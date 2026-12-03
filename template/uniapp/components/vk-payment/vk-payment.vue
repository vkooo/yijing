<template>
	<u-popup :show="show" mode="bottom" :closeable="true" @close="show = false">
		<view>
			<view class="pop_title p-20 ">
				确认付款
			</view>
		</view>
		<view class="pop_money p-t-10 p-b-10">
			¥{{data.amount}}
		</view>
		<view class="p-20">
			<u-radio-group v-model="value" placement="column">
				<view class="pay_radio_dis p-b-30" v-for="item in channel_list" @click="value = item.id">
					<view class="pay_wx_dis">
						<view>
							<u-image v-if="item.icon && isImageUrl(item.icon)" :src="item.icon" width="30px" height="30px" mode="aspectFit" />
							<u-icon v-else :name="item.icon" size="30px" :color="item.color" />
						</view>
						<view class="pay_wx_title">
							<view>{{item.title}}</view>
							<view class="pay_wx_info p-t-5">{{item.info}}</view>
						</view>
					</view>
					<u-radio activeColor="#d09447" :name="item.id" />
				</view>
			</u-radio-group>
			
			<view class="p-t-30">
				<u-button type="primary" 
				text="确认支付" 
				shape="circle"
				:disabled="value === 0"
				@click="click"
				></u-button>
			</view>
			
		</view>
	</u-popup>
</template>

<script>
	import {
		mapState, mapGetters
	} from "vuex"
	import { getPlatform } from "@/utils/platform"
	export default {
		computed: {
			...mapState(["website"]),
			channel_list(){
				if(!this.website.website.paylist)
					return []
				return this.website.website.paylist.map(item => ({
					...item,
					title: item.name,
					info: item.description || '',
					icon: item.icon || (item.provider === 'wxpay' ? 'weixin-fill' : 'zhifubao'),
					color: item.provider === 'wxpay' ? '#2ba360' : '#1e70f9'
				}))
			}
		},
		data() {
			return {
				show: false,
				value: 0,
				data: {}
			}
		},
		methods:{
			isImageUrl(value) {
				return /^(https?:\/\/|\/)/i.test(value || '')
			},
			pay(data){
				this.show = true;
				this.data = data
			},
			click(){
				const channel = this.channel_list.find(item => item.id == this.value)
				this.$emit('click', {
					provider: channel.provider,
					channel_id: channel.id,
					env: getPlatform(),
				})
			},
		}
	}
</script>


<style lang="scss" scoped>
.pop_title{
		text-align: center;
	}
	.pop_money{
		font-weight: bold;
		font-size:60rpx;
		text-align: center;
	}
	.pay_radio_dis{
		display: flex;
		justify-content: space-between;
		
		.pay_wx_dis{
			display: flex;
			align-items: center;
			
			.pay_wx_title{
				margin-left: 20rpx;
				font-size: 30rpx;
				
				.pay_wx_info{
					color: #989898;
					font-size: 26rpx;
				}
			}
		}
	}
</style>
