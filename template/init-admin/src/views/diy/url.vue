<template>
  <div class="app-container">
    <el-tabs v-model="activeName">
      <el-tab-pane label="基础功能" name="basic">
        <el-tag @click="choose('/pages/tabBar/index')">商城首页</el-tag>
        <el-tag @click="choose('/pages/tabBar/member')">会员中心</el-tag>
        <el-tag @click="choose('/pages/tabBar/category')">分类商品</el-tag>
        <el-tag @click="choose('/pages/product/lists')">商品列表</el-tag>
        <el-tag @click="choose('/pages/tabBar/cart')">购物车</el-tag>
      
      </el-tab-pane>
      <el-tab-pane label="商品分类" name="product_category">商品分类</el-tab-pane>
      <el-tab-pane label="商品分组" name="product_group">商品分组</el-tab-pane>
      <el-tab-pane label="商城商品" name="product">商城商品</el-tab-pane>
    </el-tabs>
  </div>
</template>

<script>

export default {
  data() {
    return {
      activeName: 'basic'
    };
  },
  methods:{
    choose(path){
      console.log(path)
    }
  }
};
</script>
<style lang="scss">
</style>