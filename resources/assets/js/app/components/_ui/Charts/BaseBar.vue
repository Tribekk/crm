<template>
  <v-chart
    :option="option"
  />
 
</template>

<script>
import { use } from "echarts/core";
import { CanvasRenderer } from "echarts/renderers";
import { BarChart } from "echarts/charts";
import {
  GridComponent,
  TooltipComponent,
  ToolboxComponent,
  LegendComponent,
  DataZoomComponent
} from "echarts/components";
import VChart from "vue-echarts";
import _ from "lodash";

use([
  CanvasRenderer,
  BarChart,
  GridComponent,
  ToolboxComponent,
  DataZoomComponent,
  TooltipComponent,
  LegendComponent
]);

export default {
  name: "BaseBar",
  components: {VChart},
  props:{
    statistic:{
      required: true,
      default: {}
    }
  },
  data() {
    return {
      option: {
        tooltip: {
          trigger: 'axis',
          axisPointer: {
            type: 'line',
            label: {
              backgroundColor: '#6a7985'
            }
          }
        },
        grid: [
          {
            left: 0,
            right: 0,
            bottom: 0,
            top: 0
          }
        ],
        xAxis: {
          type: 'category',
          data: ['1 неделя', '2 неделя', '3 неделя', '4 неделя']
        },
        yAxis: {
          type: 'value'
        },
        series: [
          {
            data: null,
            barMinHeight:'10',
            type: 'bar'
          }
        ],
      },
    }
  },
  methods: {
    getChart() {
      this.$set( this.option.series[0], 'data', _.map(this.statistic, 'sum'))
    }
  },
  created() {
    this.getChart();
  },
  mounted() {
    console.log(this.option.series[0]);
  }
}
</script>

<style scoped>

</style>
