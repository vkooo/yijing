<template>
	<view class="customer-service-container">
		<!-- 顶部导航 -->
		<u-navbar title="在线客服" :autoBack="true" bgColor="#ffffff" titleColor="#333" :placeholder="true" />

		<!-- {{scrollTop}} -->

		<!-- 聊天内容区域 -->
		<scroll-view scroll-y :scroll-top="scrollTop" :scroll-with-animation="enableScrollAnimation" class="chat-container"
			@scroll="handleScroll" @scrolltoupper="loadPrevPage" :upper-threshold="80"
			:enhanced="true" :show-scrollbar="false"
			:refresher-enabled="true" :refresher-triggered="refreshing" @refresherrefresh="onRefresh"
			:scroll-into-view="autoScrollId">
			<view class="chat-list">
				<!-- 加载更多提示 -->
				<view class="history-status" v-if="loading">
					<view class="history-status__inner flex-gap-10 loading">
						<u-loading-icon mode="circle" size="16" color="#3b82f6"></u-loading-icon>
						<text>正在加载更早消息...</text>
					</view>
				</view>
				<view class="history-status" v-else-if="messageList.length && !hasMore">
					<view class="history-status__inner flex-gap-10 done">
						<text>没有更多消息了</text>
					</view>
				</view>

				<!-- 系统消息 -->
				<view class="system-message" v-if="showDateTip">
					<text>{{ todayDate }}</text>
				</view>

				<!-- 消息列表 -->
				<view v-for="(item, index) in messageList" :id="getMessageDomId(item, index)" :key="index"
					:class="['message-item', isUserMessage(item)? 'user': 'service']">
					<view :class="['message-box', isUserMessage(item)? 'user': 'service']">
						<image v-if="isServiceMessage(item)" class="avatar"
							:src="item.avatar || '/static/images/service-avatar.png'" mode="aspectFill"></image>
						<view class="content">
							<view class="text" v-if="isTextMessage(item)">{{ item.content }}</view>
							<view class="image" v-if="isImageMessage(item)">
								<image :src="item.content" mode="widthFix" @click="$utils.previewImg([item.content])">
								</image>
							</view>
							<view :class="['mixed', getMixedContent(item).images.length === 1 ? 'single-image' : 'multi-image']"
								v-if="isMixedMessage(item)">
								<view class="mixed-images flex-gap-10" v-if="getMixedContent(item).images.length">
									<image v-for="(image, imageIndex) in getMixedContent(item).images" :key="imageIndex"
										:src="image" mode="aspectFill"
										@click="$utils.previewImg(getMixedContent(item).images, imageIndex)">
									</image>
								</view>
								<view class="mixed-footer flex-gap-15 flex flex-justify-end flex-justify-between">
									<text class="mixed-text" v-if="getMixedContent(item).text">
										{{ getMixedContent(item).text }}
									</text>
									<text class="mixed-time">{{ formatTime(new Date(item.created_at)) }}</text>
								</view>
							</view>
							<view class="time" v-if="!isMixedMessage(item)">{{ formatTime(new Date(item.created_at)) }}</view>
						</view>
						<image v-if="isUserMessage(item)" class="avatar"
							:src="info.avatar || '/static/images/default-avatar.png'" mode="aspectFill"></image>
					</view>
				</view>
				<view class="chat-bottom-space" :style="{ height: chatBottomSpace + 'px' }"></view>
			</view>
		</scroll-view>

		<!-- 底部输入区域（固定定位） -->
		<view ref="inputArea" class="input-area" :style="inputAreaStyle">
			<view class="composer-bar flex flex-align-center flex-gap-15">
				<view class="input-box">
					<textarea
						v-model="inputMessage"
						class="composer-textarea"
						placeholder="请输入您的问题..."
						auto-height
						:show-confirm-bar="false"
						:adjust-position="false"
						@focus="handleInputFocus"
						@confirm="sendMessage"
					/>
				</view>
				<view class="composer-actions flex flex-align-center flex-gap-15">
					<view class="circle-action" @click="toggleEmojiPanel">
						<text :class="['symbol-icon', { active: showEmojiPanel }]">☺</text>
					</view>
					<view v-if="canSend" class="send-action flex-center" @click="sendMessage">发送</view>
					<view v-else class="circle-action" @click="toggleMorePanel">
						<text :class="['symbol-icon plus', { active: showMorePanel }]">＋</text>
					</view>
				</view>
			</view>

			<view v-if="showMorePanel" class="composer-panel">
				<view class="panel-grid flex-gap-30">
					<view class="panel-item" @click="chooseImage">
						<view class="panel-icon">
							<u-icon name="photo" size="30" color="#4b5563"></u-icon>
						</view>
						<text>照片</text>
					</view>
					<view class="panel-item" @click="takePhoto">
						<view class="panel-icon">
							<u-icon name="camera" size="30" color="#4b5563"></u-icon>
						</view>
						<text>拍照</text>
					</view>
				</view>
			</view>

			<view v-if="showEmojiPanel" class="composer-panel emoji-panel">
				<swiper class="emoji-swiper" :current="activeEmojiIndex" @change="handleEmojiSwiperChange">
					<swiper-item v-for="category in emojiCategories" :key="category.key">
						<view class="emoji-grid">
							<view v-for="emoji in getPageEmojis(category)" :key="emoji" class="emoji-item flex-center" @click="appendEmoji(emoji)">
								<text>{{ emoji }}</text>
							</view>
							<view class="emoji-item flex-center delete" @click="deleteLastInput">
								<text>⌫</text>
							</view>
						</view>
					</swiper-item>
				</swiper>
				<view class="emoji-indicators flex-center flex-gap-10">
					<view v-for="(category, index) in emojiCategories" :key="category.key"
						:class="['emoji-indicator', activeEmojiIndex === index ? 'active' : '']"
						@click="switchEmojiPage(index)">
					</view>
				</view>
			</view>
		</view>

		<!-- 底部安全区域 -->
		<view class="safe-area-bottom" />
	</view>
