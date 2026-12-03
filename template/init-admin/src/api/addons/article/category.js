import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/article/category/lists',
    method: 'get',
    params: data
  })
}

export function selectList(data) {
  return request({
    url: 'addons/article/category/selectList',
    method: 'get',
    params: data
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'addons/article/category/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}


export function findById(id = 0) {
  return request({
    url: 'addons/article/category/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'addons/article/category/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'addons/article/category/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'addons/article/category/delete/' + id,
    method: 'delete',
  })
}