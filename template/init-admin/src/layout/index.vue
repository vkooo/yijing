<template>
  <div :class="classObj" :style="layoutStyle" class="app-wrapper">
    <div v-if="device==='mobile'&&sidebar.opened" class="drawer-bg" @click="handleClickOutside" />
    <!-- v-if="device !=='mobile'" -->
    <sidebar
      class="sidebar-container"
      :class="leftBarClass"
      :primary-expanded="primarySidebarExpanded"
      @mousemove.native="handleSidebarMouseMove"
      @mouseleave.native="collapsePrimarySidebar"
    />
    <div :class="leftBarClass" class="main-container">
      <div :class="{'fixed-header':fixedHeader}">
        <navbar />
      </div>
      <tags-view />
      <app-main />
    </div>
  </div>
</template>

<script>
import { Navbar, Sidebar, AppMain, TagsView } from './components'

import ResizeMixin from './mixin/ResizeHandler'
import { mapState } from 'vuex'

export default {
  name: 'Layout',
  components: {
    Navbar,
    Sidebar,
    AppMain,
    TagsView
  },
  mixins: [ResizeMixin],
  data() {
    return {
      primarySidebarExpanded: false,
      primarySidebarCollapsedWidth: 54,
      primarySidebarExpandedWidth: 120
    }
  },
  computed: {
    ...mapState({
      sidebarWidth: state => state.app.sidebarWidth
    }),
    leftBarClass() {
      if (this.device !== 'mobile') {
        return 'leftBar' + this.sidebarWidth
      }
      return ''
    },
    expandedLayoutSidebarWidth() {
      const width = Number(this.sidebarWidth)
      return Number.isFinite(width) && width > 0
        ? width
        : this.primarySidebarExpandedWidth
    },
    layoutSidebarWidth() {
      if (this.device === 'mobile' || this.primarySidebarExpanded) {
        return this.expandedLayoutSidebarWidth
      }

      return this.expandedLayoutSidebarWidth -
        (this.primarySidebarExpandedWidth - this.primarySidebarCollapsedWidth)
    },
    layoutStyle() {
      const primaryExpanded = this.device === 'mobile' || this.primarySidebarExpanded
      return {
        '--layout-sidebar-width': `${this.layoutSidebarWidth}px`,
        '--primary-sidebar-width': `${primaryExpanded
          ? this.primarySidebarExpandedWidth
          : this.primarySidebarCollapsedWidth}px`
      }
    },
    sidebar() {
      return this.$store.state.app.sidebar
    },
    device() {
      return this.$store.state.app.device
    },
    fixedHeader() {
      return this.$store.state.settings.fixedHeader
    },
    classObj() {
      return {
        hideSidebar: !this.sidebar.opened,
        openSidebar: this.sidebar.opened,
        withoutAnimation: this.sidebar.withoutAnimation,
        mobile: this.device === 'mobile',
        desktop: this.device !== 'mobile',
        'primary-sidebar-expanded': this.primarySidebarExpanded
      }
    }
  },
  methods: {
    handleSidebarMouseMove(event) {
      if (this.device === 'mobile' || this.primarySidebarExpanded) return

      const sidebarLeft = event.currentTarget.getBoundingClientRect().left
      const pointerX = event.clientX - sidebarLeft
      if (pointerX <= this.primarySidebarCollapsedWidth) {
        this.primarySidebarExpanded = true
      }
    },
    collapsePrimarySidebar() {
      if (this.device !== 'mobile') {
        this.primarySidebarExpanded = false
      }
    },
    handleClickOutside() {
      this.$store.dispatch('app/closeSideBar', { withoutAnimation: false })
    }
  }
}
</script>

<style lang="scss" scoped>
  @import "~@/styles/mixin.scss";
  @import "~@/styles/variables.scss";

  .app-wrapper {
    @include clearfix;
    position: relative;
    height: 100%;
    width: 100%;
    &.mobile.openSidebar{
      position: fixed;
      top: 0;
    }
  }
  .drawer-bg {
    background: #000;
    opacity: 0.3;
    width: 100%;
    top: 0;
    height: 100%;
    position: absolute;
    z-index: 99;
  }
  .sidebar-container{
    z-index: 100;
  }

  .desktop {
    > .sidebar-container {
      width: var(--layout-sidebar-width) !important;
      transition: width 0.24s ease;
    }

    > .main-container {
      margin-left: var(--layout-sidebar-width) !important;
      transition: margin-left 0.24s ease;
    }
  }

  .fixed-header {
    position: fixed;
    top: 0;
    right: 0;
    z-index: 9;
    width: calc(100% - var(--layout-sidebar-width, #{$sideBarWidth}));
    transition: width 0.24s ease;
  }

  .hideSidebar .fixed-header {
    width: calc(100% - 54px);
  }

  .mobile .fixed-header {
    width: 100%;
  }
</style>
