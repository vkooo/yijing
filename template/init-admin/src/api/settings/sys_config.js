import request from '@/utils/request'

export function categoryLists(data) {
    return request({
      url: 'sys_config/category/lists',
      method: 'get',
        params: data
    })
}

export function categoryCreate(data) {
  return request({
    url: 'sys_config/category/create',
    method: 'post',
    data
  })
}

export function categoryBuildForm(id = 0) {
  return request({
    url: 'sys_config/category/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function categorySelectList(data) {
  return request({
    url: 'sys_config/category/selectList',
    method: 'get',
    params: data
  })
}

export function categoryFindById(id = 0) {
  return request({
    url: 'sys_config/category/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function categoryUpdate(data) {
  return request({
    url: 'sys_config/category/update',
    method: 'put',
    data
  })
}

export function categoryDel(field) {
  return request({
    url: 'sys_config/category/delete/' + field,
    method: 'delete',
  })
}

export function lists(data) {
  return request({
    url: 'sys_config/lists',
    method: 'get',
    params: data
  })
}

export function buildForm(id = 0) {
  return request({
    url: 'sys_config/buildForm/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function selectList(data) {
  return request({
    url: 'sys_config/selectList',
    method: 'get',
    params: data
  })
}

export function findById(id = 0) {
  return request({
    url: 'sys_config/findById/' + (id > 0? id: ""),
    method: 'get',
  })
}

export function create(data) {
  return request({
    url: 'sys_config/create',
    method: 'post',
    data
  })
}

export function update(data) {
  return request({
    url: 'sys_config/update',
    method: 'put',
    data
  })
}

export function del(id) {
  return request({
    url: 'sys_config/delete/' + id,
    method: 'delete',
  })
}

export function configApi(key, data) {
  return request({
    url: 'sys_config/get_config/' + key,
    method: 'get',
    params: data
  })
}