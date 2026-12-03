import request from '@/utils/request'

export function login(data) {
  return request({
    url: '/login',
    method: 'post',
    data
  })
}

export function getCodeImg() {
  return request({
    url: '/getCaptcha',
    method: 'get',
  })
}

export function logout() {
  return request({
    url: '/logout',
    method: 'get'
  })
}

export function getInfo() {
  return request({
    url: '/info',
    method: 'get'
  })
}
