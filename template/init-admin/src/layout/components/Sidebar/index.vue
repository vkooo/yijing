<template>
  <div
    v-if="isMobileCollapse || !isMobile"
    :class="{
      'has-logo': showLogo,
      'primary-expanded': isMobile || primaryExpanded,
      'primary-collapsed': !isMobile && !primaryExpanded
    }"
  >
    <logo v-if="showLogo" :collapse="isCollapse" />
    <el-scrollbar wrap-class="scrollbar-wrapper">
      <template v-if="subOpened || (!isMobile && subOpened)">
        <el-menu
          :default-active="activeMenu"
          :collapse="isCollapse"
          :background-color="variables.menuBg"
          :text-color="variables.menuText"
          :unique-opened="true"
          :active-text-color="variables.menuActiveText"
          :collapse-transition="false"
          mode="vertical"
          class="subMenu1"
          @select="handleSelect"
        >
          <ul v-for="item in menuList" :key="item.path" style="padding: 0;">
            <li v-if="item.meta && !item.hidden">
              <div class="menu menu-one">
                <div class="menu-item" :class="{ active: pathCompute(item) }" @click="goPath(item)">
                  <div v-if="item.icon">
                    <i v-if="item.icon.includes('el-icon')" :class="'menu-icon el-icon-' + item.icon"></i>
                    <svg-icon v-else :icon-class="item.icon" class="menu-icon"/>
                  </div>
                
                  <span>{{ item.title }}</span>
                </div>
              </div>
            </li>
          </ul>
        </el-menu>
        <el-menu
            v-if="subOpened && subMenuList && subMenuList.length > 0"
            class="menuOpen"
            :default-active="activeMenu"
            background-color="#ffffff"
            text-color="#303133"
            :unique-opened="false"
            active-text-color="#303133"
            mode="vertical"
            @select="handleSelect"
          >
          <div style="height: 100%;">
              <div class="sub-title">{{ menu_name }}</div>
              <el-scrollbar wrap-class="scrollbar-wrapper">
                <div v-for="(itm, idx) in subMenuList" :key="idx" :class="{ active: pathCompute(itm) }" v-if="!itm.hidden">
                  <template
                    v-if="
                      hasOneShowingChild(itm.children, itm) &&
                        (!onlyOneChild.children ||
                          onlyOneChild.noShowingChildren) &&
                        !itm.alwaysShow
                    "
                  >
                    <app-link
                      v-if="onlyOneChild"
                      :to="resolvePath(onlyOneChild.path)"
                    >
                      <el-menu-item :index="resolvePath(onlyOneChild.path)">
                        <item :icon="onlyOneChild.meta.icon||(itm.meta && itm.meta.icon)" :title="onlyOneChild.meta.title" />
                      </el-menu-item>
                    </app-link>
                  </template>
                  <el-submenu
                    v-else
                    ref="subMenu"
                    :index="resolvePath(itm.path)"
                    popper-append-to-body
                  >
                    <template slot="title">
                      <item
                        v-if="itm"
                        :icon="itm && itm.meta.icon"
                        :title="itm.meta.title"
                      />
                    </template>
                    <sidebar-item
                      v-for="(child, index) in itm.children"
                      :key="index"
                      :is-nest="true"
                      :item="child"
                      :base-path="resolvePath(child.path)"
                      :isCollapse="isCollapse"
                      class="nest-menu"
                    />
                  </el-submenu>
                </div>
              </el-scrollbar>
            </div>

        </el-menu>
      </template>
      <template v-if="!subOpened">
        <el-menu
          :default-active="activeMenu"
          :collapse="true"
          :background-color="variables.menuBg"
          text-color="#ffffff"
          :unique-opened="true"
          active-text-color="#ffffff"
          :collapse-transition="false"
          mode="vertical"
          class="menuStyle2"
          @select="handleSelect"
        >
          <template>
            <sidebar-item
              v-for="route in menuList"
              :key="route.path"
              :item="route"
              :base-path="resolvePath(route.path)"
              class="style2"
            />
          </template>
        </el-menu>
      </template>

      
    </el-scrollbar>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import Logo from './Logo'
import SidebarItem from './SidebarItem'
import variables from '@/styles/variables.scss'
import { isExternal } from "@/utils/validate";
import path from "path";
import Item from './Item'
import AppLink from './Link'


