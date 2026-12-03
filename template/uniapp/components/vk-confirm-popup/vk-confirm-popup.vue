<template>
	<u-popup :show="show" mode="center" :round="round" :closeOnClickOverlay="closeOnClickOverlay" @close="handleClose">
		<view class="vk-confirm-popup p-lr-48 p-t-48 p-b-44">
			<view class="confirm-title fs-36 fw-600 text-center">{{ title }}</view>
			<view class="confirm-content fs-30 text-center m-t-36">{{ content }}</view>
			<view class="confirm-actions flex-between-center flex-gap-40 m-t-45">
				<view class="confirm-btn confirm-btn--cancel flex-center fs-32 fw-500" @click="handleCancel">{{ cancelText }}</view>
				<view class="confirm-btn confirm-btn--confirm flex-center fs-32 fw-500" style="background: var(--vk-primary);" @click="handleConfirm">{{ confirmText }}</view>
			</view>
		</view>
	</u-popup>
</template>

<script>
	export default {
		name: "vk-confirm-popup",
		props: {
			show: {
				type: Boolean,
				default: false,
			},
			title: {
				type: String,
				default: "提示",
			},
			content: {
				type: String,
				default: "",
			},
			cancelText: {
				type: String,
				default: "取消",
			},
			confirmText: {
				type: String,
				default: "确定",
			},
			round: {
				type: [Number, String],
				default: 32,
			},
			closeOnClickOverlay: {
				type: Boolean,
				default: true,
			},
		},
		methods: {
			handleClose() {
				this.$emit("close")
				this.$emit("update:show", false)
			},
			handleCancel() {
				this.$emit("cancel")
				this.handleClose()
			},
			handleConfirm() {
				this.$emit("confirm")
			},
		},
	}
</script>

<style lang="scss" scoped>
	.vk-confirm-popup {
		width: 630rpx;
		box-sizing: border-box;
		background: #ffffff;
		border-radius: 32rpx;
	}

	.confirm-title {
		color: #000;
	}

	.confirm-content {
		color: #666666;
	}

	.confirm-btn {
		width: 270rpx;
		height: 82rpx;
		border-radius: 44rpx;
		color: #000;
	}

	.confirm-btn--cancel {
		background: #f2f2f2;
	}

	.confirm-btn--confirm {
		color: #ffffff;
	}
</style>