</template>

<script>
	import {
		mapState,
		mapGetters
	} from "vuex"
	import { emoji } from '@/api/common.js'

	export default {
		data() {
			return {
				inputMessage: '',
				scrollTop: 0,
				oldScrollTop: 0,
				showDateTip: true,
				loading: false,
				refreshing: false,
				firstLoaded: false,
				autoScrollId: "",
				kefuPingTimer: null,
				keyboardHeight: 0,
				inputAreaHeight: 104,
				enableScrollAnimation: true,
				showMorePanel: false,
				showEmojiPanel: false,
				activeEmojiIndex: 0,
				emojiCategories: []
			}
		},
		computed: {
			...mapGetters("kefu", ['messageList', "hasMore", "scrollToBottomUUID"]),
			...mapState('member', ["info", "hasLogin"]),
			todayDate() {
				return this.formatDate(new Date(), true)
			},
			canSend() {
				return this.inputMessage.trim()
			},
			chatBottomSpace() {
				return this.inputAreaHeight + 12
			},
			inputAreaStyle() {
				const offset = this.keyboardHeight > 0 ? `${this.keyboardHeight}px` : '0px'
				return {
					transform: `translateY(-${offset})`
				}
			}
		},
		watch: {
			scrollToBottomUUID: {
				handler(newVal, oldVal) {
					this.$nextTick(() => {
						this.scrollToBottom()
					})
				},
				immediate: true,
				deep: true,
			}
		},
		onLoad() {
			this.loadEmojiCategories()
			this.initChat()
		},
		onUnload() {
			this.stopKefuSocket()
			// #ifdef APP-PLUS || MP-WEIXIN
			uni.offKeyboardHeightChange()
			// #endif
		},
		methods: {
			isUserMessage(message) {
				return Number(message.sender_type) === 1
			},
			loadEmojiCategories() {

				emoji().then(res=>{
					if(res.code == 200){
						if (Array.isArray(res.data)) {
							this.emojiCategories = res.data
							this.activeEmojiIndex = 0
						}
					}
				})
			},
			isServiceMessage(message) {
				return Number(message.sender_type) === 2
			},
			isTextMessage(message) {
				return Number(message.content_type) === 1
			},
			isImageMessage(message) {
				return Number(message.content_type) === 2
			},
			isMixedMessage(message) {
				return Number(message.content_type) === 3
			},
			getMixedContent(message) {
				if (message._mixedContent) return message._mixedContent

				let content = message.content || {}
				if (typeof content === 'string') {
					try {
						content = JSON.parse(content)
					} catch (error) {
						content = {
							text: content,
							images: []
						}
					}
				}

				const mixedContent = {
					text: content.text || '',
					images: Array.isArray(content.images) ? content.images : []
				}
				this.$set(message, '_mixedContent', mixedContent)
				return mixedContent
			},
			async initChat() {
				try {
					// 初始化获取聊天记录
					await this.$store.dispatch("kefu/init")
					this.startKefuSocket()
					await this.$store.dispatch("kefu/loadMore")
					this.scrollToBottom();
					// 标记首次加载完成
					this.firstLoaded = true

					// 设置监听（根据需要）
					// #ifdef APP-PLUS || MP-WEIXIN
					uni.onKeyboardHeightChange((res) => {
						this.keyboardHeight = res.height || 0
						setTimeout(() => {
							this.measureInputArea()
							this.scrollToBottom()
						}, 300)
					})
					// #endif

					// 4. 确保DOM更新后滚动到底部
					this.$nextTick(() => {
						this.measureInputArea()
						this.scrollToBottom()
					})
				} catch (error) {
					console.error("初始化聊天失败:", error)
					uni.showToast({
						title: '初始化失败',
						icon: 'none'
					})
				}
			},

			startKefuSocket() {
				this.$store.dispatch("kefu/bindWs")
				this.$store.dispatch("kefu/sendPing")

				clearInterval(this.kefuPingTimer)
				this.kefuPingTimer = setInterval(() => {
					this.$store.dispatch("kefu/sendPing")
				}, 3000)
			},

			stopKefuSocket() {
				clearInterval(this.kefuPingTimer)
				this.kefuPingTimer = null
				this.$store.dispatch("kefu/unbindWs")
			},

			// 下拉刷新
			onRefresh() {
				this.loadPrevPage()
			},

			// 加载历史消息
			async loadPrevPage() {
				if (this.loading || !this.hasMore) {
					this.refreshing = false
					return
				}

				this.loading = true
				this.enableScrollAnimation = false
				try {
					const firstMessage = this.messageList[0]
					const firstMessageId = firstMessage ? this.getMessageDomId(firstMessage, 0) : ''
					const beforePosition = firstMessageId ? await this.getMessageOffset(firstMessageId) : null
					await this.$store.dispatch('kefu/loadMore')
					if (firstMessageId && beforePosition) {
						await this.restoreMessageOffset(firstMessageId, beforePosition)
					}
				} finally {
					this.loading = false
					this.refreshing = false
					setTimeout(() => {
						this.enableScrollAnimation = true
					}, 80)
				}
			},

			getScrollHeight() {
				const query = uni.createSelectorQuery().in(this);
				return new Promise(resolve => {
					query.select('.chat-list').boundingClientRect(res => {
						resolve(res.height);
					}).exec();
				});
			},
			getMessageOffset(messageId) {
				return new Promise(resolve => {
					const query = uni.createSelectorQuery().in(this)
					query.select('.chat-container').boundingClientRect()
					query.select('#' + messageId).boundingClientRect()
					query.exec(res => {
						if (!res || !res[0] || !res[1]) {
							resolve(null)
							return
						}

						resolve(res[1].top - res[0].top)
					})
				})
			},
			restoreMessageOffset(messageId, beforeOffset) {
				return new Promise(resolve => {
					this.$nextTick(() => {
						setTimeout(() => {
							const query = uni.createSelectorQuery().in(this)
							query.select('.chat-container').boundingClientRect()
							query.select('#' + messageId).boundingClientRect()
							query.exec(res => {
								if (res && res[0] && res[1]) {
									const afterOffset = res[1].top - res[0].top
									this.scrollTop = this.oldScrollTop + (afterOffset - beforeOffset)
								}
								resolve()
							})
						}, 30)
					})
				})
			},
			measureInputArea() {
				this.$nextTick(() => {
					const query = uni.createSelectorQuery().in(this)
					query.select('.input-area').boundingClientRect(res => {
						if (res && res.height) {
							this.inputAreaHeight = res.height
						}
					}).exec()
				})
			},

			// 选择图片
			chooseImage() {
				const that = this
				this.showMorePanel = false
				this.measureInputArea()
				this.$upload.uploadImage({
					sourceType: ['album']
				}, function(res) {
					let url = res.full_url
					that.sendImageMessage(url)
				})
			},
			takePhoto() {
				const that = this
				this.showMorePanel = false
				this.measureInputArea()
				this.$upload.uploadImage({
					sourceType: ['camera']
				}, function(res) {
					let url = res.full_url
					that.sendImageMessage(url)
				})
			},
			handleInputFocus() {
				this.showMorePanel = false
				this.showEmojiPanel = false
				this.measureInputArea()
				this.scrollToBottom()
			},
			toggleMorePanel() {
				this.showMorePanel = !this.showMorePanel
				if (this.showMorePanel) {
					this.showEmojiPanel = false
				}
				if (this.showMorePanel) {
					this.keyboardHeight = 0
				}
				this.measureInputArea()
				this.scrollToBottom()
			},
			toggleEmojiPanel() {
				this.showEmojiPanel = !this.showEmojiPanel
				if (this.showEmojiPanel) {
					this.showMorePanel = false
				}
				if (this.showEmojiPanel) {
					this.keyboardHeight = 0
				}
				this.measureInputArea()
				this.scrollToBottom()
			},
			handleEmojiSwiperChange(event) {
				this.activeEmojiIndex = event.detail.current || 0
			},
			switchEmojiPage(index) {
				this.activeEmojiIndex = index
			},
			appendEmoji(emoji) {
				this.inputMessage += emoji
				this.scrollToBottom()
			},
			deleteLastInput() {
				if (!this.inputMessage) return

				const chars = Array.from(this.inputMessage)
				chars.pop()
				this.inputMessage = chars.join('')
			},
			getPageEmojis(category) {
				return Array.isArray(category.emojis) ? category.emojis.slice(0, 20) : []
			},

			// 发送图片消息
			sendImageMessage(imagePath) {
				const newMsg = {
					sender_type: 1,
					content_type: 2,
					content: imagePath,
					created_at: new Date(),
				}
				this.addMessage(newMsg)
			},

			// 滚动到底部（优化版）
			scrollToBottom() {
				if (this.messageList.length === 0) return

				const lastIndex = this.messageList.length - 1
				const lastMessageId = this.getMessageDomId(this.messageList[lastIndex], lastIndex)
				this.autoScrollId = ''

				this.$nextTick(() => {
					this.scrollToLatest(lastMessageId)
					setTimeout(() => this.scrollToLatest(lastMessageId), 120)
					setTimeout(() => this.scrollToLatest(lastMessageId), 260)
				})
			},
			scrollToLatest(lastMessageId) {
				this.autoScrollId = lastMessageId
				const query = uni.createSelectorQuery().in(this)
				query.select('.chat-container').scrollOffset()
				query.select('.chat-list').boundingClientRect()
				query.exec(res => {
					if (res && res[0] && res[1]) {
						const scrollHeight = res[1].height - res[0].height
						if (scrollHeight > 0) {
							this.scrollTop = scrollHeight + this.chatBottomSpace + 80
						}
					}
				})
			},

			// 发送消息
			async sendMessage() {
				if (!this.canSend) return

				const newMsg = {
					sender_type: 1,
					content_type: 1,
					content: this.inputMessage.trim(),
					created_at: new Date(),
				}

				await this.addMessage(newMsg)
				this.inputMessage = ''
				this.showEmojiPanel = false
				this.showMorePanel = false
				this.measureInputArea()
				this.scrollToBottom()
			},

			// 添加消息到列表
			async addMessage(message) {
				if (this.messageList.length > 0) {
					const lastMsg = this.messageList[this.messageList.length - 1]
					this.showDateTip = this.formatDate(new Date(message.created_at)) !== this.formatDate(new Date(lastMsg
						.created_at))
				}
				await this.$store.dispatch("kefu/sendMsg", message)
				this.measureInputArea()
				this.$nextTick(() => {
					this.scrollToBottom()
				})
			},

			// 处理滚动事件
			handleScroll(e) {
				this.oldScrollTop = e.detail.scrollTop
			},

			getMessageDomId(message, index) {
				return 'msg-' + (message.id || index)
			},

			// 格式化时间 (HH:MM)
			formatTime(date) {
				const hours = date.getHours().toString().padStart(2, '0')
				const minutes = date.getMinutes().toString().padStart(2, '0')
				return `${hours}:${minutes}`
			},

			// 格式化日期 (YYYY-MM-DD)
			formatDate(date, showToday = false) {
				const year = date.getFullYear()
				const month = (date.getMonth() + 1).toString().padStart(2, '0')
				const day = date.getDate().toString().padStart(2, '0')

				if (showToday) {
					const today = new Date()
					if (date.toDateString() === today.toDateString()) {
						return '今天'
					}
				}

				return `${year}-${month}-${day}`
			}
		}
	}
