<template>
    <div class="app-container">
        <div class="cache-page">
            <div class="page-title">缓存清理</div>
            <div class="page-desc">清理后系统会在后续访问时自动重新生成所需缓存。</div>

            <div class="cache-list">
                <div class="cache-item">
                    <div class="cache-info">
                        <div class="cache-name">全部缓存</div>
                        <div class="cache-desc">清除应用、配置、路由、视图和编译缓存。</div>
                    </div>
                    <el-popconfirm
                        title="确定清除全部缓存吗？"
                        @confirm="handleClear(1)"
                    >
                        <el-button
                            slot="reference"
                            type="danger"
                            plain
                            :loading="loadingType === 1"
                            :disabled="loadingType !== null"
                            v-throttle="2000"
                        >清除全部缓存</el-button>
                    </el-popconfirm>
                </div>

                <div class="cache-item">
                    <div class="cache-info">
                        <div class="cache-name">配置缓存</div>
                        <div class="cache-desc">只清除 Laravel 配置缓存，不影响其他缓存内容。</div>
                    </div>
                    <el-popconfirm
                        title="确定清除配置缓存吗？"
                        @confirm="handleClear(2)"
                    >
                        <el-button
                            slot="reference"
                            type="primary"
                            plain
                            :loading="loadingType === 2"
                            :disabled="loadingType !== null"
                            v-throttle="2000"
                        >清除配置缓存</el-button>
                    </el-popconfirm>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { clearCache as clearCacheApi } from '@/api/settings'

export default {
    data() {
        return {
            loadingType: null,
        }
    },
    methods: {
        handleClear(type) {
            if (this.loadingType !== null) return

            this.loadingType = type
            clearCacheApi({ type })
                .then(({ msg }) => {
                    this.$message.success(msg || '缓存清除成功')
                    this.loadingType = null
                })
                .catch((error) => {
                    this.$message.error(error && error.msg ? error.msg : '缓存清除失败')
                    this.loadingType = null
                })
        },
    }
}
</script>

<style scoped>
.cache-page {
    max-width: 760px;
}

.page-title {
    color: #303133;
    font-size: 20px;
    font-weight: 600;
}

.page-desc {
    margin-top: 8px;
    color: #909399;
    font-size: 13px;
}

.cache-list {
    margin-top: 24px;
    border: 1px solid #e4e7ed;
    border-radius: 6px;
    background: #ffffff;
}

.cache-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 20px;
}

.cache-item + .cache-item {
    border-top: 1px solid #ebeef5;
}

.cache-name {
    color: #303133;
    font-size: 15px;
    font-weight: 600;
}

.cache-desc {
    margin-top: 6px;
    color: #909399;
    font-size: 13px;
    line-height: 1.5;
}

@media (max-width: 600px) {
    .cache-item {
        align-items: stretch;
        flex-direction: column;
        gap: 14px;
    }

    .cache-item .el-button {
        width: 100%;
    }
}
</style>
