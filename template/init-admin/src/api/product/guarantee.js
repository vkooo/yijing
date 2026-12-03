import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'product/guarantee/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'product/guarantee/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'product/guarantee/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'product/guarantee/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'product/guarantee/delete/' + id,
    method: 'delete',
  })
}