export default {
  components: { SidebarItem, Logo, Item, AppLink },
  props: {
    primaryExpanded: {
      type: Boolean,
      default: false
    }
  },
  data() {
    this.onlyOneChild = null;
    return {
      menu_name: "",
      subMenuList: []
    };
  },
  mounted() {
    this.getSubMenu();
  },
  computed: {
    ...mapGetters([
      "routes",
      'sidebar'
    ]),
    activeMenu() {
      const route = this.$route
      const { meta, path } = route
      // if set path, the sidebar will highlight the path you set
      if (meta.activeMenu) {
        return meta.activeMenu
      }
      const o = this.menuList.find(item=>item.id == route.meta.root_id)
      this.goPath(o, false)

      return path
    },
    menuList(){
      let arr = JSON.parse(JSON.stringify(this.routes));
     
      return arr
    },
    showLogo() {
      return this.$store.state.settings.sidebarLogo
    },
    variables() {
      return variables
    },
    isCollapse() {
      return this.isMobile ? !this.sidebar.opened : !this.primaryExpanded
    },
    subOpened() {
      return !this.sidebar.subOpened
    },
    isMobileCollapse() {
      return this.sidebar.isMobileCollapse
    },
    device() {
      return this.$store.state.app.device;
    },
    isMobile() {
      return this.device === 'mobile';
    },
  },
  watch: {
    subMenuList:{
      handler(newValue, oldValue){
        if(newValue){
          this.setMenuWidth();
        }
      },
      deep: true,
      immediate: true
    }
  },
  methods:{
    getSubMenu(){
      let routes = this.routes 
      for (let i = 0; i < routes.length; i++) {
        
       if(this.pathCompute(routes[i])){

          if(this.menuList[i].subShow){
            this.menu_name = this.menuList[i].title;
            this.subMenuList = this.routes[i].children
          }
       }
      }
      this.$store.commit("app/SET_SUB_ROUTES", this.subMenuList)
      window.localStorage.setItem("subMenuList", this.subMenuList);
    },
    resolvePath(routePath) {
      if (isExternal(routePath)) {
        return routePath;
      }
      if (isExternal(this.basePath)) {
        return routePath;
      }
      return path.resolve(routePath, routePath);
    },
    /**
     * 跳转到指定菜单路由
     * @param {Object} menuItem 当前菜单项
     * @param {Boolean} shouldNavigate 是否执行跳转，默认 true
     */
    goPath(menuItem, shouldNavigate = true) {
      if (!menuItem) return;

      this.menu_name = menuItem.title;

      if (menuItem.children?.length && menuItem.subShow) {
        this.handleSubMenu(menuItem, shouldNavigate);
      } else {
        this.handleSingleMenu(menuItem, shouldNavigate);
      }
    },

    /**
     * 处理有子菜单的情况
     * @param {Object} parentMenu 父菜单
     * @param {Boolean} shouldNavigate 是否跳转
     */
    handleSubMenu(parentMenu, shouldNavigate) {
      const children = parentMenu.children || [];
      this.subMenuList = children;
      this.$store.commit("app/SET_SUB_ROUTES", children);
      this.cacheSubMenu(children);

      if (shouldNavigate) {
        const targetPath = this.getFirstVisibleLeafPath(children);
        if (targetPath) {
          parentMenu.route = targetPath;
          this.navigateTo(targetPath);
        }
      }
    },

    /**
     * 处理无子菜单的情况
     * @param {Object} menuItem 当前菜单项
     * @param {Boolean} shouldNavigate 是否跳转
     */
    handleSingleMenu(menuItem, shouldNavigate) {
      this.subMenuList = [];
      this.$store.commit("app/SET_SUB_ROUTES", []);
      this.cacheSubMenu([]);

      if (shouldNavigate) {
        const targetPath = this.resolvePath(menuItem.path);
        this.navigateTo(targetPath);
      }
    },

    /**
     * 缓存当前子菜单
     */
    cacheSubMenu(menuList) {
      try {
        const old = localStorage.getItem("subMenuList");
        const serialized = JSON.stringify(menuList);
        if (serialized !== old) {
          localStorage.setItem("subMenuList", serialized);
        }
      } catch (e) {
        console.warn("缓存子菜单失败:", e);
      }
    },

    /**
     * 获取第一个可见叶子节点路径
     * @param {Array} children 子菜单
     * @returns {String}
     */
    getFirstVisibleLeafPath(children) {
      const leaves = this.getLeafNodes(children);
      const first = leaves.find(item => !item.hidden || item.hidden === 0);
      return first ? this.resolvePath(first.path) : "";
    },

    /**
     * 获取所有叶子节点
     * @param {Array} data 菜单数组
     * @returns {Array}
     */
    getLeafNodes(data = []) {
      const result = [];

      const collect = (node) => {
        if (Array.isArray(node.children) && node.children.length > 0) {
          node.children.forEach(collect);
        } else {
          result.push(node);
        }
      };

      data.forEach(collect);
      return result;
    },

    /**
     * 路由跳转封装
     * @param {String} path 路由地址
     */
    navigateTo(path) {
      if (path && path !== this.$route.path) {
        console.log(path)
        this.$router.push({
          path: path
        });
      }
    },
    // goPath(item, to = true) {
    //   // console.log(item)
    //   if(!item) return
    //   this.menu_name = item.title;
    //   if (item.children && item.subShow) {
    //     // console.log(this.pathCompute(item.children)+ 'sdxsds');
    //     this.subMenuList = item.children;
    //     this.$store.commit("app/SET_SUB_ROUTES", item.children)
    //     // console.log(this.subMenuList)
    //     window.localStorage.setItem("subMenuList", item.children);
    //     if(to){
    //       let goUrl = this.resolvePath(this.getRedirect(this.getChild(item.children)));
    //       item.route = goUrl;
    //       this.$router.push({
    //         path: goUrl
    //       });
    //     }
    //   } else {
    //     this.$store.commit("app/SET_SUB_ROUTES", [])
        
    //     this.subMenuList = [];
    //     window.localStorage.setItem("subMenuList",[]);
    //     if(to){
    //       let goUrl = this.resolvePath(item.path);
    //       this.$router.push({
    //         path: goUrl
    //       });
    //     }
    //   }
    // },
    // getChild(data) {
    //   const result = [];
    //   data.forEach(item => {
    //     // 遍历树
    //     const loop = data => {
    //       let child = data.children;
    //       if (child) {
    //         // 是否有子节点，有则继续遍历下一级，无则是叶子节点
    //         for (let i = 0; i < child.length; i++) {
    //           loop(child[i]);
    //         }
    //       } else {
    //         result.push(data);
    //       }
    //     };
    //     loop(item);
    //   });
    //   return result;
    // },
    // getRedirect(children) {
    //   const found = children.find(item => item.hidden === 0);
    //   return found ? found.path : "";
    // },
    pathCompute(data) {
      let path 
      if(this.$route.matched.length > 0){
        path = this.$route.matched[this.$route.matched.length - 1].path
      }else{
        path = this.$route.path
      }
      const loop = child => {
        // 是否有子节点，有则继续遍历下一级，无则是叶子节点
        for (let i = 0; i < child.length; i++) {
          if(path == child[i]['path']){
            return true;
          }
          if(loop(child[i].children || [])){
            return true;
          };
        }  
        return false;        
      };      
      if(!loop(data.children || [])){

        return path == data.path;
      }
      return true;
    },
    setMenuWidth() {
      this.$store.commit("app/SET_SIDEBAR_WIDTH");
    },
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
        this.onlyOneChild = { ... parent, noShowingChildren: true }

        return true
      }

      return false
    },
    handleSelect(){
      if(this.isMobile){
        this.$store.commit('app/SET_MOBILE_COLLAPSE', false)
      }
    },
  }
}
</script>
<style lang="scss" scoped>
  @import "~@/styles/variables.scss";
 
