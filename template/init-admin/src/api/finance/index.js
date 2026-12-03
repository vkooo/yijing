import request from '@/utils/request'

export function moneyLog(data) {
  return request({
    url: 'finance/moneyLog',
    method: 'get',
    params: data
  })
}

export function scoreLog(data) {
  return request({
    url: 'finance/scoreLog',
    method: 'get',
    params: data
  })
}


export function commissionLog(data) {
  return request({
    url: 'finance/commissionLog',
    method: 'get',
    params: data
  })
}