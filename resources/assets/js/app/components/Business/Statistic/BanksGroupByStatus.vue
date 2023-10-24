<template>
  <div v-if="show" :style="'height:' + charHeight">
    <v-chart
      :option="option"
    />
  </div>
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
import { getBankName } from "@/js/api/Enums/BankSlugEnum";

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
  name: "BanksGroupByStatus",
  components: {VChart},
  props: {
    statistic: {
      required: false,
      default: []
    }
  },
  data() {
    return {
      show: false,
      charHeight: '500px',
      option: {

        tooltip: {
          trigger: 'axis',
          axisPointer: {
            type: 'shadow'
          }
        },
        legend: {
          data: []
        },
        grid: {
          left: 100
        },
        xAxis: {
          type: 'value',
          name: 'Кол-во',
          axisLabel: -{
            formatter: '{value}'
          }
        },
        yAxis: {
          type: 'category',
          inverse: true,
          data: ['Созданы', 'Одобрены', 'Выданы'],
          axisLabel: {
            margin: 20,
          }
        },
        series: []
      },
    }
  },
  created() {
    this.render()
  },
  methods: {
    getBankName,
    render(){
      if (!this.statistic){
        return;
      }
      this.show = false;
      this.option.legend.data = [];
      this.option.series = [];
      Object.keys(this.statistic)
        .forEach(bankSlug => {
          this.option.legend.data.push(this.getBankName(bankSlug))
          this.option.series.push(
            {
              name: this.getBankName(bankSlug),
              type: 'bar',
              barMinWidth:20,
              barMinHeight:50,
              data: [
                this.statistic[bankSlug].released,
                this.statistic[bankSlug].approval,
                this.statistic[bankSlug].created,
              ],
              label: {
                show: true
              },
            }
          )
        })
      console.log(Object.keys(this.statistic).length);
      let height = Object.keys(this.statistic).length * 110;
      this.charHeight = height + 'px'
      this.show = true;
    }
  },
  /*myChart.on('updateAxisPointer', function (event) {
    const xAxisInfo = event.axesInfo[0];
    if (xAxisInfo) {
      const dimension = xAxisInfo.value + 1;
      myChart.setOption({
        series: {
          id: 'pie',
          label: {
            formatter: '{b}: {@[' + dimension + ']} ({d}%)'
          },
          encode: {
            value: dimension,
            tooltip: dimension
          }
        }
      });
    }
  });*/
  watch: {
    statistic: {
      deep: true,
      handler() {
        this.show = false;
        setTimeout(() => {
          this.render()
        }, 300)
      }
    }
  }
}
</script>

<style scoped>

</style>
