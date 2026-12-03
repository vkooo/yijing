<template>
  <div class="file-upload-wrapper">
    <!-- 已上传文件列表 -->
    <div class="file-list">
      <div v-for="(item, index) in files" :key="index" class="file-item" :title="item.name">
        <el-link :href="item.full_url" target="_blank" class="file-name">{{ item.name }}</el-link>
        <i class="el-icon-close btn-delete" @click="remove(index)" />
      </div>
    </div>

    <!-- 上传按钮放下一行 -->
    <div v-if="!files || files.length < maxCount" class="file-upload-btn">
      <el-upload
        action
        class="upload-demo compact-drag"
        :http-request="uploadRequest"
        :multiple="maxCount > 1"
        :limit="maxCount"
        :accept="accept"
        drag
        :show-file-list="false"
      >
        <div class="upload-inner">
          <i class="el-icon-upload" style="font-size: 28px;" />
          <span class="upload-text">拖动文件到此处或<em>点击上传</em></span>
        </div>
      </el-upload>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import { getToken } from '@/utils/auth'
import * as attachmentApi from '@/api/attachment'
import CryptUtil from '@/utils/crypto.js'
import SparkMD5 from 'spark-md5'
import OSSUploader from '../VkPicture/oss'

export default {
  name: 'FileUpload',
  props: {
    maxCount: { type: Number, default: 1 },
    accept: { type: String, default: '' },
    value: { type: [String, Array], default: () => [] },
    valueField: { type: String, default: 'full_url' },
    useOss: { type: Boolean, default: false }
  },
  data() {
    return {
      files: [],
      ossUploader: null,
      ossInitPromise: null,
      cryptUtil: new CryptUtil()
    }
  },
  watch: {
    value: {
      handler(val) {
        if (!val) return (this.files = [])
        if (Array.isArray(val)) {
          this.files = val.map((url) => ({ full_url: url, name: url.split('/').pop() }))
        } else if (val) {
          this.files = [{ full_url: val, name: val.split('/').pop() }]
        } else {
          this.files = []
        }
      },
      immediate: true
    }
  },
  methods: {
    async uploadRequest({ file, onSuccess, onError }) {
      try {
        const res = this.useOss
          ? await this.uploadViaOss(file)
          : await this.uploadViaLocal(file)
        const payload = res.data && typeof res.data.code !== 'undefined' ? res.data : res

        if (payload.code === 200) {
          const fileData = payload.data
          if (!fileData.name) {
            fileData.name = fileData.full_url.split('/').pop()
          }
          this.files.push(fileData)
          this.updateValue()
          onSuccess?.(fileData)
        } else {
          const msg = payload.msg || '上传失败'
          this.$message.error(msg)
          onError?.(new Error(msg))
        }
      } catch (err) {
        this.$message.error(err.message || '上传失败')
        onError?.(err)
      }
    },
    async uploadViaLocal(file) {
      const fd = new FormData()
      fd.append('file', file)

      return axios.post(this.$utils.uploadUrl(), fd, {
        headers: { authorization: `Bearer ${getToken()}` }
      })
    },
    async initOssUploader() {
      if (this.ossUploader) return this.ossUploader
      if (!this.ossInitPromise) {
        this.ossInitPromise = attachmentApi.init({ use_oss: 1 }).then(response => {
          const { config, dir } = JSON.parse(this.cryptUtil.decrypt(response.data))
          if (!config || !dir) throw new Error('OSS 配置不完整，请先配置附件 OSS')
          this.ossUploader = new OSSUploader({ config, dir })
          return this.ossUploader
        }).catch(error => {
          this.ossInitPromise = null
          throw error
        })
      }
      return this.ossInitPromise
    },
    async uploadViaOss(file) {
      const uploader = await this.initOssUploader()
      const [url, md5] = await Promise.all([
        uploader.upload(file),
        this.calculateMd5(file)
      ])
      const data = this.cryptUtil.encrypt({
        md5,
        name: file.name,
        type: file.type,
        size: file.size,
        url
      })
      return attachmentApi.callback({ data })
    },
    calculateMd5(file) {
      const chunkSize = 2 * 1024 * 1024
      const chunks = Math.ceil(file.size / chunkSize)
      const spark = new SparkMD5.ArrayBuffer()
      const reader = new FileReader()
      let currentChunk = 0

      return new Promise((resolve, reject) => {
        reader.onload = event => {
          spark.append(event.target.result)
          currentChunk += 1
          if (currentChunk < chunks) {
            loadNext()
          } else {
            resolve(spark.end())
          }
        }
        reader.onerror = () => reject(reader.error || new Error('文件读取失败'))
        const loadNext = () => {
          const start = currentChunk * chunkSize
          reader.readAsArrayBuffer(file.slice(start, Math.min(start + chunkSize, file.size)))
        }
        loadNext()
      })
    },
    remove(index) {
      this.files.splice(index, 1)
      this.updateValue()
    },
    updateValue() {
      const getValue = file => file?.[this.valueField] || file?.full_url || ''
      const val = this.maxCount === 1 ? getValue(this.files[0]) : this.files.map(getValue)
      this.$emit('input', val)
      this.$emit('change', val)
    }
  }
}
</script>

<style scoped>
/* 容器加宽 */
.file-upload-wrapper {
  display: flex;
  flex-direction: column;
  gap: 15px; /* 已上传列表和按钮之间的间距 */
  width: 400px; /* 进一步加宽到 400px */
}

/* 已上传文件列表项 */
.file-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: #f8f9fb;
  padding: 12px 16px; /* 增加内边距 */
  border-radius: 8px;
  border: 1px solid #ebeef5;
  font-size: 14px;
  transition: all 0.3s;
}

.file-item:hover {
  background: #fff;
  box-shadow: 0 2px 12px 0 rgba(0,0,0,0.05);
}

/* 核心：大尺寸拖拽框 */
.compact-drag {
  width: 100%;
}

.compact-drag ::v-deep .el-upload {
  width: 100%;
}

.compact-drag ::v-deep .el-upload-dragger {
  width: 100% !important;
  height: 120px !important; /* 高度提升到 120px */
  padding: 20px 0 !important; /* 增加上下内边距 */
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  border: 2px dashed #dcdfe6;
  border-radius: 8px;
  background-color: #fafafa;
  transition: all 0.3s cubic-bezier(.645,.045,.355,1);
}

/* Hover 效果强化 */
.compact-drag ::v-deep .el-upload-dragger:hover {
  border-color: #409eff;
  background-color: #f0f7ff;
}

/* 图标进一步放大 */
.compact-drag ::v-deep .el-icon-upload {
  margin: 0 0 12px 0 !important; /* 增加图标下方的间距 */
  font-size: 48px !important; /* 放大图标 */
  color: #909399;
  line-height: 1;
}

.compact-drag ::v-deep .el-upload-dragger:hover .el-icon-upload {
  color: #409eff;
  transform: translateY(-5px); /* 悬停时图标轻微上浮 */
  transition: transform 0.3s;
}

/* 文案排版 */
.upload-text {
  font-size: 14px; /* 字号略微调大 */
  color: #606266;
  line-height: 1.5;
}

.upload-text em {
  font-style: normal;
  color: #409eff;
  font-weight: bold;
  margin-left: 5px;
  text-decoration: underline; /* 给点击文字加下划线增加引导感 */
}

/* 删除按钮 */
.btn-delete {
  cursor: pointer;
  color: #909399;
  font-size: 18px;
}

.btn-delete:hover {
  color: #f56c6c;
}
</style>
