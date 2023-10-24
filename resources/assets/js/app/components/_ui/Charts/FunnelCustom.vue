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
import { FunnelChart } from "echarts/charts";
import {
  GridComponent,
  TitleComponent,
  TooltipComponent,
  ToolboxComponent,
  LegendComponent,
} from "echarts/components";
import VChart from "vue-echarts";
import { priceFilter, priceStringFilter } from "@app/util/filters";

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
  name: "FunnelCustom",
  components: {VChart},
  props: {
    title: {
      required: false,
      type: String,
      default: ''
    },
    legend: {
      required: false,
    },
    data: {
      required: true,
    },
    formattedSum: {
      required: false,
    },
  },
  data() {
    return {
      show: false,
      option: {
        title: {
          text: this.title
        },
        /*tooltip: {
          trigger: 'item',
          formatter: '{a} <br/>{b} : {c}'
        },*/
        tooltip: {
          trigger: 'item',
          formatter: (params) => {
            let sum = this.formattedSum ? this.priceFilter(params.value) : params.value;
            return params.name + '<br>' + params.seriesName + ' <b>' + sum + '</b>';
          },
        },
        legend: {
          data: [],
          bottom: '0',
          left: 'center',
          orient: 'horizontal',
        },
        series: [
          {
            name: 'Ожидалось',
            type: 'funnel',
            left: '10%',
            width: '80%',
            minSize: '20%',
            maxSize: '100%',
            label: {
              show: false
            },
            itemStyle: {
              opacity: 0.5
            },
            data: []
          },
          {
            name: 'Актуально',
            type: 'funnel',
            left: '10%',
            width: '80%',
            minSize: '20%',
            maxSize: '100%',
            label: {
              position: 'inside',
              formatter: (params) => {
                return this.formattedSum ? this.priceStringFilter(params.value) : params.value;
              },
              shadowBlur:0
            },
            itemStyle: {
              opacity: 0.8,
              borderColor: '#fff',
              borderWidth: 2,
            },
            data: [],
            // Ensure outer shape will not be over inner shape when hover.
            z: 100
          }
        ]
      }
    }
  },
  created() {
    this.setData()
  },
  methods: {
    priceFilter,
    priceStringFilter,
    setData() {
      this.show = false;
      this.option.series[0].data = this.data.expectedData;
      this.option.series[1].data = this.data.actualData;
      this.option.legend.data = this.legend;
      this.show = true;
    }
  },
  watch: {
    data: {
      deep: true,
      handler() {
        this.show = false;
        setTimeout(() => {
          this.setData()
        }, 300)
      }
    }
  }
}
</script>

<style scoped>

</style>
