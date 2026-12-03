<template>
    <div class="chat-container">
        <div v-if="currentUser" class="chat-area">
            <div class="chat-header">
                <div class="back-button">
                    <i class="el-icon-arrow-left"></i>
                </div>
                <div class="user-name">{{ currentUser.nickname || currentUser.mobile }}</div>
                <div class="user-status">
                    <span :class="['status-dot', currentUser.is_online ? 'online' : 'offline']"></span>
                    {{ currentUser.is_online ? '在线' : '离线' }}
                </div>
            </div>

            <div class="message-container" ref="messageContainer" @scroll="handleScroll">
                <div v-if="loadingPrevious" class="history-status loading">
                    <i class="el-icon-loading"></i>
                    <span>正在加载更早消息...</span>
                </div>
                <div v-else-if="messages.length && !hasMore" class="history-status done">
                    <span>没有更多消息了</span>
                </div>

                <div v-for="(message, index) in messages" :key="index"
                    :class="['message-item', isServiceMessage(message) ? 'service-message' : 'user-message']">
                    <div :class="['message-content', { 'is-mixed-content': isMixedMessage(message) }]">
                        <div v-if="isTextMessage(message)" class="message-text">{{ message.content }}</div>
                        <img v-else-if="isImageMessage(message)" :src="message.content" class="message-image">
                        <div v-else-if="isMixedMessage(message)" :class="['mixed-message', {
                            'single-image': getMixedContent(message).images.length === 1
                        }]">
                            <div v-if="getMixedContent(message).images.length" class="message-image-grid">
                                <img v-for="(image, imageIndex) in getMixedContent(message).images" :key="imageIndex"
                                    :src="image" class="grid-image">
                            </div>
                            <div class="mixed-footer">
                                <div v-if="getMixedContent(message).text" class="mixed-text">
                                    {{ getMixedContent(message).text }}
                                </div>
                                <div class="mixed-time">{{ formatMessageTime(message.created_at) }}</div>
                            </div>
                        </div>
                        <div v-if="!isMixedMessage(message)" class="message-time">{{ formatMessageTime(message.created_at) }}</div>
                    </div>
                </div>
            </div>

            <div class="message-input"
                :class="{ 'is-dragover': isDragover }"
                @dragenter.prevent="handleDragEnter"
                @dragover.prevent="handleDragEnter"
                @dragleave.prevent="handleDragLeave"
                @drop.prevent="handleDrop"
                @paste="handlePaste">
                <div v-if="isDragover" class="drop-mask">
                    <i class="el-icon-upload"></i>
                    <span>松开即可上传图片</span>
                </div>

                <div class="input-actions">
                    <div class="tool-actions">
                        <button class="tool-button" type="button" title="表情" @click="toggleEmojiPanel">
                            <span :class="['emoji-trigger', { active: showEmojiPanel }]">☺</span>
                        </button>
                        <button class="tool-button" type="button" title="选择图片" @click="triggerImagePicker">
                            <i class="el-icon-picture-outline"></i>
                        </button>
                        <button :class="['tool-button', { active: showQuickMessagePanel }]" type="button"
                            title="快捷消息" @click="toggleQuickMessagePanel">
                            <i class="el-icon-chat-dot-round"></i>
                        </button>
                        <!-- <button class="tool-button" type="button" title="聊天记录">
                            <i class="el-icon-chat-line-square"></i>
                        </button> -->
                    </div>

                    <!-- <button class="transfer-button" type="button" title="转接">
                        <i class="el-icon-refresh-right"></i>
                        <span>转接</span>
                    </button> -->
                </div>

                <el-input ref="messageInput" type="textarea" :rows="3" placeholder="" v-model="inputMessage"
                    resize="none" @keydown.enter.native.exact.prevent="handleSendMessage"></el-input>

                <div v-if="pendingImages.length" class="image-preview-list">
                    <div v-for="image in pendingImages" :key="image.id" class="image-preview-item">
                        <img :src="image.previewUrl" class="preview-image">
                        <button class="remove-image" type="button" @click="removeImage(image.id)">
                            <i class="el-icon-close"></i>
                        </button>
                        <div v-if="image.uploading" class="uploading-mask">
                            <i class="el-icon-loading"></i>
                        </div>
                        <div class="image-name">{{ image.name }}</div>
                    </div>
                </div>

                <input ref="imageInput" class="hidden-file-input" type="file" accept="image/*" multiple
                    @change="handleFileChange">

                <div class="send-row">
                    <el-button class="send-button" type="primary"
                        :loading="sending" :disabled="!canSend" @click="handleSendMessage">
                        发送
                    </el-button>
                </div>

                <div v-if="showEmojiPanel" class="emoji-panel">
                    <div class="emoji-main">
                        <div class="emoji-grid">
                            <button v-for="(emoji, index) in currentEmojiList" :key="`${emoji}-${index}`" class="emoji-item" type="button"
                                @click="appendEmoji(emoji)">
                                {{ emoji }}
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="showQuickMessagePanel" class="quick-message-panel">
                    <div class="quick-message-header">
                        <span>快捷消息</span>
                        <div class="quick-message-header-actions">
                            <button class="quick-message-refresh" type="button" title="刷新"
                                :disabled="quickMessageLoading" @click="loadQuickMessages(true)">
                                <i :class="quickMessageLoading ? 'el-icon-loading' : 'el-icon-refresh'"></i>
                                <span>{{ quickMessageLoading ? '刷新中' : '刷新' }}</span>
                            </button>
                            <button type="button" title="关闭" @click="showQuickMessagePanel = false">
                                <i class="el-icon-close"></i>
                            </button>
                        </div>
                    </div>

                    <div class="quick-message-search">
                        <el-input v-model="quickMessageKeyword" size="small" clearable
                            prefix-icon="el-icon-search" placeholder="搜索标题或消息内容"></el-input>
                    </div>

                    <div class="quick-message-body">
                        <div class="quick-message-categories">
                            <button type="button" :class="{ active: activeQuickCategory === 'all' }"
                                @click="activeQuickCategory = 'all'">
                                <span>全部</span>
                                <em>{{ quickMessageItems.length }}</em>
                            </button>
                            <button v-for="category in quickMessageCategories" :key="category.id" type="button"
                                :class="{ active: activeQuickCategory === category.id }"
                                @click="activeQuickCategory = category.id">
                                <span>{{ category.name }}</span>
                                <em>{{ category.items.length }}</em>
                            </button>
                        </div>

                        <div class="quick-message-list">
                            <div v-if="quickMessageLoading" class="quick-message-state">
                                <i class="el-icon-loading"></i>
                                <span>正在加载...</span>
                            </div>
                            <div v-else-if="quickMessageLoadFailed" class="quick-message-state">
                                <span>快捷消息加载失败</span>
                                <el-button type="text" @click="loadQuickMessages(true)">重新加载</el-button>
                            </div>
                            <div v-else-if="!filteredQuickMessages.length" class="quick-message-state">
                                <span>{{ quickMessageKeyword ? '没有匹配的快捷消息' : '暂无快捷消息' }}</span>
                            </div>
                            <template v-else>
                                <button v-for="item in filteredQuickMessages" :key="item.id"
                                    class="quick-message-item" type="button" @click="useQuickMessage(item)">
                                    <span class="quick-message-item-head">
                                        <strong>{{ item.name || '未命名消息' }}</strong>
                                        <small>{{ item.categoryName }}</small>
                                    </span>
                                    <span class="quick-message-content">{{ item.content }}</span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="quick-message-footer">
                        <span>每页 100 条，共 {{ quickMessageTotal }} 条</span>
                        <el-pagination v-if="quickMessageTotal > quickMessagePerPage"
                            small
                            background
                            layout="prev, pager, next"
                            :current-page="quickMessagePage"
                            :page-size="quickMessagePerPage"
                            :total="quickMessageTotal"
                            :disabled="quickMessageLoading"
                            @current-change="changeQuickMessagePage">
                        </el-pagination>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="empty-chat">
            <el-empty description="请选择用户开始聊天"></el-empty>
        </div>
    </div>
