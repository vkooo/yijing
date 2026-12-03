import request from '@/utils/request'

export function website() {
  return request({
    url: "website",
    method: 'get',
  })
}

export function dashboardInit() {
  return request({
    url: "dashboard/init",
    method: 'get',
  })
}

export function memberEchart(data) {
  return request({
    url: "dashboard/member_echart",
    method: 'get',
    params: data
  })
}

export function get_province(data) {
  return request({
    url: "/get_province",
    method: 'get',
    params: data
  })
}
export function get_city(data) {
  return request({
    url: "/get_city",
    method: 'get',
    params: data
  })
}
export function get_area(data) {
  return request({
    url: "/get_area",
    method: 'get',
    params: data
  })
}