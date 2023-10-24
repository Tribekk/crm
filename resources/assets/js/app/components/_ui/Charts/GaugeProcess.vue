<template>
  <div v-if="show">
    <v-chart
      class="chart"
      :autoresize="autoresize"
      :option="option"
      
      style="height: 70px; width: 70px"
    />
  </div>

</template>

<script>
import { use } from "echarts/core";
import { CanvasRenderer } from "echarts/renderers";
import { GaugeChart } from "echarts/charts";
import {
  TooltipComponent
} from "echarts/components";

import VChart from "vue-echarts";

use([
  CanvasRenderer,
  GaugeChart,
  TooltipComponent,
]);

export default {
  name: "GaugeProcess",
  components: {VChart},
  props: {
    percent:{
      required: false,
      default:0
    }
  },
  data() {
    return {
      show: false,
      autoresize: true,
      initOptions: {
        height: '100px',
        renderer: 'svg'
      },
      option: {
        series: 
          {
            type: 'gauge',
            startAngle: 90,
            endAngle: -290,
            pointer: {
              show: false
            },
            progress: {
              show: true,
              overlap: false,
              roundCap: true,
              clip: false,
              itemStyle: {
                borderWidth: 1,
                borderColor: '#464646'
              }
            },
            axisLine: {
              lineStyle: {
                width: 5
              }
            },
            splitLine: {
              show: false,

            },
            axisTick: {
              show: false
            },
            axisLabel: {
              show: false,
            },
            data: [
              {
                value: 0,
                detail: {
                  valueAnimation: true,
                  offsetCenter: ['0%', '0%']
                }
              }
            ],

            detail: {
              fontSize: 12,
              color: 'auto',
              formatter: '{value}%'
            }
          }
        ,
      },
    }
  },
  mounted() {
    this.option.series.data[0].value = this.percent
    this.show = true;
  }
}
</script>

<style scoped>

</style>
