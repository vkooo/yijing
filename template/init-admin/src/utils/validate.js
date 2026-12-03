/**
 * Created by PanJiaChen on 16/11/18.
 */

/**
 * @param {string} path
 * @returns {Boolean}
 */
export function isExternal(path) {
  return /^(https?:|mailto:|tel:)/.test(path)
}


// 1、IP地址：
export function validateIP(value) {
  const reg = /^(\d{1,2}|1\d\d|2[0-4]\d|25[0-5])\.(\d{1,2}|1\d\d|2[0-4]\d|25[0-5])\.(\d{1,2}|1\d\d|2[0-4]\d|25[0-5])\.(\d{1,2}|1\d\d|2[0-4]\d|25[0-5])$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}

// 2、是否手机号码或者固话
export function validatePhoneTwo(value) {
  const reg = /^((0\d{2,3}-\d{7,8})|(1[34578]\d{9}))$/;;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}

// 3、是否手机号码
export function validatePhone(value) {
  const reg =/^[1][3-9][0-9]{9}$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}

// 4、是否身份证号码
export function validateIdNo(value) {
  const reg = /(^\d{15}$)|(^\d{18}$)|(^\d{17}(\d|X|x)$)/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}

// 5、是否邮箱
export function validateEMail(value) {
  const reg =/^([a-zA-Z0-9]+[-_\.]?)+@[a-zA-Z0-9]+\.[a-z]+$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}

// 6、合法url
export function validateURL(value) {
  const reg = /^(https?:\/\/)?([\da-z.-]+)\.([a-z.]{2,6})(:[\d]{1,5})?([\/\w.-]*)*\/?$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}


// 8、验证内容是否包含英文数字以及下划线
export function isPassword(value) {
  const reg =/^[_a-zA-Z0-9]+$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}

// 11、验证是否整数
export function isInteger(value) {
  const reg = /^[0-9]*[1-9][0-9]*$/;
  if(validateEmpty(value)){
    if (Number(value)) {
      return reg.test(value);
    }
  }
  return false
}


// 19、小写字母
export function validateLowerCase(value) {
  const reg = /^[a-z]+$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}



// 21、是否大写字母
export function validateUpperCase(value) {
  const reg = /^[A-Z]+$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}

// 22、是否大小写字母
export function validatAlphabets(value) {
  const reg = /^[A-Za-z]+$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}



// 24、中文校验
export function validateContacts(value){
  const reg = /^[\u0391-\uFFE5A-Za-z]+$/;
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}


// 27、纯数字校验
export function validateNumber(value){
  const reg = /^\d+$|^\d+[.]?\d+$/
  if(validateEmpty(value)){
    return reg.test(value);
  }
  return false
}

export function validateEmpty(value) {
  if(value == '' || value == undefined || value == null){
    return false
  }
  return true
};

