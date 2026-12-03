import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'member/level/lists',
    method: 'get',
    params: data
  })
}

export function selectList(data) {
  return request({
    url: 'member/level/selectList',
    method: 'get',
    params: data
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'member/level/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function findById(id = 0) {
  return request({
    url: 'member/level/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'member/level/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'member/level/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'member/level/delete/' + id,
    method: 'delete',
  })
}