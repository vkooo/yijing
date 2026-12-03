import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'attachment/category/lists',
    method: 'get',
    params: data
  })
}

export function selectList() {
  return request({
    url: 'attachment/category/selectList',
    method: 'get'
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'attachment/category/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function findById(id) {
    return request({
        url: 'attachment/category/findById/' +  (id > 0? id: ""),
        method: 'get',
    })
}

export function create(data) {
    return request({
      url: 'attachment/category/create',
      method: 'post',
      data
    })
  }

export function update(data) {
  return request({
    url: 'attachment/category/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'attachment/category/delete/' + id,
    method: 'delete',
  })
}