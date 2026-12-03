<template>
	<view>
		<u-gap height="50"/>
		<u-empty
			:text="text"
			icon="/static/image/empty.png"
		/>
	</view>
</template>

<script>
	export default {
		props: {
			text: {
				type: String,
				default: () => "数据为空"
			},
		},
	}
</script>

<style>
</style>