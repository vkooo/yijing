import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'wechat/free_publish/lists',
    method: 'get',
    params: data
  })
}

export function del(articleId) {
  return request({
    url: 'wechat/free_publish/delete/' + articleId,
    method: 'delete',
  })
}