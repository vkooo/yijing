import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/article/tags/lists',
    method: 'get',
    params: data
  })
}

export function selectList(data) {
  return request({
    url: 'addons/article/tags/selectList',
    method: 'get',
    params: data
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'addons/article/tags/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}


export function findById(id = 0) {
  return request({
    url: 'addons/article/tags/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'addons/article/tags/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'addons/article/tags/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'addons/article/tags/delete/' + id,
    method: 'delete',
  })
}