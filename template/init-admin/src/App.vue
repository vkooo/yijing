<template>
  <div id="app">
    <router-view />
  </div>
</template>

<script>
import watermark from '@/utils/watermark'
import { mapState } from 'vuex'

export default {
  name: 'App',
  computed: {
    ...mapState('website', ['data'])
  },
  watch: {
    'data.name': {
      immediate: true,
      handler(val) {
        if (!val) return
        watermark.set(val)
      }
    }
  },
}
</script>