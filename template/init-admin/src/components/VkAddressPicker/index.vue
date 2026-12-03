<template>
  <div class="vk-address-picker">
    <el-input
      :value="selectedAddress"
      readonly
      clearable
      :placeholder="placeholder"
      @clear="clearLocation"
    >
      <el-button slot="append" icon="el-icon-location" @click="openPicker">地图选址</el-button>
    </el-input>

    <p v-if="hasLocation" class="location-tip">
      已选位置：{{ selectedAddress }}
    </p>

    <div class="coordinate-fields">
      <div class="coordinate-field">
        <span class="coordinate-label">纬度</span>
        <el-input-number
          v-model="latitudeValue"
          :min="-90"
          :max="90"
          :precision="7"
          :step="0.0000001"
          :controls="false"
          placeholder="地图选中后自动填入"
        />
      </div>
      <div class="coordinate-field">
        <span class="coordinate-label">经度</span>
        <el-input-number
          v-model="longitudeValue"
          :min="-180"
          :max="180"
          :precision="7"
          :step="0.0000001"
          :controls="false"
          placeholder="地图选中后自动填入"
        />
      </div>
    </div>
    <p class="coordinate-tip">经纬度可手动修改，纬度范围 -90～90，经度范围 -180～180。</p>

    <el-dialog
      :title="pickerTitle"
      :visible.sync="pickerVisible"
      append-to-body
      width="min(900px, 92vw)"
      custom-class="vk-address-picker-dialog"
    >
      <p v-if="privacyTip" class="privacy-tip">{{ privacyTip }}</p>
      <iframe
        v-if="pickerVisible && normalizedProvider === 'tencent'"
        class="map-frame"
        :src="pickerUrl"
        :title="pickerTitle"
        allow="geolocation *"
      />
      <div v-else-if="pickerVisible" class="amap-picker">
        <div class="amap-search">
          <el-input v-model="searchKeyword" placeholder="搜索门店、道路或小区" @keyup.enter.native="searchAmap" />
          <el-button type="primary" :loading="searching" @click="searchAmap">搜索</el-button>
        </div>
        <div ref="amapContainer" class="map-frame" />
        <div v-if="searchResults.length" class="amap-results">
          <button
            v-for="(item, index) in searchResults"
            :key="item.id || index"
            type="button"
            class="amap-result"
            @click="selectAmapPoi(item)"
          >
            <strong>{{ item.name }}</strong>
            <span>{{ item.address || item.district }}</span>
          </button>
        </div>
      </div>
    </el-dialog>
  </div>
</template>