</script>

<style lang="scss" scoped>
	.customer-service-container {
		display: flex;
		flex-direction: column;
		height: 100vh;
		background-color: #ededed;
		position: relative;
		// #ifdef H5
		height: calc(100vh - var(--window-top));
		// #endif
	}

	.chat-container {
		flex: 1;
		box-sizing: border-box;
		padding: 10rpx 20rpx 0;
		background-color: #ededed;
		overflow-y: auto;
		-webkit-overflow-scrolling: touch;
	}

	.chat-list {
		min-height: 100%;
		display: flex;
		flex-direction: column;
		padding-top: 20rpx;
	}

	.load-more-tip {
		padding: 20rpx 0;
		display: flex;
		justify-content: center;
	}

	.history-status {
		display: flex;
		justify-content: center;
		padding: 6rpx 0 14rpx;

		.history-status__inner {
			display: inline-flex;
			align-items: center;
			padding: 0;
			font-size: 22rpx;
			line-height: 1;

			&.loading {
				color: #7c8aa5;
			}

			&.done {
				color: #a0aec0;
			}
		}
	}

	.system-message {
		text-align: center;
		margin: 30rpx 0;

		text {
			display: inline-block;
			padding: 6rpx 20rpx;
			background-color: #d8d8d8;
			border-radius: 20rpx;
			color: #999;
			font-size: 24rpx;
		}
	}

	.message-item {
		margin-bottom: 20rpx;
	}

	.message-box {
		display: flex;
		max-width: 80%;
		position: relative;

		.avatar {
			width: 88rpx;
			height: 88rpx;
			border-radius: 8rpx;
			flex-shrink: 0;
			border: 2rpx solid #e6e6e6;
		}

		.content {
			margin: 0 20rpx;
			max-width: calc(100% - 128rpx);

			.text {
				padding: 16rpx 24rpx;
				border-radius: 8rpx;
				font-size: 30rpx;
				line-height: 1.5;
				word-break: break-word;
				position: relative;
				box-shadow: 0 2rpx 4rpx rgba(0, 0, 0, 0.05);
			}

			.text::after {
				content: '';
				position: absolute;
				top: 12rpx;
				width: 0;
				height: 0;
				border: 12rpx solid transparent;
			}

			.image {
				border-radius: 8rpx;
				overflow: hidden;
				box-shadow: 0 2rpx 4rpx rgba(0, 0, 0, 0.1);

				image {
					max-width: 300rpx;
					max-height: 300rpx;
					display: block;
				}
			}

			.mixed {
				overflow: hidden;
				border-radius: 18rpx;
				box-shadow: 0 2rpx 4rpx rgba(0, 0, 0, 0.06);

				.text {
					box-shadow: none;
					border-radius: 0;
				}

				.text::after {
					display: none;
				}

				.mixed-images {
					display: flex;
					flex-wrap: wrap;
					padding: 8rpx;
					background-color: rgba(255, 255, 255, 0.5);

					image {
						background-color: #f2f2f2;
					}
				}

				.mixed-footer {
					padding: 14rpx 22rpx 16rpx;

					.mixed-text {
						flex: 1;
						font-size: 30rpx;
						line-height: 1.45;
						word-break: break-word;
					}

					.mixed-time {
						flex-shrink: 0;
						font-size: 22rpx;
						line-height: 1.45;
						opacity: .72;
					}
				}

				&.single-image {
					width: 520rpx;

					.mixed-images {
						display: block;
						padding: 0;

						image {
							width: 520rpx;
							height: 390rpx;
							display: block;
						}
					}
				}

				&.multi-image {
					.mixed-images {
						max-width: 460rpx;

						image {
							width: 144rpx;
							height: 144rpx;
							border-radius: 8rpx;
						}
					}
				}
			}

			.time {
				margin-top: 8rpx;
				font-size: 22rpx;
				color: #999;
			}
		}
	}

	.message-box.service {
		.content {
			.text {
				background-color: #fff;
				color: #333;
				border-top-left-radius: 0;

				&::after {
					left: -24rpx;
					border-right-color: #fff;
				}
			}

			.mixed {
				background-color: #fff;
				border-top-left-radius: 0;
			}

			.time {
				text-align: left;
				padding-left: 10rpx;
			}
		}
	}

	.message-box.user {
		flex-direction: row;
		margin-left: auto;
		justify-content: flex-end;

		.content {
			.text {
				background-color: #95ec69;
				color: #333;
				border-top-right-radius: 0;

				&::after {
					right: -24rpx;
					border-left-color: #95ec69;
				}
			}

			.mixed {
				background-color: #95ec69;
				border-top-right-radius: 0;
			}

			.time {
				text-align: right;
				padding-right: 10rpx;
			}
		}
	}

	.input-area {
		position: fixed;
		left: 0;
		right: 0;
		bottom: 0;
		padding: 12rpx 20rpx 0;
		padding-bottom: calc(12rpx + env(safe-area-inset-bottom));
		background-color: #f7f7f7;
		border-top: 1rpx solid #e6e6e6;
		z-index: 100;

		.composer-bar {
			.input-box {
				flex: 1;
				background-color: #fff;
				border-radius: 18rpx;
				padding: 8rpx 22rpx;
				min-height: 70rpx;
				display: flex;
				align-items: center;
				box-shadow: inset 0 0 0 2rpx rgba(148, 163, 184, 0.08);

				.composer-textarea {
					width: 100%;
					min-height: 44rpx;
					max-height: 188rpx;
					font-size: 28rpx;
					line-height: 44rpx;
					color: #111827;
				}
			}

			.composer-actions {
				flex-shrink: 0;
				padding-bottom: 2rpx;
			}

			.circle-action {
				width: 62rpx;
				height: 62rpx;
				border-radius: 50%;
				background: #fff;
				display: flex;
				align-items: center;
				justify-content: center;
				box-shadow: 0 6rpx 16rpx rgba(15, 23, 42, 0.08);

				.symbol-icon {
					color: #5b6472;
					font-size: 46rpx;
					line-height: 1;

					&.plus {
						font-size: 42rpx;
						font-weight: 300;
					}

					&.active {
						color: #1991ff;
					}
				}
			}

			.send-action {
				min-width: 104rpx;
				height: 68rpx;
				padding: 0 24rpx;
				border-radius: 999rpx;
				background: linear-gradient(135deg, #32a7ff 0%, #1b86ff 100%);
				color: #fff;
				font-size: 30rpx;
				font-weight: 500;
				box-shadow: 0 10rpx 22rpx rgba(37, 135, 255, 0.24);
			}
		}

		.composer-panel {
			margin-top: 18rpx;
			padding: 18rpx 8rpx 8rpx;
			// min-height: 188rpx;

			.panel-grid {
				display: flex;
			}

			.panel-item {
				width: 132rpx;
				display: flex;
				flex-direction: column;
				align-items: center;
				color: #6b7280;
				font-size: 24rpx;

				.panel-icon {
					width: 112rpx;
					height: 112rpx;
					margin-bottom: 14rpx;
					border-radius: 26rpx;
					background: #fff;
					display: flex;
					align-items: center;
					justify-content: center;
					box-shadow: 0 8rpx 20rpx rgba(15, 23, 42, 0.06);
				}
			}
		}

		.emoji-panel {
			padding: 28rpx 0 0;

			.emoji-swiper {
				height: 310rpx;
			}

			.emoji-grid {
				display: grid;
				grid-template-columns: repeat(7, 1fr);
				gap: 22rpx 4rpx;
				padding: 0 16rpx;
			}

			.emoji-item {
				height: 78rpx;
				font-size: 46rpx;

				&.delete {
					font-size: 38rpx;
					color: #8b95a5;
				}
			}

			.emoji-indicators {
				padding-top: 18rpx;
			}

			.emoji-indicator {
				width: 14rpx;
				height: 14rpx;
				border-radius: 999rpx;
				background: rgba(148, 163, 184, 0.36);
				transition: width 0.2s, background-color 0.2s;

				&.active {
					width: 18rpx;
					background: #6b7280;
				}
			}

		}
	}

	.safe-area-bottom {
		height: env(safe-area-inset-bottom);
		background-color: #f7f7f7;
	}
</style>
