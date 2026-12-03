import request from '@/utils/request'

export function lists(data) {
  return request({
    url: 'addons/kefu/lexicon/lists',
    method: 'get',
    params: data
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'addons/kefu/lexicon/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function findById(id = 0) {
  return request({
    url: 'addons/kefu/lexicon/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function changeStatus(id, e) {
  return request({
    url: `addons/kefu/lexicon/status/${id}/${e}`,
    method: 'put',
  })
}

export function create(data) {
  return request({
    url: 'addons/kefu/lexicon/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'addons/kefu/lexicon/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'addons/kefu/lexicon/delete/' + id,
    method: 'delete',
  })
}