const OSS = require('ali-oss')
class OSSUploader {
  constructor(options) {
    // 分片大小
    this.checkSize = 20 // 单位M
    this.client = null
    this.dir = String(options.dir || 'upload')
      .replace(/\\/g, '/')
      .replace(/\/+/g, '/')
      .replace(/^\/+|\/+$/g, '')
    this.config = options.config
  }

  /**
   * 初始化 OSS 客户端
   */
  init() {
    try {
      this.client = new OSS(this.config)
    } catch (error) {
      console.error('初始化 OSS 客户端失败：', error)
      throw error
    }
  }

  /**
   * 上传文件到 OSS
   * @param {File} file 文件对象
   * @param {function} onProgress 上传进度回调
   * @returns {Promise<string>} 上传后的文件 URL
   */
  async upload(file, onProgress = null) {
    if (!this.client) {
      this.init()
    }

    const fileName = `${this.dir}/${Date.now()}_${file.name}`

    // 判断文件大小：小于 20MB 使用普通上传，大于等于 20MB 使用分片上传
    const isLargeFile = file.size >= this.checkSize * 1024 * 1024

    if (isLargeFile) {
      // 分片上传
      return await this.multipartUpload(file, fileName, onProgress)
    } else {
      // 普通上传
      return await this.simpleUpload(file, fileName, onProgress)
    }
  }

  /**
   * 普通上传文件到 OSS
   * @param {File} file 文件对象
   * @param {string} fileName 文件名
   * @param {function} onProgress 上传进度回调
   * @returns {Promise<string>} 上传后的文件 URL
   */
  async simpleUpload(file, fileName, onProgress) {
    try {
      const result = await this.client.put(fileName, file, {
        progress: (p) => {
          if (onProgress) {
            onProgress(p * 100) // 上传进度百分比
          }
        }
      })

      return result.url // 返回文件 URL
    } catch (error) {
      console.error('普通上传失败：', error)
      throw error
    }
  }

  /**
   * 分片上传文件到 OSS
   * @param {File} file 文件对象
   * @param {string} fileName 文件名
   * @param {function} onProgress 上传进度回调
   * @returns {Promise<string>} 上传后的文件 URL
   */
  async multipartUpload(file, fileName, onProgress) {
    try {
      const result = await this.client.multipartUpload(fileName, file, {
        progress: (p, checkpoint) => {
          if (onProgress) {
            onProgress(p * 100) // 上传进度百分比
          }
          // 如果需要支持断点续传，可保存 checkpoint
          // localStorage.setItem("oss_checkpoint", JSON.stringify(checkpoint));
        },
        partSize: 1024 * 1024 * this.checkSize, // 每个分片大小，10MB
        parallel: 4 // 并行上传的分片数
      })

      return result.url // 返回文件 URL
    } catch (error) {
      console.error('分片上传失败：', error)
      throw error
    }
  }
}

export default OSSUploader
