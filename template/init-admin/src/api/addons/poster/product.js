import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/poster/product/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'addons/poster/product/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'addons/poster/product/create',
    method: 'post',
    data
  })
}

export function changeStatus(id, e) {
    return request({
      url: `addons/poster/product/status/${id}/${e}`,
      method: 'put',
    })
  }

export function update(data) {
  return request({
    url: 'addons/poster/product/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'addons/poster/product/delete/' + id,
    method: 'delete',
  })
}