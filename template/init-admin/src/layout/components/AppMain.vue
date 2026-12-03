<template>
  <section
    class="app-main"
    :class="{ mobile: isMobile }"
    :style="sectionStyle"
  >
    <transition name="fade-transform" mode="out-in">
      <keep-alive :include="cachedViews">
        <router-view :key="key" />
      </keep-alive>
    </transition>
  </section>
</template>

<script>
let hasDeviceChanged = false;
export default {
  name: 'AppMain',
  props: {
    transitionName: {
      type: String,
      default: 'fade-transform', 
    },
    fixedHeight: {
      type: Number,
      default: 70, 
    }
  },
  watch: {
    device: {
      handler(newVal, oldVal){
        if (!hasDeviceChanged) {
          hasDeviceChanged = true
          return
        }
        if(newVal !== oldVal){
          location.reload();
        }
      },
      deep: true,
      immediate: false,
    }
  },
  computed: {
    cachedViews() {
      return this.$store.state.tagsView.cachedViews;
    },
    device() {
      return this.$store.state.app.device;
    },
    isMobile() {
      return this.device === 'mobile';
    },
    key() {
      return this.$route.fullPath; 
    },
    sectionStyle() {
      const base = this.isMobile
        ? {
            overflow: "auto",
            overflowX: "hidden",
            height: `calc(100vh - ${this.fixedHeight}px)`,
            minHeight: `calc(100vh - ${this.fixedHeight}px)`,
            WebkitOverflowScrolling: 'touch',
          }
        : {
            overflow: 'hidden',
            height: 'auto',
          };

      return {
        width: '100%',
        position: 'relative',
        ...base,
      };
    },
  },
};
</script>

<style scoped lang="scss">
$app-main-padding-pc: 50px;
$app-main-padding-mobile: 70px;
$app-main-padding-tags: 84px;

.app-main {
  min-height: calc(100vh - #{$app-main-padding-pc});
  width: 100%;
  position: relative;
  overflow: hidden;

  &.mobile {
    overflow: auto;
    -webkit-overflow-scrolling: touch;
    height: calc(100vh - #{$app-main-padding-mobile});
    min-height: calc(100vh - #{$app-main-padding-mobile});
    overflow-x: hidden;
  }
}

.fixed-header + .app-main {
  padding-top: $app-main-padding-pc;
}

.hasTagsView {
  .app-main {
    min-height: calc(100vh - #{$app-main-padding-tags});
  }

  .fixed-header + .app-main {
    padding-top: $app-main-padding-tags;
  }
}
</style>