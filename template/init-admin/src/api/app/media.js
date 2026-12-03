import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'wechat/media/lists',
    method: 'get',
    params: data
  })
}

export function upload(data) {
    return request({
      url: 'wechat/media/upload',
      method: 'post',
      data,
      timeout: 20000 
    })
}
export function getMediaById(type, mediaId) {
  return request({
    url: 'wechat/media/getMediaById/' + type + "/" + mediaId,
    method: 'post',
  })
} 

export function del(id) {
  return request({
    url: 'wechat/media/delete/' + id,
    method: 'delete',
  })
}