<script>
export default {
  name: 'VkAddressPicker',
  props: {
    value: {
      type: [Object, String],
      default: null
    },
    mapKey: {
      type: String,
      required: true
    },
    mapProvider: {
      type: String,
      default: 'tencent'
    },
    mapReferer: {
      type: String,
      default: 'vk_referer'
    },
    mapSecurityCode: {
      type: String,
      default: ''
    },
    placeholder: {
      type: String,
      default: '请在地图中选择门店地址'
    },
    pickerTitle: {
      type: String,
      default: '选择门店地址'
    },
    privacyTip: {
      type: String,
      default: '搜索或移动地图后，请点击地图下方的具体地址条目；选中后会自动返回门店表单。门店地址和坐标只用于后台距离计算，不会下发给公开页面。'
    }
  },
  data() {
    return {
      pickerVisible: false,
      amap: null,
      amapMarker: null,
      amapGeocoder: null,
      amapPlaceSearch: null,
      searchKeyword: '',
      searchResults: [],
      searching: false
    }
  },
  computed: {
    normalizedProvider() {
      return String(this.mapProvider).toLowerCase() === 'amap' ? 'amap' : 'tencent'
    },
    normalizedValue() {
      if (this.value && typeof this.value === 'object') return this.value
      if (typeof this.value !== 'string' || !this.value) return {}
      try {
        return JSON.parse(this.value) || {}
      } catch (e) {
        return {}
      }
    },
    selectedAddress() {
      return this.normalizedValue.address || ''
    },
    hasLocation() {
      return Boolean(
        this.selectedAddress &&
        Number.isFinite(Number(this.normalizedValue.latitude)) &&
        Number.isFinite(Number(this.normalizedValue.longitude))
      )
    },
    latitudeValue: {
      get() {
        const value = this.normalizedValue.latitude
        return value === '' || value === null || typeof value === 'undefined'
          ? undefined
          : Number(value)
      },
      set(value) {
        this.updateCoordinate('latitude', value)
      }
    },
    longitudeValue: {
      get() {
        const value = this.normalizedValue.longitude
        return value === '' || value === null || typeof value === 'undefined'
          ? undefined
          : Number(value)
      },
      set(value) {
        this.updateCoordinate('longitude', value)
      }
    },
    pickerUrl() {
      if (this.normalizedProvider !== 'tencent') return ''
      const params = new URLSearchParams({
        search: '1',
        type: '1',
        key: this.mapKey,
        referer: this.mapReferer
      })
      return `https://apis.map.qq.com/tools/locpicker?${params.toString()}`
    }
  },
  mounted() {
    window.addEventListener('message', this.receiveLocation)
  },
  beforeDestroy() {
    window.removeEventListener('message', this.receiveLocation)
    if (this.amap) this.amap.destroy()
  },
  methods: {
    openPicker() {
      if (!this.mapKey) {
        this.$message.error('请先在后台系统配置中填写地图 Key')
        return
      }
      this.pickerVisible = true
      if (this.normalizedProvider === 'amap') {
        this.$nextTick(this.initAmap)
      }
    },
    clearLocation() {
      this.$emit('input', null)
      this.$emit('change', null)
    },
    updateCoordinate(field, value) {
      const location = {
        ...this.normalizedValue,
        [field]: value === '' || value === null || typeof value === 'undefined'
          ? null
          : Number(value)
      }
      this.$emit('input', location)
      this.$emit('change', location)
    },
    receiveLocation(event) {
      const allowedOrigins = [
        'https://apis.map.qq.com',
        'https://mapapi.qq.com'
      ]
      if (!allowedOrigins.includes(event.origin)) return
      const data = event.data || {}
      if (data.module !== 'locationPicker' || !data.latlng) return

      const addressParts = [data.poiaddress, data.poiname]
        .filter(Boolean)
        .filter((part, index, list) => index === 0 || !list[0].includes(part))
      const location = {
        address: addressParts.join(' ') || '地图选定位置',
        latitude: Number(data.latlng.lat),
        longitude: Number(data.latlng.lng)
      }

      if (!Number.isFinite(location.latitude) || !Number.isFinite(location.longitude)) {
        this.$message.error('地图没有返回有效坐标，请重新选择')
        return
      }

      this.$emit('input', location)
      this.$emit('change', location)
      this.pickerVisible = false
    },
    loadAmap() {
      window._AMapSecurityConfig = this.mapSecurityCode
        ? { securityJsCode: this.mapSecurityCode.trim() }
        : undefined
      if (window.AMap) return Promise.resolve(window.AMap)
      if (window.__vkAmapLoading) return window.__vkAmapLoading

      window.__vkAmapLoading = new Promise((resolve, reject) => {
        const callback = `__vkAmapLoaded${Date.now()}`
        window[callback] = () => {
          delete window[callback]
          resolve(window.AMap)
        }
        const script = document.createElement('script')
        script.src = `https://webapi.amap.com/maps?v=2.0&key=${encodeURIComponent(this.mapKey)}&plugin=AMap.Geocoder,AMap.PlaceSearch&callback=${callback}`
        script.onerror = () => {
          delete window[callback]
          window.__vkAmapLoading = null
          reject(new Error('高德地图加载失败'))
        }
        document.head.appendChild(script)
      })
      return window.__vkAmapLoading
    },
    async initAmap() {
      try {
        const AMap = await this.loadAmap()
        if (!this.pickerVisible || !this.$refs.amapContainer) return
        if (this.amap) this.amap.destroy()
        const hasCoordinates = this.hasLocation
        const center = hasCoordinates
          ? [this.longitudeValue, this.latitudeValue]
          : [116.397428, 39.90923]
        this.amap = new AMap.Map(this.$refs.amapContainer, {
          zoom: hasCoordinates ? 16 : 11,
          center
        })
        this.amapGeocoder = new AMap.Geocoder()
        this.amapPlaceSearch = new AMap.PlaceSearch({ pageSize: 20, pageIndex: 1 })
        if (hasCoordinates) this.setAmapMarker(center)
        this.amap.on('click', event => this.reverseAmapLocation(event.lnglat))
      } catch (error) {
        this.$message.error(error.message || '高德地图初始化失败，请检查 Key 和安全密钥')
      }
    },
    setAmapMarker(position) {
      if (!this.amap || !window.AMap) return
      if (this.amapMarker) this.amap.remove(this.amapMarker)
      this.amapMarker = new window.AMap.Marker({ position })
      this.amap.add(this.amapMarker)
      this.amap.setCenter(position)
    },
    reverseAmapLocation(lnglat) {
      this.amapGeocoder.getAddress(lnglat, (status, result) => {
        if (status !== 'complete' || !result.regeocode) {
          this.$message.error('未能解析该位置，请重新选择')
          return
        }
        this.commitAmapLocation(
          result.regeocode.formattedAddress || '地图选定位置',
          lnglat.getLat(),
          lnglat.getLng()
        )
      })
    },
    searchAmap() {
      const keyword = this.searchKeyword.trim()
      if (!keyword || !this.amapPlaceSearch) return
      this.searching = true
      this.amapPlaceSearch.search(keyword, (status, result) => {
        this.searching = false
        this.searchResults = status === 'complete' && result.poiList
          ? result.poiList.pois.filter(item => item.location)
          : []
        if (!this.searchResults.length) this.$message.warning('没有搜索到相关地址')
      })
    },
    selectAmapPoi(poi) {
      const address = [poi.pname, poi.cityname, poi.adname, poi.address, poi.name]
        .filter(Boolean)
        .filter((part, index, list) => index === 0 || !String(list[index - 1]).includes(part))
        .join('')
      this.commitAmapLocation(address || poi.name, poi.location.getLat(), poi.location.getLng())
    },
    commitAmapLocation(address, latitude, longitude) {
      const location = { address, latitude: Number(latitude), longitude: Number(longitude) }
      if (!Number.isFinite(location.latitude) || !Number.isFinite(location.longitude)) {
        this.$message.error('地图没有返回有效坐标，请重新选择')
        return
      }
      this.setAmapMarker([location.longitude, location.latitude])
      this.$emit('input', location)
      this.$emit('change', location)
      this.pickerVisible = false
    }
  }
}
</script>

