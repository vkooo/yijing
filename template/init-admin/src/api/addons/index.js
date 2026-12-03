import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/lists',
    method: 'get',
    params: data
  })
}

export function getPermsByRoleId(userId) {
  return request({
    url: 'addons/getPermsByRoleId/' + userId,
    method: 'get',
  })
}

export function savePermsByRoleId(data) {
  return request({
    url: 'addons/savePermsByRoleId',
    method: 'post',
    data
  })
}