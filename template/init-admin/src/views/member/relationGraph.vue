<template>
  <div class="container">
    <el-form inline class="query-form" :inline="true">
      <el-form-item label="会员ID：">
        <el-input size="small" v-model="memberId"></el-input>
      </el-form-item>
      <el-form-item>
        <el-button size="small" icon="el-icon-search" type="primary" @click='search()'>搜索</el-button>
      </el-form-item>
    </el-form>
    <div class="chart-container">
      <div ref="chartRef" class="chart"></div>
    </div>
  </div>
</template>

<script>
import * as echarts from 'echarts';
import { relationGraph } from "@/api/member";

export default {
  name: 'MemberDendrogram',
  data() {
    return {
      memberId: null,
      chart: null
    }
  },
  mounted() {
    this.memberId = this.$route.query.id;
    this.initChart();
    window.addEventListener('resize', this.resizeChart);
  },
  beforeDestroy() {
    window.removeEventListener('resize', this.resizeChart);
    if (this.chart) {
      this.chart.dispose();
    }
  },
  methods: {
    search() {
      if (this.chart) {
        this.chart.dispose();
      }
      this.initChart();
    },
    resizeChart() {
      if (this.chart) {
        this.chart.resize();
      }
    },
    async initChart() {
      if (!this.memberId) return;
      
      await this.$nextTick();
      
      const container = this.$refs.chartRef;
      if (container.offsetWidth === 0 || container.offsetHeight === 0) {
        console.error('图表容器尺寸为0');
        return;
      }

      this.chart = echarts.init(container);
      
      try {
        const response = await relationGraph(this.memberId);
        const memberData = response.data;

        const formattedData = this.formatTreeNode(memberData);
        this.setChartOption(formattedData);
      } catch (error) {
        console.error('Error loading member data:', error);
      }
    },
    formatTreeNode(node) {
     node.value = node.nickname;

      const levelName = node.level ? node.level.name : '';

      node.label = {
        position: 'inside',
        verticalAlign: 'middle',
        align: 'center',
        rich: {
          avatar: {
            backgroundColor: {
              image: node.avatar || '' // Handle missing avatar
            },
            width: 30,
            height: 30,
            borderRadius: 15,
            align: 'center',
            display: 'inline-block'
          },
          name: {
            fontSize: 12,
            color: '#333',
            align: 'center',
            width: '100%',
            display: 'block',
            padding: [3, 0, 0, 0]
          },
          info: {
            fontSize: 10,
            color: '#666',
            align: 'center',
            width: '100%',
            display: 'block',
            padding: [1, 0, 0, 0]
          },
          // Added new style for name-id combination
          nameId: {
            fontSize: 12,
            color: '#333',
            align: 'center',
            width: '100%',
            display: 'block',
            padding: [3, 0, 0, 0]
          }
        },
        formatter: () => {
          return [
            '{avatar|}',
            // Combined name and ID in one line using nameId style
            `{nameId|${node.nickname || '未命名'} (ID: ${node.id})}`,
            `{info|等级: ${levelName}}`
          ].join('\n');
        }
      };

      // Recursively format children if they exist
      if (node.children && node.children.length) {
        node.children = node.children.map(child => this.formatTreeNode(child));
      }
      return node;
    },
    setChartOption(data) {
      const option = {
        tooltip: {
          trigger: 'item',
          triggerOn: 'mousemove',
          formatter: (params) => {
            const node = params.data;
            const levelName = node.level ? node.level.name : '未知等级';
            return `
              <div style="text-align:center">
                <div>ID: ${node.id}</div>
                <div><strong>${node.realname || node.nickname || '未命名'}</strong></div>
                <div>手机号: ${node.mobile}</div>
                <div>等级: ${levelName}</div>
              </div>
            `;
          }
        },
        series: [
          {
            type: 'tree',
            orient: 'vertical',
            data: [data],
            top: '10%',
            left: '15%',
            bottom: '20%',
            right: '15%',
            symbol: 'none',
            symbolSize: 0,
            label: {
              position: 'inside',
              verticalAlign: 'middle',
              align: 'center',
              fontSize: 12,
              distance: 5
            },
            leaves: {
              label: {
                position: 'inside',
                verticalAlign: 'middle',
                align: 'center'
              },
              itemStyle: {
                color: '#91c7ae'
              }
            },
            expandAndCollapse: true,
            initialTreeDepth: 2,
            animationDuration: 550,
            animationDurationUpdate: 750,
            itemStyle: {
              borderColor: '#c23531',
              borderWidth: 1
            },
            lineStyle: {
              width: 1.5
            },
            roam: true,
            scaleLimit: {
              min: 0.3,
              max: 3
            },
            emphasis: {
              focus: 'descendant'
            }
          }
        ]
      };

      this.chart.setOption(option);
    }
  }
};
</script>

<style scoped>
.container {
  display: flex;
  flex-direction: column;
  height: 100vh;
  width: 100%;
}

.query-form {
  padding: 10px;
  background: #fff;
  margin-bottom: 0;
}

.chart-container {
  flex: 1;
  position: relative;
  width: 100%;
  background: #fff;
}

.chart {
  position: absolute;
  width: 100%;
  height: 100%;
}
</style>