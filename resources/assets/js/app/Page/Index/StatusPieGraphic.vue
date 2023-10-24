<template>
  <div v-if="show" :style="{height:blockHeight}">
    <v-chart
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
//import VChart,{ THEME_KEY } from "vue-echarts";
//import { retrieveTheme, THEME_DARK } from "@app/util/ThemeProvider";
//import { retrieveTheme } from "@app/util/ThemeProvider";

use([
  CanvasRenderer,
  PieChart,
  TitleComponent,
  TooltipComponent,
  LegendComponent
]);

export default {
  name: "StatusPieGraphic",
  components: {
    VChart
  },
  /*provide: {
    [THEME_KEY]: retrieveTheme()
  },*/
  props: {
    statistics: {},
    range:{
      default:'сегодня'
    }
  },
  data() {
    return {
      show: false,
      option: {
        /*title: {
          text: "Статистика за "+ this.range,
          left: "left",
          textStyle:{
            fontSize: '14px',
          }
        },*/
        /*legend: {
          bottom: '0',
          left: 'center',
          orient: 'horizontal',
        },*/
        tooltip: {
          trigger: 'item'
        },
        //backgroundColor:retrieveTheme() === THEME_DARK ? '#393939': '#fafafb',
        series:
          {
            name: 'Статус',
            type: 'pie',
            radius: ['40%', '80%'],
            top: '0',
            avoidLabelOverlap: true,
            center: ['50%', '50%'],
            itemStyle: {
              borderRadius: 5,
              borderWidth: 2
            },
            label: {
              show: false,
              position: 'center'
            },
            emphasis: {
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
  destroyed() {
    window.removeEventListener("resize", this.render);
  },
  created() {
    window.addEventListener("resize", this.render);
    this.option.series.data = this.statistics;
    this.render();
    this.show = true;
  },
  computed: {
    blockHeight() {

      if (window.innerWidth > 768) {
        return '400px';
      }
      if (this.statistics.length < 4){
        return '440px';
      }
      if (this.statistics.length < 8){
        return '480px';
      }
      if (this.statistics.length < 12){
        return '520px';
      }
      if (this.statistics.length < 20){
        return '550px';
      }
      return '400px';
    }
  },
  methods: {
    render() {
      this.show = false;
      if (window.innerWidth > 768) {
        this.option.series.center = ['50%', '50%'];
        /*this.option.legend = {
          top: '10%',
          left: 'left',
          orient: 'vertical',
        };*/
      } else {
        this.option.series.top = '30px';
        this.option.series.center = ['50%', '40%'];
        /*this.option.legend = {
          bottom: '0%',
          left: 'center',
          orient: 'horizontal',
        };*/
      }
      this.$nextTick(() => {
        this.show = true;
      })
    }
  }
};
</script>

<style scoped>

</style>
