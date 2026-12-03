import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/commission/level/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'addons/commission/level/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'addons/commission/level/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'addons/commission/level/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'addons/commission/level/delete/' + id,
    method: 'delete',
  })
}