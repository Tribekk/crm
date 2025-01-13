<template>
  <div class="pr-2">
    <div class="col-12 mt-6">
      <b>Задачи аналитиков</b>
    </div>
    <div class="col-12 mt-4" :style="`height: ${height}px;`">
      <v-chart
        class="chart"
        :autoresize="true"
        :option="option"
      />
    </div>
  </div>
</template>
<script>
import {use} from "echarts/core";
import {CanvasRenderer, SVGRenderer} from "echarts/renderers";
import {BarChart, LineChart} from "echarts/charts";
import {GridComponent, LegendComponent, TooltipComponent} from "echarts/components";
import * as echarts from "echarts";

import {numberFilter, priceFilter} from "@app/util/filters";
import _ from "lodash";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import VChart from "vue-echarts";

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
      return this.data.map(item => [item.responsibles_fio, item.count]);
    },
    option() {
      return {
        dataset: [
          {
            dimensions: ['fio', 'count'],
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
        color: ['#384aa5']
      };
    },
  },
  methods: {
    async refresh() {
      this.debounce();
    },
    async getStatistics() {
      this.data = await ApiAnalytics.getExecutingTaskAnalyticsStatistics();
    },
    getRouteLink(query = {}) {
      // const period = PeriodsEnum.from(this.filter.period.type);
      // query = {
      //   ...query,
      //   ...period.getFromAndToDate(this.filter.period.from, this.filter.period.to)
      // };
      // if ((this.filter.managers.selected?.length ?? 0) !== 0) {
      //   query.managers = this.filter.managers.selected.join();
      // }
      // return {name: 'crm-deals', query};
    },
  },
}
</script>

<style scoped lang="scss">
.chart {
  height: 100%;
}
</style>
