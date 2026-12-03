<template>
  <div class="dashboard-container">
    <!-- 统计卡片 -->
    <el-row :gutter="10" class="summary-cards">
      <el-col :xs="24" :sm="12" :md="6" :lg="4" v-for="item in stats" :key="item.label">
        <el-card shadow="hover" class="stats-card">
          <div class="card-header">
            <span class="card-title">{{ item.label }}</span>
          </div>
          
          <div class="card-body-row">
            <div class="card-value">{{ item.value }}</div>
            
            <div class="card-action" v-if="item.url">
              <el-link type="primary" :underline="false" @click="handleJump(item.url)">
                前往 <i class="el-icon-arrow-right"></i>
              </el-link>
            </div>
          </div>
        </el-card>
      </el-col>
    </el-row>
    <!-- 图表 -->
    <el-card class="chart-card" v-if="![1, 2].includes(userInfo.identity_type)">
       <div class="chart-header vk-flex center space-between">
        <span class="chart-title">注册用户数据</span>
        <el-radio-group v-model="memberEchartRange" @change="memberEchartInit" size="small">
          <el-radio-button label="1">近7天</el-radio-button>
          <el-radio-button label="2">近30天</el-radio-button>
          <el-radio-button label="3">本月</el-radio-button>
        </el-radio-group>
      </div>
      <div ref="chart" style="height: 400px;"></div>
    </el-card>


    <!-- 公告通知 -->
    <!-- <el-card style="margin-top: 20px;">
      <div slot="header"><strong>系统公告</strong></div>
      <el-alert
        v-for="(notice, index) in notices"
        :key="index"
        :title="notice"
        type="info"
        show-icon
        closable
        style="margin-bottom: 10px;"
      />
    </el-card> -->
  </div>
</template>

<script>
import * as echarts from 'echarts'
import { dashboardInit, memberEchart } from "@/api/common";
import { mapState } from "vuex"

export default {
  name: 'Dashboard',
  computed: {
    ...mapState('user', ["userInfo"]),
  },
  data() {
    return {
      stats: [],
      recentOrders: [],
      newUsers: [],
      notices: [
        '服务器将在今晚11点重启维护。',
        '本周订单同比增长 12%。',
        '请尽快审核新商户入驻信息。'
      ],
      memberEchartRange: 1
    }
  },
  mounted() {
    const that = this
    dashboardInit().then(res=>{
      const { stats } = res.data
      that.stats = stats
      // that.initChart(order_echarts)
    })
    this.memberEchartInit()
  },
  methods: {
    memberEchartInit(){
      memberEchart({
        range: this.memberEchartRange
      }).then(res=>{
        this.initChart(res.data)
      }) 
    },
    handleJump(url) {
      if (!url) return;
      
      // 判断是否是外部链接 (以 http 开头)
      if (url.startsWith('http')) {
        window.open(url, '_blank');
      } else {
        // 内部路由跳转 (假设使用 vue-router)
        this.$router.push(url);
      }
    },
    initChart(data) {
      const chartDom = this.$refs.chart
      const myChart = echarts.init(chartDom)
      const option = {
       
        tooltip: {
          trigger: 'axis'
        },
        xAxis: {
          type: 'category',
          data: data.xAxis
        },
        yAxis: [
          {
            type: 'value',
            minInterval: 1, 
            splitNumber: 5
          }
        ],
        series: [
          {
            name: '注册用户数',
            type: 'line',
            smooth: true,
            symbol: 'circle',
            areaStyle: {},
            data: data.count
          },
        ]
      }
      myChart.setOption(option)
    }
  }
}
</script>

<style scoped lang="scss">
.dashboard-container {
  padding: 10px; // 手机端缩减边距
  
  @media (min-width: 768px) {
    padding: 20px; // 电脑端恢复 20px
  }
}

.summary-cards {
  .el-col {
    margin-bottom: 15px; // 手机端纵向排列时增加间距
  }
}

.stats-card {
  border-radius: 8px;
  
  .card-header {
    margin-bottom: 8px;
    .card-title {
      font-size: 13px;
      color: #909399;
    }
  }

  .card-body-row {
    display: flex;
    align-items: baseline; // 让文字底部对齐，视觉更统一
    justify-content: space-between; // 一个靠左，一个靠右
  }

  .card-value {
    font-size: 24px;
    font-weight: bold;
    color: #303133;
    /* 缩减手机端的数字大小，防止撑破一行 */
    @media (max-width: 768px) {
      font-size: 20px;
    }
  }

  .card-action {
    .el-link {
      font-size: 12px;
      padding-bottom: 2px; // 微调对齐位置
      
      i {
        font-size: 12px;
        margin-left: -2px;
      }
    }
  }
}

// 修正图表容器在手机端的展示
.chart-card {
  margin-top: 10px;
  
  .chart-header {
    flex-wrap: wrap; // 手机端标题和按钮自动换行
    gap: 10px;
  }
}
.chart-card {
  margin-top: 20px;
  .chart-header{

  }
  .chart-title {
    font-size: 16px;
    font-weight: bold;
  }
}
</style>