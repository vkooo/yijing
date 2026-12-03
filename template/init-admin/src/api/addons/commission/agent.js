import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/commission/agent/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
    return request({
        url: 'addons/commission/agent/findById/' + (id > 0? id: ""),
        method: 'get',
    })
}