<template>
  <div class="dashboard-item box ">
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
  name: "TaskStatusDashboard",
  components: {
    VChart
  },
  computed: {
    ...mapGetters({
      tasks: 'tasks/tasks',
    }),
    newTasks() {
      return this.tasks.filter(task => task.status === TaskStatus.NEW.id)
    },
    executingTasks() {
      return this.tasks.filter(task => task.status === TaskStatus.EXECUTING.id)
    },
    pausedTasks() {
      return this.tasks.filter(task => task.status === TaskStatus.PAUSED.id)
    },
    returnedTasks() {
      return this.tasks.filter(task => task.status === TaskStatus.RETURNED.id)
    },
    finishedTasks() {
      return this.tasks.filter(task => task.status === TaskStatus.FINISHED.id)
    },
    option() {
      return {
        tooltip: {
          trigger: 'item',
          formatter: '{b}: {c} ({d}%)',
        },
        legend: {
          orient: 'horizontal',
          left: 'left',
          bottom: '0',
          data: ['Задача создана', 'В работе', 'На паузе', 'Завершена', 'Возвращена'],
        },
        series: [
          {
            type: 'pie',
            left: 0,
            top: 0,
            bottom: 50,
            width: '100%',
            minSize: '0%',
            maxSize: '100%',
            radius: '90%',
            label: {
              show: false,
            },
            smooth: true,
            data: [
              {value: this.newTasks.length, name: 'Задача создана'},
              {value: this.executingTasks.length, name: 'В работе'},
              {value: this.pausedTasks.length, name: 'На паузе'},
              {value: this.finishedTasks.length, name: 'Завершена'},
              {value: this.returnedTasks.length, name: 'Возвращена'},
            ],
            emphasis: {
              itemStyle: {
                shadowBlur: 10,
                shadowOffsetX: 0,
                shadowColor: 'rgba(0, 0, 0, 0.5)',
              },
            },
          },
        ],
        color: [
          '#73c0de',
          '#91cc75',
          '#adadad',
          '#3ba272',
          '#fc8452',
        ]
      }
    },
  },
}
</script>

