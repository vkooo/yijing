<template>
  <div class="pictrue-acea-row">
    <div v-for="(item, index) in pics" :key="item || index" class="pictrue">
      <el-image :src="item" :preview-src-list="pics" />
      <i class="el-icon-error btndel" @click="remove(index)" />
    </div>

    <div v-if="!pics || pics.length < maxCount" class="pic" @click="click">
      <el-image
        class="pictrue"
      >
        <template slot="error">
          <i class="el-icon-upload2" />
        </template>
      </el-image>
    </div>
  </div>
</template>
<script>

export default {
  props: {
    maxCount: {
      default: 1,
      type: Number,
      flag: false
    },
    lists: {
      type: [Array, String],
      default: function() {
        return []
      }
    },
    value: {
      type: [String, Array],
      default: ''
    },
    required: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      pics: []
    }
  },
  watch: {
    value: {
      handler(val) {
        if (Array.isArray(val)) {
          this.pics = val
        } else if (val) {
          this.pics = [val]
        } else {
          this.pics = []
        }
      },
      immediate: true
    }
  },
  methods: {
    click() {
      const that = this
      this.$vkPicture(function(data) {
        if (that.pics) {
          that.pics = that.pics.concat(data.urls)
        } else {
          that.pics = data.urls
        }
        that.updateValue()
        // that.$forceUpdate()
      }, this.maxCount)
    },
    remove(index) {
      this.pics.splice(index, 1)
      this.updateValue()
    },
    updateValue() {
      const value = this.maxCount === 1 ? (this.pics[0] || '') : this.pics
      this.$emit('input', value)
      this.$emit('change', value)
    }
  }
}
</script>
<style scoped lang="scss">

</style>
