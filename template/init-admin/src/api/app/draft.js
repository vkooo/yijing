import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'wechat/draft/lists',
    method: 'get',
    params: data
  })
}

export function create(data) {
    return request({
      url: 'wechat/draft/create',
      method: 'post',
      data,
      timeout: 20000 
    })
  }

export function findById(mediaId = "") {
  return request({
    url: 'wechat/draft/findById/' + (mediaId? mediaId: ""),
    method: 'get',
  })
}

export function update(data) {
  return request({
    url: 'wechat/draft/update',
    method: 'put',
    data
  })
}

export function freepublish(id) {
  return request({
    url: 'wechat/draft/freepublish/' + id,
    method: 'post',
  })
}

export function del(id) {
  return request({
    url: 'wechat/draft/delete/' + id,
    method: 'delete',
  })
}