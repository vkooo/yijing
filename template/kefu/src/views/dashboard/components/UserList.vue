<template>
    <div class="user-list-container">
        <div class="search-box">
            <el-input v-model="searchQuery" placeholder="搜索用户" clearable @input="$emit('search', searchQuery)"
                @clear="$emit('search', '')">
                <el-button slot="append" icon="el-icon-search"></el-button>
            </el-input>
        </div>

        <div class="user-list" ref="userList" @scroll="handleScroll">
            <div v-for="user in filteredUsers" :key="user.id" class="user-item"
                :class="{ 'active': currentUser && currentUser.id === user.id }" @click="$emit('select-user', user)">
                <div class="user-avatar">
                    <el-avatar :src="user.avatar" :size="40"></el-avatar>
                    <span class="online-status" :class="{ 'online': user.is_online }"></span>
                </div>
                <div class="user-info">
                    <div class="user-name">{{ user.nickname || user.mobile }}</div>
                    <div class="last-message">{{ user.lastMessage }}</div>
                </div>
                <div class="message-time">{{ formatTime(user.lastMessageTime) }}</div>
            </div>
            <div v-if="loading" class="list-status">
                <i class="el-icon-loading"></i>
                <span>加载中...</span>
            </div>
            <div v-else-if="filteredUsers.length && !hasMore" class="list-status">没有更多了</div>
            <div v-else-if="!filteredUsers.length" class="list-empty">暂无用户</div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        users: {
            type: Array,
            default: () => []
        },
        currentUser: Object,
        loading: Boolean,
        hasMore: Boolean
    },
    data() {
        return {
            searchQuery: ''
        }
    },
    computed: {
        filteredUsers() {
            return this.users // 主组件已经处理了过滤逻辑
        }
    },
    methods: {
        handleScroll() {
            const list = this.$refs.userList
            if (!list || this.loading || !this.hasMore) return

            const distanceToBottom = list.scrollHeight - list.scrollTop - list.clientHeight
            if (distanceToBottom <= 40) {
                this.$emit('load-more')
            }
        },
        formatTime(time) {
            if (!time) return ''
            const date = new Date(time)
            const now = new Date()
            const diffDays = Math.floor((now - date) / (1000 * 60 * 60 * 24))

            if (diffDays === 0) {
                return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
            } else if (diffDays === 1) {
                return '昨天'
            } else {
                return `${date.getMonth() + 1}月${date.getDate()}日`
            }
        }
    }
}
</script>

<style scoped lang="scss">
.user-list-container {
    background-color: #fff;
    border-right: 1px solid #e6e6e6;
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;

    .search-box {
        padding: 15px;
        border-bottom: 1px solid #e6e6e6;
        background: #fff;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .user-list {
        flex: 1;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;

        .user-item {
            display: flex;
            padding: 12px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            align-items: center;
            transition: background-color 0.3s;

            &:hover {
                background-color: #f5f5f5;
            }

            &.active {
                background-color: #e6f7ff;
            }

            .user-avatar {
                position: relative;
                margin-right: 12px;

                .online-status {
                    position: absolute;
                    bottom: 0;
                    right: 0;
                    width: 10px;
                    height: 10px;
                    border-radius: 50%;
                    border: 2px solid #fff;

                    &.online {
                        background-color: #67c23a;
                    }

                    &:not(.online) {
                        background-color: #909399;
                    }
                }
            }

            .user-info {
                flex: 1;
                overflow: hidden;

                .user-name {
                    font-weight: 500;
                    margin-bottom: 4px;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .last-message {
                    font-size: 12px;
                    color: #999;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }
            }

            .message-time {
                font-size: 12px;
                color: #999;
                margin-left: 10px;
                white-space: nowrap;
            }
        }

        .list-status,
        .list-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 42px;
            color: #909399;
            font-size: 12px;
        }
    }


}
</style>
