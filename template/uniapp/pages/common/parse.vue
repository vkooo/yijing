<template>
	<view class="parse-page ql-snow">
		<view class="ql-editor">
			<u-parse :content="content" @preview="preview" @navigate="navigate" noData="正在加载中..." />
		</view>
	</view>
</template>

<script>
	import { configRichText } from "@/api/common"
	export default {
		onLoad(options) {
			if (options.title) {
				const title = decodeURIComponent(options.title)
				uni.setNavigationBarTitle({ title })
				this.title = title
			}
			if(options.configKey){
				configRichText(options.configKey).then(res=>{
					this.content = res.data
				})
			}
		},
		data() {
			return {
				title: "",
				content: ""
			}
		},
		methods: {
			back() {
				uni.navigateBack()
			},
			preview() {},
			navigate() {},
			formatFullTime(value) {
				if (!value) return ""
				const text = String(value)
				const match = text.match(/(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/)
				if (!match) return text
				return `${match[1]}-${match[2]}-${match[3]} ${match[4]}:${match[5]}`
			},
			formatDate(value) {
				if (!value) return ""
				const text = String(value)
				const match = text.match(/(\d{4})-(\d{2})-(\d{2})/)
				if (!match) return text
				return `${match[1]}-${match[2]}-${match[3]}`
			},
		},
	}
</script>

<style lang="scss" scoped>
	.parse-page{
		background: #ffffff;
		min-height: 100vh;
		padding: 12px 15px;
	}
</style>
