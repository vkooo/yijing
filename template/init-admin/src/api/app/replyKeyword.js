import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'wechat/reply/keyword/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'wechat/reply/keyword/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'wechat/reply/keyword/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'wechat/reply/keyword/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'wechat/reply/keyword/delete/' + id,
    method: 'delete',
  })
}