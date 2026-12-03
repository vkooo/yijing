const getters = {
  sidebar: state => state.app.sidebar,
  device: state => state.app.device,
  token: state => state.user.token,
  avatar: state => state.user.avatar,
  name: state => state.user.name,
  userInfo: state => state.user.userInfo,
  messageList: state => state.chat.messages,
  scrollToBottomUUID: state => state.chat.scrollToBottomUUID,
  users: state => state.chat.users,
  userPage: state => state.chat.userPage,
  userLimit: state => state.chat.userLimit,
  userListLoading: state => state.chat.userListLoading,
  userListHasMore: state => state.chat.userListHasMore,
  hasMore: state => state.chat.hasMore,
}
export default getters
