import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'finance/withdraw/record/lists',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'finance/withdraw/record/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function update(data) {
  return request({
    url: 'finance/withdraw/record/update',
    method: 'put',
    data
  })
}