<style scoped>
.vk-address-picker {
  width: 100%;
}

.location-tip,
.privacy-tip,
.coordinate-tip {
  margin: 8px 0 0;
  color: #909399;
  font-size: 12px;
  line-height: 1.5;
}

.privacy-tip {
  margin: 0 0 12px;
}

.coordinate-fields {
  display: flex;
  gap: 12px;
  margin-top: 12px;
}

.coordinate-field {
  display: flex;
  flex: 1;
  align-items: center;
  min-width: 0;
}

.coordinate-label {
  flex: 0 0 auto;
  margin-right: 8px;
  color: #606266;
}

.coordinate-field ::v-deep .el-input-number,
.coordinate-field ::v-deep .el-input {
  width: 100%;
}

.coordinate-field ::v-deep .el-input__inner {
  text-align: left;
}

@media (max-width: 640px) {
  .coordinate-fields {
    flex-direction: column;
  }
}

.map-frame {
  display: block;
  width: 100%;
  height: min(620px, 68vh);
  border: 0;
}

.amap-search {
  display: flex;
  gap: 8px;
  margin-bottom: 10px;
}

.amap-results {
  max-height: 180px;
  overflow: auto;
  border: 1px solid #ebeef5;
}

.amap-result {
  display: flex;
  width: 100%;
  padding: 9px 12px;
  flex-direction: column;
  border: 0;
  border-bottom: 1px solid #ebeef5;
  background: #fff;
  text-align: left;
  cursor: pointer;
}

.amap-result:hover {
  background: #f5f7fa;
}

.amap-result span {
  margin-top: 3px;
  color: #909399;
  font-size: 12px;
}
</style>
