import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'finance/bankcard/lists',
    method: 'get',
    params: data
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'finance/bankcard/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function findById(id = 0) {
  return request({
    url: 'finance/bankcard/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'finance/bankcard/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'finance/bankcard/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'finance/bankcard/delete/' + id,
    method: 'delete',
  })
}