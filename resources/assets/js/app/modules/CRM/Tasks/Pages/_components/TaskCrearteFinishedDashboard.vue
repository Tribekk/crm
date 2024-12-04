<template>
  <div class="dashboard-item box">
    <v-chart
      :autoresize="true"
      :option="option"
    />
  </div>
</template>
<script>
import {use} from "echarts/core";
import {CanvasRenderer, SVGRenderer} from "echarts/renderers";
import {BarChart, LineChart} from "echarts/charts";
import {GridComponent, LegendComponent, TooltipComponent} from "echarts/components";
import VChart from "vue-echarts";
import * as echarts from "echarts";

import {mapGetters} from "vuex";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import moment from "moment/moment";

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
  name: "TaskCreateFinishedDashboard",
  components: {
    VChart
  },
  data() {
    return {
      days: [
        moment().subtract(6, 'days'),
        moment().subtract(5, 'days'),
        moment().subtract(4, 'days'),
        moment().subtract(3, 'days'),
        moment().subtract(2, 'days'),
        moment().subtract(1, 'days'),
        moment()
      ]
    };
  },
  computed: {
    ...mapGetters({
      tasks: 'tasks/tasks',
    }),
    newTasks() {
      return this.tasks.filter(task => task.status === TaskStatus.NEW.id)
    },
    finishedTasks() {
      return this.tasks.filter(task => task.status === TaskStatus.FINISHED.id)
    },
    option() {
      return {
        tooltip: {
          trigger: 'axis'
        },
        legend: {
          orient: 'horizontal',
          left: 'left',
          bottom: '0',
          data: ['Создано задач', 'Завершено задач'],
        },
        xAxis: {
          type: 'category',
          boundaryGap: false,
          data: this.days.map(day => day.format('D.M'))
        },
        yAxis: {
          type: 'value'
        },
        series: [
          {
            name: 'Создано задач',
            type: 'line',
            stack: 'Total',
            data: this.days.map(day => {
              return this.newTasks.filter(task => moment(task.createdDate).format('D.M.Y') === day.format('D.M.Y')).length
            }),
          },
          {
            name: 'Завершено задач',
            type: 'line',
            stack: 'Total',
            data: this.days.map(day => {
              return this.finishedTasks.filter(task => moment(task.finishDate).format('D.M.Y') === day.format('D.M.Y')).length
            }),
          },
        ],
        color: [
          '#73c0de',
          '#3ba272',
        ]
      }
    },
  },
}
</script>