.menu-one {
  position: relative;
  .menu-item {
    padding: 0 20px;
    height: 56px;
    line-height: 56px;
    font-size: 14px;
    transition: width 0.24s ease, padding 0.24s ease,
      border-color 0.3s, background-color 0.3s, color 0.3s;
    box-sizing: border-box;
    white-space: nowrap;
    display: flex;
    align-items: center;
    cursor: pointer;
    width: var(--primary-sidebar-width, 120px);
    .menu-icon {
      width: 1em;
      height: 1em;
      margin-right: 5px;
      text-align: center;
      color: $menuText;
    }
    span{
      display: inline-block;
      color: $menuText;
      max-width: 70px;
      overflow: hidden;
      opacity: 1;
      transform: translateX(0);
      transition: opacity 0.18s ease, transform 0.24s ease, max-width 0.24s ease;
    }
    &.active {
      background: rgba(67, 127, 253, 0.5);
    }
    &:hover {
      background: rgba(67, 127, 253, 0.2);
      
    }
  }
  .menu-two {
    position: absolute;
    left: 130px;
    top: 0;
    box-shadow: 2px 0px 4px 0px rgba(0, 0, 0, 0.06);
    width: 140px;
    background: #000000;
    .two-list {
      font-size: 13px;
      color: #ffffff;
      line-height: 46px;
      padding: 0 20px;
    }
  }
}

