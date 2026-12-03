import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/kefu/lists',
    method: 'get',
    params: data
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'addons/kefu/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function findById(id = 0) {
  return request({
    url: 'addons/kefu/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function changeStatus(id, e) {
  return request({
    url: `addons/kefu/status/${id}/${e}`,
    method: 'put',
  })
}

export function create(data) {
  return request({
    url: 'addons/kefu/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'addons/kefu/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'addons/kefu/delete/' + id,
    method: 'delete',
  })
}

export function relationsLists(params) {
  return request({
    url: 'addons/kefu/relations/lists',
    method: 'get',
    params
  })
}

export function history(params) {
  return request({
    url: 'addons/kefu/relations/history',
    method: 'get',
    params
  })
}