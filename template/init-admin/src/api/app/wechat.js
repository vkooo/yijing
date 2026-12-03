import request from '@/utils/request'

export function publishMenu() {
  return request({
    url: "wechat/publish_menu",
    method: 'post',
  })
}

