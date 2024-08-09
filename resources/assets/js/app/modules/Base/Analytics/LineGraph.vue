<template>
  <div v-if="show">
    <v-chart
      class="chart"
      :autoresize="autoresize"
      :option="optionConfig"
      :initOptions="initOptions"
    />
  </div>
</template>

<script>
import { use } from "echarts/core";
import { SVGRenderer } from "echarts/renderers";
import { LineChart } from "echarts/charts";
import VChart from "vue-echarts";
import * as echarts from "echarts";
import { TooltipComponent } from "echarts/components";
import { format, parseISO } from "date-fns";
import { ru } from "date-fns/locale";

use([
  SVGRenderer,
  LineChart,
  TooltipComponent
]);

export default {
  name: "LineGraph",
  components: {
    VChart
  },
  props: {
    groupType: {},
    hideWeekend: {
      default: false
    },
    weekendDays: [],
    items: {
      default: []
    },
    previousItems: {
      default: null
    },
    itemsKey: {
      default: null
    },
    dateKey: {
      default: null
    },
    range: {
      default: 'сегодня'
    },
    fullSize: {
      default: false
    },
    height: {
      default: '100px'
    },
    currentPeriod: {
      default: null
    },
    previousPeriod: {
      default: null
    },
    graphType: {
      default: 'line'
    },
  },
  data() {
    return {
      show: false,
      autoresize: true,
      initOptions: {
        height: this.height,
        renderer: 'svg'
      },
      fullSizeOption: {
        tooltip: {
          trigger: 'axis',
          axisPointer: {
            type: 'cross',
            label: {
              backgroundColor: '#6a7985'
            }
          }
        },

        toolbox: {
          feature: {
            saveAsImage: {}
          }
        },
        grid: {
          top: '2%',
          left: 0,
          right: 0,
          bottom: '3%',
          containLabel: true
        },
        xAxis: [
          {
            type: 'category',
            boundaryGap: false,
            data: []
          }
        ],
        yAxis: [
          {
            type: 'value',
            splitNumber: 1,
            show: true,
          }
        ],
        series: [
          {
            name: 'Значения',
            type: 'line',
            symbol: 'none',
            smooth: true,
            lineStyle: {
              width: 0
            },
            showSymbol: false,
            areaStyle: {
              opacity: 0.8,
              color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                {
                  offset: 0,
                  color: 'rgb(255, 207, 15)'
                },
                {
                  offset: 1,
                  color: 'rgba(255, 207, 15, 0.1)'
                }
              ])
            },
            emphasis: {
              focus: 'series'
            },
            data: []
          },
        ]
      },

      option: {
        grid: {
          top: 0,
          bottom: 0,
          left: 0,
          right: 0,
        },
        xAxis: [
          {
            type: 'category',
            boundaryGap: false,
            show: false,
            axisLine: {
              show: false
            }
          }
        ],
        yAxis: {
          type: 'value',
          show: false,
          splitNumber: 1,
        },
        series: [
          {
            name: 'Значения',
            type: 'line',
            symbol: 'none',
            smooth: true,
            top: '0%',
            bottom: '0%',
            lineStyle: {
              width: 0
            },
            itemStyle: {
              color: 'rgb(255, 207, 15)'
            },
            showSymbol: false,
            areaStyle: {
              opacity: 0.8,
              color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                {
                  offset: 0,
                  color: 'rgb(255, 207, 15)'
                },
                {
                  offset: 1,
                  color: 'rgba(255, 207, 15, 0.9)'
                }
              ])
            },
            emphasis: {
              focus: 'series'
            },
            data: []
          },
        ]
      },
    };
  },
  created() {
    this.initOptions.height = this.height

    this.setData()
  },
  mounted() {
  },
  computed: {
    optionConfig() {
      if (this.fullSize) {
        return this.fullSizeOption
      }
      return this.option
    }
  },
  methods: {
    setData() {
      this.show = false;

      if (this.fullSize) {
        if (this.$isMobile) {
          this.fullSizeOption.yAxis[0].show = false
        }
        
        if (this.itemsKey) {
          this.fullSizeOption.series[0].data = this.items.map(item => item[this.itemsKey]);
        } else {
          this.fullSizeOption.series[0].data = this.items;
        }
        let currentPeriodName = 'Предыдущий период'
        if (this.previousPeriod) {
          currentPeriodName = format(parseISO(this.currentPeriod.dateFrom), 'd MMM yyyy', {locale: ru}) + ' - ' + format(parseISO(this.currentPeriod.dateTo), 'd MMM yyyy', {locale: ru})
        }
        this.fullSizeOption.series[0].name = currentPeriodName;
        if (this.dateKey) {
          this.fullSizeOption.xAxis[0].data = this.items.map(item => {
            return format(parseISO(item[this.dateKey]), 'd MMM yyyy', {locale: ru})
          });
        }
      } else {

        if (this.itemsKey) {
          this.option.series[0].data = this.items.map(item => item[this.itemsKey]);
        } else {
          this.option.series[0].data = this.items;
        }
      }

      if (this.fullSize && this.previousItems) {
        let name = 'Предыдущий период'
        if (this.previousPeriod) {
          name = format(parseISO(this.previousPeriod.dateFrom), 'd MMM yyyy', {locale: ru}) + ' - ' + format(parseISO(this.previousPeriod.dateTo), 'd MMM yyyy', {locale: ru})
        }
        let line = {
          name: name,
          type: 'line',
          symbol: 'none',
          smooth: true,
          lineStyle: {
            width: 0
          },
          showSymbol: false,
          areaStyle: {
            opacity: 0.8,
            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
              {
                offset: 0,
                color: 'rgba(15,163,255, 0.7)'
              },
              {
                offset: 1,
                color: 'rgba(15,163,255, 0.5)'
              }
            ])
          },
          emphasis: {
            focus: 'series'
          },
          data: []
        }


        if (this.itemsKey) {
          line.data = this.previousItems.map(item => item[this.itemsKey]);
        } else {
          line.data = this.previousItems;
        }

        this.fullSizeOption.series.unshift(line);
      }

      this.show = true;
    },

  },
  watch: {
    items: {
      deep: true,
      handler() {
        setTimeout(() => {
          this.setData()
        }, 300)
      }
    },
    hideWeekend: {
      handler() {
        this.show = false;
        setTimeout(() => {
          this.setData()
        }, 300)
      }
    }
  }
};
</script>

<style scoped>
.chart {
  height: 100%;
}
</style>
