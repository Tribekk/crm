<template>
  <div class="pr-2">
    <div class="col-12 mt-6">
      <b>Задачи аналитиков</b>
    </div>
    <div :style="`height: ${height}px;`" class="col-12 mt-4">
      <v-chart
        :autoresize="true"
        :option="option"
        @click="onClick"
        class="chart"
      />
    </div>
  </div>
</template>
<script>
import * as echarts from "echarts";
import {use} from "echarts/core";
import {CanvasRenderer, SVGRenderer} from "echarts/renderers";
import {BarChart, LineChart} from "echarts/charts";
import {GridComponent, LegendComponent, TooltipComponent} from "echarts/components";

import {numberFilter, priceFilter} from "@/js/api/filters/filters";
import _ from "lodash";
import ApiWidgets from "@/js/api/Analytics/Widgets";
import VChart from "vue-echarts";
import {TaskStatus} from "@/js/api/Enums/EnumList";

use([
  SVGRenderer,
  LineChart,
  TooltipComponent,
  GridComponent,
  LegendComponent,
  CanvasRenderer,
  BarChart,
]);

export default {
  name: "StatisticsTaskAnalytics",
  components: {
    VChart
  },
  filters: {
    priceFilter,
    numberFilter
  },
  props: {
    filter: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      data: [],
      debounce: _.debounce(this.getStatistics, 300, {trailing: true}),
    }
  },
  mounted() {
    this.debounce();
  },
  computed: {
    height() {
      return this.data.length * 40 + 70;
    },
    source() {
      return this.data.map(item => [item.responsibles_fio, item.count, item.responsible_id]);
    },
    option() {
      return {
        dataset: [
          {
            dimensions: ['fio', 'count', 'responsible_id'],
            source: this.source,
          },
          {
            transform: {
              type: 'sort',
              config: {dimension: 'count', order: 'asc'}
            }
          }
        ],
        grid: {
          top: 0,
          left: 0,
          containLabel: false
        },
        xAxis: {
          minInterval: 1,
          show: false,
        },
        yAxis: {
          type: 'category',
          show: false
        },
        series: {
          type: 'bar',
          encode: {x: 'count', y: 'fio'},
          datasetIndex: 1,
          label: {
            show: true,
            formatter: '{@fio}: {@count}',
            align: 'left',
            position: 'insideLeft'
          },
          barWidth: 30,
        },
        color: ['#E5E7EB']
      };
    },
  },
  methods: {
    onClick(value) {
      this.$router.push({
        name: 'tasks', query: {
          responsible: value.data[2],
          statuses: `${TaskStatus.EXECUTING.id}`,
        }
      })
    },
    async refresh() {
      this.debounce();
    },
    async getStatistics() {
      this.data = await ApiWidgets.getExecutingTaskAnalyticsStatistics();
      console.log(this.data)
    },
  },
}
</script>

<style lang="scss" scoped>
.chart {
  height: 100%;
}
</style>
