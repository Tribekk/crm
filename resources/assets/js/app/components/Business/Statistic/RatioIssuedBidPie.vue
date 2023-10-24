<template>
  <div v-if="show" style="height: 320px;">
    <v-chart
      :autoresize="true"
      :option="option"
    />
  </div>
</template>

<script>
import { use } from "echarts/core";
import { CanvasRenderer } from "echarts/renderers";
import { PieChart } from "echarts/charts";
import {
  TitleComponent,
  TooltipComponent,
  LegendComponent
} from "echarts/components";
import VChart from "vue-echarts";

use([
  CanvasRenderer,
  PieChart,
  TitleComponent,
  TooltipComponent,
  LegendComponent
]);

export default {
  name: "RatioIssuedBidPie",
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
      option: {
        tooltip: {
          trigger: 'item'
        },
        legend: {
          bottom: '0%',
          left: '10%',
          orient: 'vertical',
          icon: 'circle',
        },
        series:
          {
            name: 'Выдачи',
            type: 'pie',
            radius: ['60%', '50%'],
            top: '0',
            avoidLabelOverlap: false,
            center: ['50%', '40%'],
            itemStyle: {
              borderRadius: 5,
              borderWidth: 2
            },
            label: {
              show: true,
              position: 'outside',
              fontWeight: 'bold',
              fontSize: '16px',
              formatter: '{d}%'
            },
            emphasis: {
              scale: true,
              scaleSize: -5,
              label: {
                show: true,
                fontSize: '1rem',
                fontWeight: 'bold'
              }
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
        {value: this.items.excess, name: 'С превышением'},
        {value: this.items.downgrade, name: 'С понижением'},
        {value: this.items.basic, name: 'Базовая ставка'},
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

</style>
