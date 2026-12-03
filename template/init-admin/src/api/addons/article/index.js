import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/article/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'addons/article/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'addons/article/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'addons/article/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'addons/article/delete/' + id,
    method: 'delete',
  })
}