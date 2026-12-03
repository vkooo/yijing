<template>
  <div class="customer-service-container">
    <el-header class="header-bar">
      <div class="header-left">
        <div class="header-title">客服工作台</div>
        <div class="current-user-info">
          <el-avatar
            :src="userInfo.avatar"
            size="medium"
            style="margin-right: 8px;"
          ></el-avatar>
          <span class="current-user-name">{{ userInfo.name || (currentUser && currentUser.mobile) }}</span>
          <span
            class="user-status-dot"
            :class="userInfo.is_online ? 'online' : 'offline'"
          ></span>
          <span class="user-status-text">
            {{ userInfo.is_online ? '在线' : '离线' }}
          </span>
        </div>
      </div>
      
      <div class="header-actions">
        <el-button type="text" icon="el-icon-switch-button" @click="logout" class="logout-btn">
          退出登录
        </el-button>
      </div>
    </el-header>

    <div class="main-content">
      <!-- 用户列表 -->
      <user-list
        :users="users"
        :current-user="currentUser"
        :loading="userListLoading"
        :has-more="userListHasMore"
        @search="handleSearchUsers"
        @load-more="loadMoreUsers"
        @select-user="handleSelectUser" />

      <!-- 聊天区域 -->
      <chat-area 
        ref="chatAreaRef"
        :current-user="currentUser"
        @load-previous="loadPrevPage"
        @send-message="sendMessage" />

      <!-- 用户信息 -->
      <user-info-panel v-if="currentUser"
        :user="currentUser" @save="saveUserInfo" @reset="resetUserInfo"
        @tags-updated="handleTagsUpdated" />
      <div v-else class="empty-info-panel">
        <el-empty description="请先选择用户"></el-empty>
      </div>
    </div>
  </div>
</template>

<script>
import UserList from './components/UserList.vue'
import ChatArea from './components/ChatArea.vue'
import UserInfoPanel from './components/UserInfo.vue'

