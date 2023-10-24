<template>
  <div v-if="show">
    <v-chart
      class="chart"
      :autoresize="autoresize"
      :option="option"
      :initOptions="initOptions"
    />
  </div>
</template>

<script>
import { use } from "echarts/core";
import { SVGRenderer } from "echarts/renderers";
import { PieChart } from "echarts/charts";
import {
  TooltipComponent
} from "echarts/components";
import VChart from "vue-echarts";

use([
  SVGRenderer,
  PieChart,
  TooltipComponent
]);

export default {
  name: "BidSumPercentPie",
  components: {
    VChart
  },
  props: {
    statistics: {},
    range: {
      default: 'сегодня'
    },
    height: {
      default: '100px'
    }
  },
  data() {
    return {
      show: false,
      autoresize: true,
      initOptions: {
        height: this.height,
        renderer: 'svg'
      },
      option: {
        grid: {
          top: 0,
          bottom: 0,
          left: 0,
          right: 0,
        },
        
        series:
          {
            name: 'Сумма',
            type: 'pie',
            radius: ['90%', '75%'],
            avoidLabelOverlap: false,
            center: ['50%', '50%'],
            itemStyle: {
              borderCap: "round",
              shadowBlur: 1,
              borderRadius: 5,
            },
            emphasis: {
              scale: true,
              scaleSize: -5,
              label: {
                show: true,
                fontSize: '15',
                fontWeight: 'bold'
              }
            },
            label: {
              show: false,
              position: 'center'
            },
            data: []
          }

      }
    };
  },
  created() {
    this.option.series.data = [
      {value: 43, name: 'До 1млн.'},
      {value: 26, name: 'От 1 до 3 млн.'},
      {value: 12, name: 'От 3 до 10 млн.'},
      {value: 7, name: '10+ млн.'},
    ];
    this.show = true;
  },
  mounted() {
  },
  computed: {},
  methods: {}
};
</script>

<style scoped>

</style>
