import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'member/bankcard/lists',
    method: 'get',
    params: data
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'member/bankcard/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function findById(id = 0) {
  return request({
    url: 'member/bankcard/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'member/bankcard/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'member/bankcard/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'member/bankcard/delete/' + id,
    method: 'delete',
  })
}