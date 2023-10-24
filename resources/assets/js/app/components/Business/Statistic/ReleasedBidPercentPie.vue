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
  name: "ReleasedBidPercentPie",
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
          top: 0,
          bottom: 0,
          left: 0,
          right: 0,
        },
        tooltip: {
          trigger: 'item'
        },
        series:
          {
            name: 'Создано',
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
    this.setData()
  },
  computed: {},
  methods: {
    setData() {
      this.show = false;
      this.option.series.data =[
        {value: this.items.released, name: 'Выдано'},
        {value: this.items.work, name: 'В работе'},
        {value: this.items.declined, name: 'Отказ'},
      ]
      this.show = true;
    }
  },
  watch: {
    items: {
      deep: true,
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
  width: 100%;
}
</style>
