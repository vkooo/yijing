import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'finance/charge/rule/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'finance/charge/rule/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'finance/charge/rule/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function update(data) {
  return request({
    url: 'finance/charge/rule/update',
    method: 'put',
    data
  })
}

export function create(data) {
  return request({
    url: 'finance/charge/rule/create',
    method: 'post',
    data
  })
}

export function del(id) {
  return request({
    url: 'finance/charge/rule/delete/' + id,
    method: 'delete',
  })
}