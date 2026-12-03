<template>
    <div class="user-info-container">
        <div class="user-info-panel">
            <div class="info-header">
                <el-avatar :src="user.avatar" :size="60"></el-avatar>
                <div class="header-text">
                    <h4>{{ user.nickname || user.mobile || '未知用户' }}</h4>
                    <div class="user-status">
                        <span :class="['status-dot', user.is_online ? 'online' : 'offline']"></span>
                        {{ user.is_online ? '在线' : '离线' }}
                    </div>
                </div>
            </div>

            <el-divider />

            <div class="info-content">
                <el-tabs v-model="activeTab">
                    <el-tab-pane label="基本信息" name="basic">
                        <el-descriptions :column="1" border size="small">
                            <el-descriptions-item label="手机号">
                                {{ user.mobile }}
                            </el-descriptions-item>
                            <el-descriptions-item label="注册时间">
                                {{ user.created_at || '-' }}
                            </el-descriptions-item>
                            <el-descriptions-item label="会员等级">
                                {{ (user.level && user.level.name) || '普通会员' }}
                            </el-descriptions-item>
                            <el-descriptions-item label="会员到期">
                                {{ user.level_expired_at || '永久有效' }}
                            </el-descriptions-item>
                            <el-descriptions-item label="是否实名">
                                <span :style="{ color: user.is_realname == 1 ? '#10b981' : '#909399' }">
                                    {{ user.is_realname_text || '未认证' }}
                                </span>
                            </el-descriptions-item>
                            <el-descriptions-item v-if="user.is_realname == 1" label="实名信息">
                                {{ user.realname || '-' }}
                                <span v-if="user.id_card" style="margin-left: 10px; color: #999;">
                                    {{ '*'.repeat(user.id_card.length - 4) + user.id_card.slice(-4) }}
                                </span>
                            </el-descriptions-item>
                            <el-descriptions-item label="余额">
                                <span style="color: #f59e0b; font-weight: 500;">
                                    {{ (user.money || 0) }} 元
                                </span>
                            </el-descriptions-item>
                            <el-descriptions-item label="积分">
                                {{ user.score || 0 }}
                            </el-descriptions-item>
                        </el-descriptions>

                        <div class="member-tags">
                            <div class="member-tags-header">
                                <span>用户标签</span>
                                <small>{{ memberTags.length }}/10</small>
                            </div>
                            <div class="member-tags-list">
                                <el-tag v-for="tag in memberTags" :key="tag" closable size="small"
                                    :disable-transitions="true" @close="removeTag(tag)">
                                    {{ tag }}
                                </el-tag>
                                <span v-if="!memberTags.length && !tagInputVisible" class="member-tags-empty">
                                    暂无标签
                                </span>
                                <el-input v-if="tagInputVisible" ref="tagInput" v-model="tagInput"
                                    class="member-tag-input" size="mini" maxlength="20"
                                    @keyup.enter.native="confirmTag" @blur="confirmTag">
                                </el-input>
                                <el-button v-else-if="memberTags.length < 10" class="member-tag-add" size="mini"
                                    icon="el-icon-plus" @click="showTagInput">
                                    添加标签
                                </el-button>
                            </div>
                            <div class="member-tags-actions">
                                <span>每个标签最多20个字</span>
                                <el-button type="primary" size="mini" :loading="savingTags"
                                    :disabled="!tagsChanged" @click="saveTags">
                                    保存标签
                                </el-button>
                            </div>
                        </div>
                    </el-tab-pane>

                    <!-- <el-tab-pane label="账户信息" name="account">
                        <el-descriptions :column="1" border size="small">
                            <el-descriptions-item label="推荐人">
                                <el-input v-model="user.referrer" size="small"></el-input>
                            </el-descriptions-item>
                            <el-descriptions-item label="额度">
                                <el-input v-model="user.quota" size="small"></el-input>
                            </el-descriptions-item>
                            <el-descriptions-item label="推广品名">
                                <el-input v-model="user.product" size="small"></el-input>
                            </el-descriptions-item>
                        </el-descriptions>
                    </el-tab-pane> -->
                </el-tabs>
            </div>

            <!-- <div class="action-buttons">
                <el-button type="primary" size="small" @click="$emit('save')">保存信息</el-button>
                <el-button size="small" @click="$emit('reset')">重置</el-button>
            </div> -->
        </div>
    </div>
