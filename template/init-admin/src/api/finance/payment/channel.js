import request from '@/utils/request'

export function lists(params) {
  return request({ url: 'finance/payment/channel/lists', method: 'get', params })
}
export function findById(id) {
  return request({ url: `finance/payment/channel/findById/${id}`, method: 'get' })
}
export function create(data) {
  return request({ url: 'finance/payment/channel/create', method: 'post', data })
}
export function update(data) {
  return request({ url: 'finance/payment/channel/update', method: 'put', data })
}
export function del(id) {
  return request({ url: `finance/payment/channel/delete/${id}`, method: 'delete' })
}
