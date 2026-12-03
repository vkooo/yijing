import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'finance/withdraw/rule/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'finance/withdraw/rule/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'finance/withdraw/rule/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function update(data) {
  return request({
    url: 'finance/withdraw/rule/update',
    method: 'put',
    data
  })
}

export function create(data) {
  return request({
    url: 'finance/withdraw/rule/create',
    method: 'post',
    data
  })
}

export function del(id) {
  return request({
    url: 'finance/withdraw/rule/delete/' + id,
    method: 'delete',
  })
}