</template>

<script>
import { updateMemberTags } from '@/api/chat'

export default {
    props: {
        user: {
            type: Object,
            required: true
        }
    },
    data() {
        return {
            activeTab: 'basic',
            memberTags: [],
            savedTags: [],
            tagInputVisible: false,
            tagInput: '',
            savingTags: false,
        }
    },
    computed: {
        tagsChanged() {
            return JSON.stringify(this.memberTags) !== JSON.stringify(this.savedTags)
        }
    },
    watch: {
        user: {
            immediate: true,
            handler(user) {
                const tags = Array.isArray(user && user.tags) ? user.tags : []
                this.memberTags = [...tags]
                this.savedTags = [...tags]
                this.tagInputVisible = false
                this.tagInput = ''
            }
        }
    },
    methods: {
        showTagInput() {
            this.tagInputVisible = true
            this.$nextTick(() => {
                const input = this.$refs.tagInput
                if (input && typeof input.focus === 'function') input.focus()
            })
        },
        confirmTag() {
            const tag = this.tagInput.trim()
            if (tag && !this.memberTags.includes(tag)) {
                if (this.memberTags.length >= 10) {
                    this.$message.warning('每个用户最多设置10个标签')
                } else {
                    this.memberTags.push(tag)
                }
            }
            this.tagInputVisible = false
            this.tagInput = ''
        },
        removeTag(tag) {
            this.memberTags = this.memberTags.filter(item => item !== tag)
        },
        async saveTags() {
            if (!this.tagsChanged || this.savingTags) return

            this.savingTags = true
            try {
                const response = await updateMemberTags(this.user.id, { tags: this.memberTags })
                const tags = response.data && Array.isArray(response.data.tags)
                    ? response.data.tags
                    : [...this.memberTags]
                this.memberTags = [...tags]
                this.savedTags = [...tags]
                this.$emit('tags-updated', tags)
                this.$message.success('用户标签已保存')
            } finally {
                this.savingTags = false
            }
        }
    }
}
</script>

<style scoped lang="scss">
.user-info-container {
    height: 100%;
    background-color: #fff;
    border-left: 1px solid #e6e6e6;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;

    .user-info-panel {
        padding: 15px;
        display: flex;
        flex-direction: column;
        height: 100%;

        .info-header {
            display: flex;
            align-items: center;

            .header-text {
                margin-left: 15px;

                h4 {
                    margin: 0 0 5px 0;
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
        }

        .info-content {
            flex: 1;
            margin-top: 10px;

            :v-deep .el-tabs__header {
                margin: 0 0 15px 0;
            }

            :v-deep .el-descriptions__body {
                background-color: #fff;
            }

            .member-tags {
                margin-top: 18px;
                padding-top: 14px;
                border-top: 1px solid #ebeef5;
            }

            .member-tags-header,
            .member-tags-actions {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .member-tags-header {
                margin-bottom: 10px;
                color: #303133;
                font-size: 14px;
                font-weight: 500;

                small {
                    color: #909399;
                    font-size: 12px;
                    font-weight: normal;
                }
            }

            .member-tags-list {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 8px;
                min-height: 30px;

                .member-tags-empty {
                    color: #a8abb2;
                    font-size: 12px;
                }

                .member-tag-input {
                    width: 110px;
                }

                .member-tag-add {
                    padding: 6px 9px;
                }
            }

            .member-tags-actions {
                margin-top: 12px;

                span {
                    color: #a8abb2;
                    font-size: 11px;
                }
            }
        }

        .action-buttons {
            margin-top: 20px;
            text-align: center;
        }
    }

}
</style>
