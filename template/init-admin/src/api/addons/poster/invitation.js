import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/poster/invitation/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'addons/poster/invitation/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function changeStatus(id, e) {
  return request({
    url: `addons/poster/invitation/status/${id}/${e}`,
    method: 'put',
  })
}

export function create(data) {
  return request({
    url: 'addons/poster/invitation/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'addons/poster/invitation/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'addons/poster/invitation/delete/' + id,
    method: 'delete',
  })
}