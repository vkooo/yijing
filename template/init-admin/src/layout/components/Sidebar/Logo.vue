<template>
  <div class="sidebar-logo-container" :class="{'collapse':collapse}">
    <transition name="sidebarLogoFade">
      <router-link v-if="collapse" key="collapse" class="sidebar-logo-link" to="/">
        <img v-if="data.logo" :src="data.logo" class="sidebar-logo">
        <h1 v-else class="sidebar-title">VK</h1>
      </router-link>
      <router-link v-else key="expand" class="sidebar-logo-link" to="/">
        <img v-if="data.logo" :src="data.logo" class="sidebar-logo">
        <h1 class="sidebar-title">{{ data.name || "VK"  }} </h1>
      </router-link>
    </transition>
  </div>
</template>

<script>
import {
		mapState
	} from 'vuex'
export default {
  name: 'SidebarLogo',
  props: {
    collapse: {
      type: Boolean,
      required: true
    }
  },
  computed: {
    ...mapState('website', ['data']),
	},
  data() {
    return {
    }
  },
}
</script>

<style lang="scss" scoped>
.sidebarLogoFade-enter-active,
.sidebarLogoFade-leave-active {
  transition: opacity 0.24s ease;
}

.sidebarLogoFade-enter,
.sidebarLogoFade-leave-to {
  opacity: 0;
}

.sidebar-logo-container {
  position: relative;
  width: var(--primary-sidebar-width, 120px);
  height: 50px;
  line-height: 50px;
  transition: width 0.24s ease;
  // background: #2b2f3a;
  text-align: center;
  overflow: hidden;

  & .sidebar-logo-link {
    height: 100%;
    width: 100%;

    & .sidebar-logo {
      width: 32px;
      height: 32px;
      vertical-align: middle;
      margin-right: 12px;
    }

    & .sidebar-title {
      display: inline-block;
      margin: 0;
      color: #fff;
      font-weight: 600;
      line-height: 50px;
      font-size: 14px;
      font-family: Avenir, Helvetica Neue, Arial, Helvetica, sans-serif;
      vertical-align: middle;
    }
  }

  &.collapse {
    .sidebar-logo-link {
      display: flex !important;
      align-items: center;
      justify-content: center;
    }

    .sidebar-logo {
      margin-right: 0px;
    }

    .sidebar-title {
      line-height: normal;
    }
  }
}
</style>