.menuOpen {
  width: 140px !important;
  height: 100%;
  background: #ffffff;
  position: fixed;
  top: 0;
  left: var(--primary-sidebar-width, #{$sideBarWidth});
  transition: left 0.24s ease;
  box-shadow: 2px 0px 4px 0px rgba(0, 0, 0, 0.06);
  .subMenu2{
    background: #ffffff!important;
  }
  .sub-title {
    font-weight: 600;
    color: #303133;
    font-size: 18px;
    padding: 20px;
  }
  ::v-deep.el-menu-item,::v-deep.el-submenu__title {
    height: 46px;
    line-height: 46px;
    font-size: 13px;
    
    &:hover {
      background: #ECF2FE !important;
      color: #303133 !important;
      .el-submenu__title{
        background: #ECF2FE !important;
      }
    }
  }
   ::v-deep.subMenu2 .el-submenu__title{
    padding-left: 15px!important;
  }
  ::v-deep.router-link-active .el-menu-item,
  ::v-deep.el-menu-item.is-active,
  ::v-deep .router-link-active .el-submenu__title
  //, ::v-deep.active .el-menu-item
  {
    background: #ECF2FE !important;
  }
}

::v-deep.menus-new .el-icon-arrow-down {
  display: none;
}
::v-deep.el-submenu .el-menu-item {
  min-width: 140px !important;
  font-size: 13px;
}
::v-deep.menuOpen .el-menu-item,::v-deep.menuOpen .el-menu-item,::v-deep.menuOpen .el-submenu__title{
  padding-left: 15px!important;
}
::v-deep.menuOpen .subMenu2 .el-submenu__title{
  padding-left: 30px!important;
}
::v-deep.menuStyle2 .is-active,::v-deep.menuStyle2>.el-submenu:hover{
  background: rgba(67, 127, 253, 0.5)!important;
}
::v-deep.style2 .el-menu-item{
  padding: 0 !important;
  .el-submenu__title{
    color: $menuText;
  }
}
.primary-expanded ::v-deep.menuStyle2 .el-menu-item span,
.primary-expanded ::v-deep.menuStyle2 .el-submenu__title span {
  display: inline-block!important;
  visibility: visible!important;
  width: auto!important;
  height: auto!important;
  max-width: 80px;
  opacity: 1;
}

.primary-collapsed {
  .menu-one .menu-item {
    position: relative;
    width: var(--primary-sidebar-width, 54px);
    padding: 0;
    justify-content: center;

    > div {
      position: absolute;
      top: 50%;
      left: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transform: translate(-50%, -50%);
    }

    .menu-icon {
      margin-right: 0 !important;
      margin-left: 0 !important;
    }

    span {
      max-width: 0;
      opacity: 0;
      transform: translateX(-6px);
      pointer-events: none;
    }
  }

  ::v-deep.menuStyle2.el-menu--collapse {
    width: var(--primary-sidebar-width, 54px);
  }

  ::v-deep.menuStyle2 .el-menu-item,
  ::v-deep.menuStyle2 .el-submenu__title {
    width: var(--primary-sidebar-width, 54px);
  }

  ::v-deep.menuStyle2 > .style2 > .el-submenu > .el-submenu__title,
  ::v-deep.menuStyle2 > .style2 > a > .el-menu-item,
  ::v-deep.menuStyle2 > .style2 > a > .el-menu-item > .el-submenu__title {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 !important;
  }

  ::v-deep.menuStyle2 .svg-icon,
  ::v-deep.menuStyle2 .menu-icon,
  ::v-deep.menuStyle2 .sub-el-icon {
    position: absolute;
    left: 50%;
    margin-right: 0 !important;
    margin-left: 0 !important;
    transform: translateX(-50%);
  }

  ::v-deep.menuStyle2 .el-menu-item span,
  ::v-deep.menuStyle2 .el-submenu__title span {
    display: inline-block !important;
    width: auto !important;
    height: auto !important;
    max-width: 0;
    visibility: visible !important;
    opacity: 0;
    transform: translateX(-6px);
  }
}
::v-deep.menuStyle2 .el-submenu .el-submenu__title{
  background: transparent!important;
}
::v-deep.menuStyle2 {
  .el-submenu__icon-arrow{
    margin-top: -4px;
  }

  .el-menu-item span,
  .el-submenu__title span {
    display: inline-block;
    max-width: 80px;
    overflow: hidden;
    opacity: 1;
    transform: translateX(0);
    transition: opacity 0.18s ease, transform 0.24s ease, max-width 0.24s ease;
  }
}

::v-deep.el-menu--vertical > .el-menu--popup{
    overflow-y: hidden;
}

</style>
