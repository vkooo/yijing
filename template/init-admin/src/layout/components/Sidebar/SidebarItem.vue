<template>
  <div v-if="!item.hidden" :class="{menuTwo:subOpened}">
    <template v-if="hasOneShowingChild(item.children,item) && (!onlyOneChild.children||onlyOneChild.noShowingChildren)&&!item.alwaysShow">
      <app-link v-if="onlyOneChild.meta" :to="resolvePath(onlyOneChild.path)">
        <el-menu-item :index="resolvePath(onlyOneChild.path)"  :class="{'submenu-title-noDropdown':!isNest}">
          <template v-if="(!item.children || item.children.length <= 1)">
            <div class="el-submenu__title" :class="{titles:level == 0}">
              <!-- <i :class="'menu-icon el-icon-' + item.meta.icon"></i> -->
              <template v-if="item.meta.icon">
                <i v-if="item.meta.icon.includes('el-icon')" :class="'menu-icon el-icon-' + item.meta.icon"></i>
                <svg-icon v-else :icon-class="item.meta.icon" class="menu-icon"/>
              </template>
              <span>{{onlyOneChild.meta.title}}</span>
            </div>
          </template>
          <item v-else :icon="onlyOneChild.icon||(item&&item.meta.icon)" :title="onlyOneChild.meta.title" />
        
        </el-menu-item>
      </app-link>
    </template>

    <el-submenu v-else class="subMenu2" ref="subMenu" 
      :class="!subOpened ? 'styleTwo' : ''"
      :index="resolvePath(item.path)" popper-append-to-body>
      <template slot="title">
        <item v-if="item.meta" :level="level+1" :icon="item.meta && item.meta.icon" :title="item.meta.title" />
      </template>
      <sidebar-item
        v-for="child in item.children"
        :key="child.path"
        :is-nest="true"
        :item="child"
        :base-path="resolvePath(child.path)"
        class="nest-menu"
      />
    </el-submenu>
  </div>
</template>

<script>
import path from 'path'
import { isExternal } from '@/utils/validate'
import Item from './Item'
import AppLink from './Link'
import FixiOSBug from './FixiOSBug'
import { mapGetters } from 'vuex'

export default {
  name: 'SidebarItem',
  components: { Item, AppLink },
  mixins: [FixiOSBug],
  computed: {
    ...mapGetters([
      'sidebar'
    ]),
    subOpened() {
      return !this.sidebar.subOpened
    }
  },
  props: {
    // route object
    item: {
      type: Object,
      required: true
    },
    isNest: {
      type: Boolean,
      default: false
    },
    basePath: {
      type: String,
      default: ''
    },
    level: {
      type: Number,
      default: 0
    },
  },
  data() {
    // To fix https://github.com/PanJiaChen/vue-admin-template/issues/237
    // TODO: refactor with render function
    this.onlyOneChild = null
    return {}
  },
  methods: {
    hasOneShowingChild(children = [], parent) {
      const showingChildren = children.filter(item => {
        if (item.hidden) {
          return false
        } else {
          // Temp set(will be used if only has one showing child)
          this.onlyOneChild = item
          return true
        }
      })

      // When there is only one child router, the child router is displayed by default
      if (showingChildren.length === 1) {
        return true
      }

      // Show parent if there are no child router to display
      if (showingChildren.length === 0) {
        this.onlyOneChild = { ... parent, path: '', noShowingChildren: true }
        return true
      }

      return false
    },
    resolvePath(routePath) {
      if (isExternal(routePath)) {
        return routePath
      }
      if (isExternal(this.basePath)) {
        return this.basePath
      }
      return path.resolve(this.basePath, routePath)
    }
  }
}
</script>

</script>
<style lang="scss" scoped>
.menu-one{
  position: relative;
  .menu-item{
    padding: 0 20px;
    height: 50px;
    line-height: 50px;
    font-size: 14px;
    color: #D7DBE0;;
    transition: border-color .3s, background-color .3s, color .3s;
    box-sizing: border-box;
    white-space: nowrap;
    cursor: pointer;
    display: flex;
    justify-items: center;
    align-items: center;  
    .menu-icon{
      font-size: 18px;
      margin-right: 10px;
      vertical-align: middle;
    }
    &.active{
      background: rgba(67, 127, 253 ,.5);
      // color: #ffffff;
    }
    &:hover{
      background: rgba(67, 127, 253 ,.2);
    }
  }
}
.el-scrollbar{
  height: calc(100% - 50px);
}
.subMenu1{
  .titles{
  padding: 0 20px;
  }
}

.styleTwo .subMenu2{
  background: #5f5f66;
}
.styleTwo .el-submenu__title{
  color: #ffffff;
}
.menuTwo .titles i{
  vertical-align: middle;
  margin-right: 5px;
  width: 24px;
  text-align: center;
  font-size: 18px;
  color: #909399!important;
}
.menuTwo .titles span{
  display: inline-block !important;
  visibility: visible !important;
  width: auto !important;
  height: auto !important;
  color: #303133;
}
.menuTwo .titles.hide span{
  visibility: hidden !important;
}


::v-deep.nest-menu .el-menu-item{
  padding: 0 !important;
}

</style>
