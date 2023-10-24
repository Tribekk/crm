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
import { LineChart } from "echarts/charts";
import {
  TooltipComponent
} from "echarts/components";
import VChart from "vue-echarts";
import * as echarts from "echarts";
import { format, parseISO } from "date-fns";
import { ru } from "date-fns/locale";
//import { priceFilter } from "@app/util/filters";

use([
  SVGRenderer,
  LineChart,
  TooltipComponent
]);

export default {
  name: "CreatedBidSumLine",
  components: {
    VChart
  },
  props: {
    items: {},
    range: {
      default: 'сегодня'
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
        grid: {
          top:    0,
          bottom: 0,
          left:   0,
          right:  0,
        },
        tooltip: {
          trigger: 'axis',
        },
        xAxis: {
          type: 'category',
          boundaryGap: false,
          axisLabel: {
            show: false
          },
          axisLine: {
            show: false
          }
        },
        yAxis: {
          type: 'value',
          splitNumber: 1,
          axisLine: {
            show: false
          }
        },
        series:
          {
            name: 'Создано',
            type: 'line',
            symbol: 'none',
            smooth: true,
            top:'0%',
            bottom:'0%',
            itemStyle: {
              color: 'rgb(255, 70, 131)'
            },
            areaStyle: {
              color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                {
                  offset: 0,
                  color: 'rgb(255, 158, 68)'
                },
                {
                  offset: 1,
                  color: 'rgb(255, 70, 131)'
                }
              ])
            },
            data: []
          }

      }
    };
  },
  created() {
    this.setData()
  },
  mounted() {
  },
  computed: {},
  methods: {
    setData() {
      this.show = false;
      this.option.xAxis.data = Object.values(this.items).map(item => format(parseISO(item.date), 'd MMM yyyy', {locale: ru}));
      //this.option.series.data = Object.values(this.items).map(item => priceFilter(item.sum));
      this.option.series.data = Object.values(this.items).map(item => item.sum);
      this.show = true;
    }
  },
  watch: {
    items: {
      deep: true,
      handler() {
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