export default {
  components: { UserList, ChatArea, UserInfoPanel },
  data() {
    return {
      searchQuery: '',
      searchTimer: null,
      currentUser: null,
      originalUserData: null,
    }
  },
  computed: {
    userInfo() {
      return this.$store.getters.userInfo
    },
    users() {
      return this.$store.getters.users
    },
    userPage() {
      return this.$store.getters.userPage
    },
    userLimit() {
      return this.$store.getters.userLimit
    },
    userListLoading() {
      return this.$store.getters.userListLoading
    },
    userListHasMore() {
      return this.$store.getters.userListHasMore
    }
  },
  created(){
    this.fetchUsers({ page: 1 })
  },
  methods: {
    fetchUsers(params = {}) {
      return this.$store.dispatch("chat/getUserLists", {
        page: params.page || 1,
        limit: params.limit || this.userLimit,
        keyword: typeof params.keyword === 'string' ? params.keyword : this.searchQuery,
        append: params.append === true
      })
    },
    handleSearchUsers(keyword) {
      this.searchQuery = keyword
      clearTimeout(this.searchTimer)
      this.searchTimer = setTimeout(() => {
        this.fetchUsers({ page: 1, keyword: this.searchQuery.trim() })
      }, 300)
    },
    loadMoreUsers() {
      if (this.userListLoading || !this.userListHasMore) return
      this.fetchUsers({
        page: this.userPage + 1,
        keyword: this.searchQuery.trim(),
        append: true
      })
    },
    async handleSelectUser(user) {
      let user_id = user.id
        , org_user_id = null
      if(this.originalUserData){
        org_user_id = this.originalUserData.id
      }
      
      if(user_id === org_user_id) return
      this.originalUserData = JSON.parse(JSON.stringify(user))
      this.currentUser = user

      await this.$store.dispatch("chat/init", {member_id: user.id})
      await this.$store.dispatch("chat/loadMore", {member_id: user.id})

      this.$refs.chatAreaRef.scrollToBottom()
    },
    async loadPrevPage(){
      try {
        await this.$store.dispatch("chat/loadMore", {member_id: this.currentUser.id})
        this.$refs.chatAreaRef.setScroll()
      } catch (error) {
        this.$refs.chatAreaRef.finishLoadPrevious()
        throw error
      }
    },
    async sendMessage(data) {
      if (!this.currentUser) return

      const newMessage = {
        content_type: data.content_type,
        content: data.content,
        sender_type: 2,
        created_at: new Date()
      }
      await this.$store.dispatch("chat/sendMsg", newMessage)
      this.currentUser.lastMessage = this.getMessagePreview(newMessage)
      this.currentUser.lastMessageTime = new Date()
      this.$refs.chatAreaRef.scrollToBottom()
    },
    getMessagePreview(message) {
      const contentType = Number(message.content_type)
      if (contentType === 2) return '[图片]'
      if (contentType !== 3) return message.content

      let content = message.content || {}
      if (typeof content === 'string') {
        try {
          content = JSON.parse(content)
        } catch (error) {
          return message.content
        }
      }

      const text = content.text || ''
      const imageCount = Array.isArray(content.images) ? content.images.length : 0
      return [text, imageCount ? `[${imageCount}张图片]` : ''].filter(Boolean).join(' ')
    },
    saveUserInfo() {
      this.$message.success('用户信息已保存')
      this.originalUserData = JSON.parse(JSON.stringify(this.currentUser))
    },
    resetUserInfo() {
      if (this.currentUser && this.originalUserData) {
        Object.assign(this.currentUser, JSON.parse(JSON.stringify(this.originalUserData)))
        this.$message.info('已重置用户信息')
      }
    },
    handleTagsUpdated(tags) {
      if (!this.currentUser) return

      this.$set(this.currentUser, 'tags', [...tags])
      const user = this.users.find(item => item.id === this.currentUser.id)
      if (user && user !== this.currentUser) {
        this.$set(user, 'tags', [...tags])
      }
      if (this.originalUserData && this.originalUserData.id === this.currentUser.id) {
        this.originalUserData.tags = [...tags]
      }
    },
    logout() {
      this.$confirm('确定要退出登录吗?', '提示', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      }).then(() => {


        this.$store.dispatch('user/logout')
        this.$router.push(`/login?redirect=${this.$route.fullPath}`)
      })
    },
    
  },
  mounted() {

  },
  beforeDestroy() {
    clearTimeout(this.searchTimer)
  },
}
</script>

<style scoped lang="scss">
.customer-service-container {
  height: 100vh;
  display: flex;
  flex-direction: column;
  background-color: #f5f5f5;

  .header-bar {
    height: 60px;
    line-height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 20px;
    box-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.1);

    .header-left {
      display: flex;
      align-items: center;
      .header-title {
        font-size: 18px;
        font-weight: bold;
      }

      .current-user-info {
        display: flex;
        align-items: center;
        margin-left: 20px;

        .current-user-name {
          margin-right: 8px;
          font-weight: 500;
          color: #fff;
        }

        .user-status-dot {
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

        .user-status-text {
          font-size: 12px;
          color: #fff;
        }
      }
    }
    

    .logout-btn {
      color: white;
      padding: 0 10px;

      &:hover {
        color: rgba(255, 255, 255, 0.8);
      }
    }
  }

  .main-content {
    display: grid;
    grid-template-columns: 280px 1fr 320px;
    height: calc(100vh - 60px);
    overflow: hidden;
    position: relative;

    .mobile-view-switcher {
      display: none;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: #fff;
      z-index: 1000;
      padding: 8px 0;
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
      justify-content: space-around;

      .el-button {
        flex: 1;
        margin: 0 5px;
        padding: 12px 5px;
        font-size: 12px;

        &[disabled] {
          opacity: 0.5;
        }
      }
    }
    .empty-info-panel {
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #fff;
      border-left: 1px solid #e6e6e6;
    }
  }


}
</style>
