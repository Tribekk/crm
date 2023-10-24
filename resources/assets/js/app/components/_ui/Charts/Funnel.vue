<template>
  <v-chart
    :option="option"
  />
</template>

<script>
import { use } from "echarts/core";
import { CanvasRenderer } from "echarts/renderers";
import { FunnelChart  } from "echarts/charts";
import {
  GridComponent,
  TitleComponent,
  TooltipComponent,
  ToolboxComponent,
  LegendComponent,
} from "echarts/components";
import VChart from "vue-echarts";

use([
  FunnelChart,
  TitleComponent,
  GridComponent,
  CanvasRenderer,
  ToolboxComponent,
  TooltipComponent,
  LegendComponent
]);

export default {
  name: "Funnel",
  components: {VChart},
  props:{
    title: {
      required: true,
      type: String,
    },
    label: {
      required: true,
      type: String,
    },
    graph:{
      required: true,
    }
  },
  data() {
    return {
      option: {
        title: {
          text: this.title
        },
        tooltip: {
          trigger: 'item',
          formatter: '{a} <br/>{b} : {c}%'
        },
        series: [
          {
            name: '',
            type: 'funnel',
            left: '10%',
            top: 60,
            bottom: 60,
            width: '80%',
            min: 0,
            max: 100,
            minSize: '  0%',
            maxSize: '100%',
            sort: 'descending',
            gap: 2,
            label: {
              show: true,
              position: 'inside'
            },
            labelLine: {
              length: 10,
              lineStyle: {
                width: 1,
                type: 'solid'
              }
            },
            itemStyle: {
              borderColor: '#fff',
              borderWidth: 1
            },
            emphasis: {
              label: {
                fontSize: 20
              }
            },
            data: [],
          }
        ]
      }
    }
  },
  created() {
    this.option.series[0].data = this.graph;
    this.option.series[0].name = this.label;
  }
}
</script>

<style scoped>

</style>
