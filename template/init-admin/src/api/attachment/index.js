import request from '@/utils/request'

export function init(params = {}) {
  return request({
    url: 'attachment/init',
    method: 'get',
    params
  })
}

export function lists(data) {
  return request({
    url: 'attachment/lists',
    method: 'get',
    params: data
  })
}

export function fileMd5(params) {
  return request({
    url: 'attachment/fileMd5',
    method: 'get',
    params
  })
}

export function del(data) {
  return request({
    url: 'attachment/delete',
    method: 'delete',
    data
  })
}

export function editName(data) {
  return request({
    url: 'attachment/editName',
    method: 'put',
    data
  })
}

export function move(data) {
  return request({
    url: 'attachment/move',
    method: 'put',
    data
  })
}

export function ossConfig() {
  return request({
    url: 'attachment/oss_config',
    method: 'get'
  })
}

export function callback(data) {
  return request({
    url: 'attachment/callback',
    method: 'post',
    data
  })
}
