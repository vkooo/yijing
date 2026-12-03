import request from '@/utils/request'

export function get(name, key = "") {
  return request({
    url: 'settings/setting/get/'+ name + "/" + key,
    method: 'get',
  })
}

export function save(data) {
    return request({
      url: 'settings/setting/save',
      method: 'post',
      data
    })
}

export function getPage() {
  return request({
    url: 'get_page',
    method: 'get',
  })
}

export function clearCache(data) {
    return request({
      url: 'clear_cache',
      method: 'post',
      data
    })
}
