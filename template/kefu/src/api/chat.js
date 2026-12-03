import request from '@/utils/request'

export function memberLists(data) {
  return request({
    url: '/member/lists',
    method: 'get',
    params: data,
    is_load: false
  })
}

export function updateMemberTags(memberId, data) {
  return request({
    url: `/member/${memberId}/tags`,
    method: 'put',
    data,
    is_load: false
  })
}

export function init(data) {
  return request({
    url: '/init',
    method: 'post',
    data
  })
}

export function sendApi(data) {
  return request({
    url: '/send',
    method: 'post',
    data,
    is_load: false,
  })
}

export function history(data) {
  return request({
    url: '/history',
    method: 'get',
    params: data
  })
}

export function quickMessages(params) {
  return request({
    url: '/quick_messages',
    method: 'get',
    params,
    is_load: false
  })
}

export function uploadImage(file) {
  const formData = new FormData()
  formData.append('file', file)

  return request({
    url: '/upload',
    method: 'post',
    data: formData,
    is_load: false,
    headers: {
      'Content-Type': 'multipart/form-data'
    }
  })
}