</template>

<script>
import { quickMessages, uploadImage } from '@/api/chat'

export default {
    computed: {
        messages() {
            return this.$store.getters.messageList
        },
        scrollToBottomUUID() {
            return this.$store.getters.scrollToBottomUUID;
        },
        hasMore() {
            return this.$store.getters.hasMore;
        },
        canSend() {
            return !!this.inputMessage.trim() || this.pendingImages.length > 0
        },
        currentEmojiList() {
            return this.emojiCategories.reduce((emojis, category) => {
                return emojis.concat(Array.isArray(category.emojis) ? category.emojis : [])
            }, [])
        },
        quickMessageItems() {
            return this.quickMessageCategories.reduce((items, category) => {
                const categoryItems = Array.isArray(category.items) ? category.items : []
                return items.concat(categoryItems.map(item => ({
                    ...item,
                    categoryId: category.id,
                    categoryName: category.name,
                })))
            }, [])
        },
        filteredQuickMessages() {
            const keyword = this.quickMessageKeyword.trim().toLowerCase()
            return this.quickMessageItems.filter(item => {
                const categoryMatched = this.activeQuickCategory === 'all'
                    || item.categoryId === this.activeQuickCategory
                if (!categoryMatched) return false
                if (!keyword) return true
                return String(item.name || '').toLowerCase().includes(keyword)
                    || String(item.content || '').toLowerCase().includes(keyword)
            })
        }
    },
    props: {
        currentUser: Object
    },
    data() {
        return {
            inputMessage: '',
            oldScrollHeight: 0,
            loadingPrevious: false,
            pendingImages: [],
            isDragover: false,
            dragCounter: 0,
            sending: false,
            showEmojiPanel: false,
            activeEmojiIndex: 0,
            emojiCategories: [],
            showQuickMessagePanel: false,
            quickMessageCategories: [],
            quickMessageKeyword: '',
            activeQuickCategory: 'all',
            quickMessageLoading: false,
            quickMessageLoaded: false,
            quickMessageLoadFailed: false,
            quickMessagePage: 1,
            quickMessagePerPage: 100,
            quickMessageTotal: 0,
        }
    },
    watch: {
        currentUser() {
            this.showEmojiPanel = false
            this.showQuickMessagePanel = false
            this.$nextTick(() => {
                this.scrollToBottom()
            })
        },
        scrollToBottomUUID: {
            deep: true,
            handler() {
                this.$nextTick(() => {
                    this.scrollToBottom()
                })
            }
        }
    },
    methods: {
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
                    content = { text: content, images: [] }
                }
            }

            const mixedContent = {
                text: content.text || '',
                images: Array.isArray(content.images) ? content.images : [],
            }
            this.$set(message, '_mixedContent', mixedContent)
            return mixedContent
        },
        async handleSendMessage() {
            if (!this.canSend || this.sending) return

            const text = this.inputMessage.trim()
            const images = [...this.pendingImages]
            this.sending = true

            try {
                const imageUrls = []
                const uploadedImages = []
                for (const image of images) {
                    const imageUrl = await this.uploadPendingImage(image)
                    if (imageUrl) {
                        imageUrls.push(imageUrl)
                        uploadedImages.push(image)
                    }
                }

                if (images.length && imageUrls.length !== images.length) return
                if (!text && !imageUrls.length) return

                if (imageUrls.length) {
                    this.$emit('send-message', {
                        content: JSON.stringify({
                            text,
                            images: imageUrls,
                        }),
                        content_type: 3,
                    })
                } else {
                    this.$emit('send-message', {
                        content: text,
                        content_type: 1,
                    })
                }

                this.inputMessage = ''
                this.showEmojiPanel = false
                this.showQuickMessagePanel = false
                uploadedImages.forEach(image => URL.revokeObjectURL(image.previewUrl))
                this.pendingImages = this.pendingImages.filter(item => !uploadedImages.some(image => image.id === item.id))
            } finally {
                this.sending = false
            }
        },
        formatMessageTime(time) {
            const date = new Date(time)
            return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
        },
        scrollToBottom() {
            const container = this.$refs.messageContainer
            if (container) {
                container.scrollTop = container.scrollHeight
            }
        },
        handleScroll() {
            const container = this.$refs.messageContainer;
            if (!container) return;

            if (container.scrollTop <= 20) {
                if (!this.hasMore || this.loadingPrevious) return

                this.loadingPrevious = true
                this.oldScrollHeight = container.scrollHeight;
                this.$emit("load-previous");
            }
        },
        setScroll(){
            const container = this.$refs.messageContainer;
            if (!container) return;
            this.$nextTick(() => {
                const newScrollHeight = container.scrollHeight;
                container.scrollTop = newScrollHeight - this.oldScrollHeight;
                this.loadingPrevious = false
            });
        },
        finishLoadPrevious() {
            this.loadingPrevious = false
        },
        async uploadPendingImage(image) {
            image.uploading = true

            try {
                const response = await uploadImage(image.file)
                const data = response.data
                return data.full_url
            } catch (error) {
                this.$message({
                    message: `${image.name} 上传失败`,
                    type: 'error',
                })
                return ''
            } finally {
                image.uploading = false
            }
        },
        triggerImagePicker() {
            this.showEmojiPanel = false
            this.showQuickMessagePanel = false
            this.$refs.imageInput.click()
        },
        handleFileChange(event) {
            this.addFiles(event.target.files)
            event.target.value = ''
        },
        handlePaste(event) {
            const files = Array.from(event.clipboardData && event.clipboardData.files || [])
            const imageFiles = files.filter(file => file.type && file.type.indexOf('image/') === 0)
            if (!imageFiles.length) return

            event.preventDefault()
            this.addFiles(imageFiles, '粘贴图片')
        },
        handleDragEnter() {
            this.dragCounter += 1
            this.isDragover = true
        },
        handleDragLeave() {
            this.dragCounter = Math.max(0, this.dragCounter - 1)
            this.isDragover = this.dragCounter > 0
        },
        handleDrop(event) {
            this.dragCounter = 0
            this.isDragover = false
            this.addFiles(event.dataTransfer.files)
        },
        addFiles(files, defaultName = '') {
            this.showEmojiPanel = false
            this.showQuickMessagePanel = false
            Array.from(files || [])
                .filter(file => file.type && file.type.indexOf('image/') === 0)
                .forEach(file => {
                    this.pendingImages.push({
                        id: `${Date.now()}-${Math.random().toString(36).slice(2)}`,
                        file,
                        name: defaultName || file.name || '图片',
                        previewUrl: URL.createObjectURL(file),
                        uploading: false,
                    })
                })
        },
        removeImage(id) {
            const image = this.pendingImages.find(item => item.id === id)
            if (image) {
                URL.revokeObjectURL(image.previewUrl)
            }
            this.pendingImages = this.pendingImages.filter(item => item.id !== id)
        },
        clearImages() {
            this.pendingImages.forEach(image => URL.revokeObjectURL(image.previewUrl))
            this.pendingImages = []
        },
        async loadEmojiCategories() {
            const baseUrl = process.env.VUE_APP_BASE_DOMAIN || window.location.origin
            try {
                const response = await fetch(`${baseUrl.replace(/\/$/, '')}/emoji.json`)
                const data = await response.json()
                if (Array.isArray(data)) {
                    this.emojiCategories = data
                    this.activeEmojiIndex = 0
                }
            } catch (error) {
                this.emojiCategories = []
            }
        },
        toggleEmojiPanel() {
            this.showEmojiPanel = !this.showEmojiPanel
            this.showQuickMessagePanel = false
            if (this.showEmojiPanel && !this.emojiCategories.length) {
                this.loadEmojiCategories()
            }
        },
        appendEmoji(emoji) {
            this.inputMessage += emoji
        },
        toggleQuickMessagePanel() {
            this.showQuickMessagePanel = !this.showQuickMessagePanel
            this.showEmojiPanel = false
            if (this.showQuickMessagePanel && !this.quickMessageLoaded) {
                this.loadQuickMessages()
            }
        },
        async loadQuickMessages(force = false, page = this.quickMessagePage) {
            if (this.quickMessageLoading || (this.quickMessageLoaded && !force)) return

            this.quickMessageLoading = true
            this.quickMessageLoadFailed = false
            try {
                const response = await quickMessages({ page })
                const data = response.data || {}
                const pagination = data.pagination || {}
                this.quickMessageCategories = Array.isArray(data.categories) ? data.categories : []
                this.quickMessagePage = Number(pagination.current_page) || page
                this.quickMessagePerPage = Number(pagination.per_page) || 100
                this.quickMessageTotal = Number(pagination.total) || 0
                this.quickMessageLoaded = true
                if (this.activeQuickCategory !== 'all'
                    && !this.quickMessageCategories.some(item => item.id === this.activeQuickCategory)) {
                    this.activeQuickCategory = 'all'
                }
            } catch (error) {
                this.quickMessageLoadFailed = true
            } finally {
                this.quickMessageLoading = false
            }
        },
        changeQuickMessagePage(page) {
            if (page === this.quickMessagePage || this.quickMessageLoading) return
            this.activeQuickCategory = 'all'
            this.loadQuickMessages(true, page)
        },
        useQuickMessage(item) {
            const content = String(item.content || '').trim()
            if (!content) return

            const current = this.inputMessage.trim()
            this.inputMessage = current ? `${this.inputMessage.replace(/\s+$/, '')}\n${content}` : content
            this.showQuickMessagePanel = false
            this.$nextTick(() => {
                const input = this.$refs.messageInput
                if (input && typeof input.focus === 'function') input.focus()
            })
        },
    },
    mounted() {
        this.scrollToBottom()
        this.loadEmojiCategories()
    },
    beforeDestroy() {
        this.clearImages()
    },
}
</script>

