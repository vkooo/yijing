import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'member/lists',
    method: 'get',
    params: data
  })
}

export function relationGraph(id) {
  return request({
    url: 'member/relationGraph/' + id,
    method: 'get',
  })
}

export function findById(id = 0) {
  return request({
    url: 'member/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'member/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}
export function setMoney(data) {
  return request({
    url: 'member/setMoney',
    method: 'get',
    params: data
  })
}

export function setScore(data) {
  return request({
    url: 'member/setScore',
    method: 'get',
    params: data
  })
}

export function setCommission(data) {
  return request({
    url: 'member/setCommission',
    method: 'get',
    params: data
  })
}

export function setPassword(data) {
  return request({
    url: 'member/setPassword',
    method: 'get',
    params: data
  })
}

export function setLevel(data) {
  return request({
    url: 'member/setLevel',
    method: 'get',
    params: data
  })
}

export function setAgent(data) {
  return request({
    url: 'member/setAgent',
    method: 'get',
    params: data
  })
}

export function del(id) {
  return request({
    url: 'member/delete/' + id,
    method: 'delete',
  })
}

export function loginsLists(data) {
  return request({
    url: 'member/logins/lists',
    method: 'get',
    params: data
  })
}