<style scoped lang="scss">
.chat-container {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 60px);
    background-color: #f0f2f5;

    .chat-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        height: 100%;

        .chat-header {
            padding: 10px 15px;
            background: #fff;
            border-bottom: 1px solid #e6e6e6;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
            flex-shrink: 0;

            .back-button {
                margin-right: 10px;
                font-size: 18px;
                cursor: pointer;
            }

            .user-name {
                font-weight: 500;
                flex: 1;
            }

            .user-status {
                font-size: 12px;
                color: #999;
                display: flex;
                align-items: center;

                .status-dot {
                    display: inline-block;
                    width: 8px;
                    height: 8px;
                    border-radius: 50%;
                    margin-right: 5px;

                    &.online {
                        background-color: #67c23a;
                    }

                    &.offline {
                        background-color: #909399;
                    }
                }
            }
        }

        .message-container {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            // max-height: calc(100vh - 150px);

            .history-status {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                padding: 2px 0 14px;
                font-size: 12px;
                color: #98a2b3;

                &.loading {
                    color: #2563eb;
                }

                &.done span {
                    padding: 4px 10px;
                    border-radius: 999px;
                    background: rgba(148, 163, 184, 0.12);
                }
            }

            .message-item {
                margin-bottom: 15px;
                display: flex;

                &.service-message {
                    justify-content: flex-end;

                    .message-content {
                        background-color: #95ec69;
                        color: #000;
                        border-radius: 18px 18px 0 18px;
                    }
                }

                &.user-message {
                    justify-content: flex-start;

                    .message-content {
                        background-color: #fff;
                        border-radius: 18px 18px 18px 0;
                    }
                }

                .message-content {
                    max-width: 80%;
                    padding: 10px 15px;
                    position: relative;
                    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);

                    &.is-mixed-content {
                        padding: 0;
                        overflow: hidden;
                    }

                    .message-text {
                        word-break: break-word;
                    }

                    .message-image {
                        max-width: 200px;
                        max-height: 200px;
                        border-radius: 5px;
                        display: block;
                    }

                    .mixed-message {
                        min-width: 180px;
                        overflow: hidden;

                        .message-image-grid {
                            display: grid;
                            grid-template-columns: repeat(3, 88px);
                            gap: 6px;
                            max-width: 276px;

                            .grid-image {
                                width: 88px;
                                height: 88px;
                                display: block;
                                object-fit: cover;
                                border-radius: 8px;
                                cursor: pointer;
                            }
                        }

                        .mixed-footer {
                            display: flex;
                            align-items: flex-end;
                            justify-content: space-between;
                            gap: 12px;
                            padding: 8px 12px 10px;

                            .mixed-text {
                                flex: 1;
                                line-height: 1.5;
                                word-break: break-word;
                            }

                            .mixed-time {
                                flex-shrink: 0;
                                color: rgba(0, 0, 0, 0.4);
                                font-size: 11px;
                                line-height: 1.5;
                            }
                        }

                        &.single-image {
                            .message-image-grid {
                                display: block;
                                max-width: 310px;

                                .grid-image {
                                    width: 310px;
                                    height: auto;
                                    max-height: 330px;
                                    object-fit: contain;
                                    border-radius: 12px;
                                    background: rgba(255, 255, 255, 0.35);
                                }
                            }
                        }
                    }

                    .message-time {
                        font-size: 11px;
                        color: rgba(0, 0, 0, 0.4);
                        margin-top: 4px;
                        text-align: right;
                    }
                }
            }
        }

        .message-input {
            position: relative;
            min-height: 210px;
            margin: 0;
            padding: 14px 10px 8px;
            background: #fff;
            border-top: 1px solid #dcdfe6;
            border-right: 1px solid #e4e7ed;
            border-bottom: 1px solid #dcdfe6;
            border-left: 1px solid #e4e7ed;
            border-radius: 0;
            box-shadow: none;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: border-color .2s, box-shadow .2s;

            &.is-dragover {
                border-color: #3b82f6;
                box-shadow: inset 0 0 0 1px rgba(59, 130, 246, 0.35);
            }

            .drop-mask {
                position: absolute;
                inset: 0;
                z-index: 5;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 8px;
                color: #2563eb;
                font-size: 15px;
                font-weight: 600;
                background: rgba(240, 247, 255, 0.88);
                border: 2px dashed #7eb3ff;
                border-radius: 0;
                backdrop-filter: blur(3px);

                i {
                    font-size: 30px;
                }
            }

            ::v-deep .el-textarea__inner {
                border: none;
                padding: 8px 0;
                background-color: transparent;
                border-radius: 0;
                color: #344054;
                font-size: 14px;
                line-height: 1.6;
                min-height: 134px !important;
                box-shadow: none;

                &:focus {
                    box-shadow: none;
                }
            }

            .image-preview-list {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
                padding: 8px 0 10px;
                border-top: 1px solid #eef2f7;
            }

            .image-preview-item {
                position: relative;
                width: 76px;
                height: 76px;
                border-radius: 10px;
                overflow: hidden;
                background: #f3f4f6;
                border: 1px solid #e5e7eb;

                .preview-image {
                    width: 100%;
                    height: 100%;
                    display: block;
                    object-fit: cover;
                }

                .remove-image {
                    position: absolute;
                    top: 4px;
                    right: 4px;
                    width: 20px;
                    height: 20px;
                    padding: 0;
                    border: none;
                    border-radius: 50%;
                    color: #fff;
                    background: rgba(17, 24, 39, 0.58);
                    cursor: pointer;
                    line-height: 20px;
                }

                .uploading-mask {
                    position: absolute;
                    inset: 0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #fff;
                    background: rgba(0, 0, 0, 0.42);
                }

                .image-name {
                    position: absolute;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    padding: 3px 5px;
                    color: #fff;
                    font-size: 11px;
                    background: linear-gradient(180deg, transparent, rgba(0, 0, 0, 0.72));
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }
            }

            .input-actions {
                display: flex;
                justify-content: space-between;
                align-items: center;
                height: 26px;
                flex-shrink: 0;

                .tool-actions {
                    display: flex;
                    align-items: center;
                    gap: 20px;
                }

                .tool-button {
                    width: 22px;
                    height: 22px;
                    padding: 0;
                    border: none;
                    border-radius: 0;
                    color: #2f3642;
                    background: transparent;
                    cursor: pointer;
                    font-size: 21px;
                    line-height: 22px;

                    &:hover {
                        color: #2563eb;
                        background: transparent;
                    }

                    &.active {
                        color: #2563eb;
                    }

                    &:disabled {
                        cursor: not-allowed;
                        opacity: .45;
                    }

                    .emoji-trigger {
                        display: block;
                        font-size: 24px;
                        line-height: 1;

                        &.active {
                            color: #2563eb;
                        }
                    }
                }

                .transfer-button {
                    display: inline-flex;
                    align-items: center;
                    gap: 5px;
                    height: 24px;
                    padding: 0 10px;
                    border: none;
                    color: #303133;
                    background: transparent;
                    font-size: 14px;
                    cursor: pointer;

                    i {
                        font-size: 17px;
                    }

                    &:hover {
                        color: #2563eb;
                    }
                }
            }

            .hidden-file-input {
                display: none;
            }

            .send-row {
                display: flex;
                justify-content: flex-end;
                align-items: center;
                margin-top: auto;

                .send-button {
                    width: 56px;
                    height: 32px;
                    padding: 0;
                    border-radius: 4px;
                    font-size: 14px;
                    box-shadow: none;
                }
            }

            .emoji-panel {
                position: absolute;
                left: 0;
                bottom: 100%;
                z-index: 20;
                width: 375px;
                max-width: calc(100vw - 24px);
                max-height: 460px;
                display: flex;
                align-items: stretch;
                gap: 0;
                margin: 0;
                padding: 10px 12px 16px;
                background: #fff;
                box-shadow: 0 8px 22px rgba(15, 23, 42, 0.12);
                overflow-y: auto;
            }

            .emoji-main {
                flex: 1;
                min-width: 0;
            }

            .emoji-grid {
                display: grid;
                grid-template-columns: repeat(12, 1fr);
                gap: 4px 6px;
            }

            .emoji-item {
                width: 24px;
                height: 24px;
                padding: 0;
                border: none;
                border-radius: 4px;
                background: transparent;
                font-size: 21px;
                line-height: 1;
                cursor: pointer;

                &:hover {
                    background: #eef6ff;
                }
            }

            .quick-message-panel {
                position: absolute;
                left: 42px;
                bottom: 100%;
                z-index: 20;
                width: 500px;
                max-width: calc(100vw - 24px);
                height: 390px;
                max-height: calc(100vh - 100px);
                display: flex;
                flex-direction: column;
                border: 1px solid #dfe3e8;
                background: #fff;
                box-shadow: 0 8px 22px rgba(15, 23, 42, 0.12);

                .quick-message-header {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    flex-shrink: 0;
                    height: 42px;
                    padding: 0 13px;
                    border-bottom: 1px solid #ebeef2;
                    color: #303133;
                    font-size: 14px;
                    font-weight: 600;
                }

                .quick-message-header-actions {
                    display: flex;
                    gap: 8px;

                    button {
                        width: 24px;
                        height: 24px;
                        padding: 0;
                        border: none;
                        color: #7b8493;
                        background: transparent;
                        cursor: pointer;

                        &:hover {
                            color: #2563eb;
                        }

                        &:disabled {
                            cursor: not-allowed;
                            opacity: .55;
                        }
                    }

                    .quick-message-refresh {
                        display: inline-flex;
                        align-items: center;
                        gap: 4px;
                        width: auto;
                        padding: 0 4px;
                        font-size: 12px;
                    }
                }

                .quick-message-search {
                    flex-shrink: 0;
                    padding: 10px 12px;
                    border-bottom: 1px solid #eef0f3;
                }

                .quick-message-body {
                    flex: 1;
                    min-height: 0;
                    display: flex;
                }

                .quick-message-categories {
                    width: 118px;
                    flex-shrink: 0;
                    padding: 6px;
                    overflow-y: auto;
                    border-right: 1px solid #eef0f3;
                    background: #f7f8fa;

                    button {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        width: 100%;
                        min-height: 34px;
                        padding: 7px 9px;
                        border: none;
                        border-radius: 4px;
                        color: #596273;
                        background: transparent;
                        cursor: pointer;
                        text-align: left;

                        span {
                            overflow: hidden;
                            text-overflow: ellipsis;
                            white-space: nowrap;
                        }

                        em {
                            margin-left: 5px;
                            color: #a0a7b2;
                            font-size: 11px;
                            font-style: normal;
                        }

                        &:hover,
                        &.active {
                            color: #2563eb;
                            background: #eaf2ff;
                        }
                    }
                }

                .quick-message-list {
                    flex: 1;
                    min-width: 0;
                    padding: 7px;
                    overflow-y: auto;
                }

                .quick-message-item {
                    display: block;
                    width: 100%;
                    padding: 9px 10px;
                    border: none;
                    border-bottom: 1px solid #f0f1f3;
                    color: #4b5563;
                    background: #fff;
                    cursor: pointer;
                    text-align: left;

                    &:hover {
                        background: #f5f8fc;
                    }
                }

                .quick-message-item-head {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 8px;

                    strong {
                        overflow: hidden;
                        color: #303846;
                        font-size: 13px;
                        font-weight: 600;
                        text-overflow: ellipsis;
                        white-space: nowrap;
                    }

                    small {
                        flex-shrink: 0;
                        color: #a0a7b2;
                        font-size: 11px;
                    }
                }

                .quick-message-content {
                    display: -webkit-box;
                    margin-top: 5px;
                    overflow: hidden;
                    color: #737d8c;
                    font-size: 12px;
                    line-height: 1.5;
                    -webkit-box-orient: vertical;
                    -webkit-line-clamp: 2;
                    word-break: break-all;
                }

                .quick-message-state {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    gap: 7px;
                    min-height: 180px;
                    color: #9aa2af;
                    font-size: 12px;
                }

                .quick-message-footer {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    min-height: 40px;
                    flex-shrink: 0;
                    padding: 5px 8px 5px 12px;
                    border-top: 1px solid #eef0f3;
                    color: #9aa2af;
                    font-size: 11px;

                    ::v-deep .el-pagination {
                        padding: 0;
                    }
                }
            }
        }
    }

    .empty-chat {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        background-color: #fff;
    }


}
</style>
