<template>
  <div v-if="show" class="mt-2">
    <div class="calendar-title">
      Активность за {{ month }} мес.
    </div>
    <v-chart
      class="calendar-actions"
      :option="option"
    />
  </div>
</template>

<script>
import { use } from "echarts/core";
import { CanvasRenderer } from "echarts/renderers";
import { HeatmapChart } from "echarts/charts";
import {
  TitleComponent,
  TooltipComponent,
  VisualMapComponent,
  CalendarComponent
} from "echarts/components";
//import VChart, { THEME_KEY } from "vue-echarts";
import VChart from "vue-echarts";
import { format, subMonths } from "date-fns";
import ApiAdminStatisticsService from "@/js/api/StatisticsService";
//import { retrieveTheme, THEME_DARK } from "@app/util/ThemeProvider";
//import { retrieveTheme } from "@app/util/ThemeProvider";

use([
  CanvasRenderer,
  TitleComponent,
  TooltipComponent,
  VisualMapComponent,
  CalendarComponent,
  HeatmapChart
]);

export default {
  name: "AgentCalendarActionsGraphic",
  components: {
    VChart
  },
  props: {
    userId: {},
    month: {
      type: Number,
      default:6,
    },
  },
  provide: {
    /*[THEME_KEY]: retrieveTheme()*/
  },
  data() {
    return {
      show: false,
      option: {
        //backgroundColor:retrieveTheme() === THEME_DARK ? '#3d3d3d': '#eff0f1',
        tooltip: {
          trigger: 'item'
        },
        calendar: {
          top: 60,
          left: 'center',
          range: ['2021-01-01', '2021-06-30'],
          orient: 'horizontal',
          cellSize: [30, 30],
          itemStyle: {
            borderWidth: 0.5,
            color: 'rgba(221,185,38,0.07)'
          },
          yearLabel: {
            show: false
          },
          dayLabel: {
            show: false
          },
          monthLabel: {
            nameMap: 'en',
          },
          splitLine: {
            show: true,
            lineStyle: {
              color: '#868686',
              width: 1,
              type: 'solid'
            }
          },
        },
        visualMap: {
          min: 0,
          max: 50,
          top: 0,
          type: 'piecewise',
          orient: 'horizontal',
          left: 'center',
          inRange: {
            color: ['rgba(255,207,17,0.2)', 'rgba(255,207,17,0.5)', '#ffcf11', '#F2AF29', '#c48e22'] //From smaller to bigger value ->
          }
        },
        series: [
          {
            name: 'Подано',
            type: 'heatmap',
            coordinateSystem: 'calendar',

            data: []
          },
        ]
      }
    };
  },
  destroyed() {
    window.removeEventListener("resize", this.render);
  },
  async created() {
    await this.loadCalendarStatistic();
    window.addEventListener("resize", this.render);
    this.option.calendar.range = [
      format(subMonths(new Date(), this.month), 'yyyy-MM-dd'),
      format(new Date(), 'yyyy-MM-dd'),
    ];
    this.option.series[0].data = this.statistics;
    this.$nextTick(() => {
      this.render();
    })
  },
  methods: {
    async loadCalendarStatistic() {
      const data = await ApiAdminStatisticsService.calendarStatistic(this.userId)

      if (data) {
        this.statistics = data;
      }
    },
    render() {
      this.show = false;
      const width = this.$el.offsetWidth || window.innerWidth;
      if (width > 830) {
        this.option.calendar.range = [
          format(subMonths(new Date(), this.month), 'yyyy-MM-dd'),
          format(new Date(), 'yyyy-MM-dd'),
        ];
        this.option.calendar.orient = 'horizontal';
      } else if (width > 768) {
        this.option.calendar.range = [
          format(subMonths(new Date(), this.month-1), 'yyyy-MM-dd'),
          format(new Date(), 'yyyy-MM-dd'),
        ];
        this.option.calendar.orient = 'horizontal';
      } else if (width > 570) {
        this.option.calendar.range = [
          format(subMonths(new Date(), 4), 'yyyy-MM-dd'),
          format(new Date(), 'yyyy-MM-dd'),
        ];
        this.option.calendar.orient = 'horizontal';
      } else if (width > 500) {
        this.option.calendar.range = [
          format(subMonths(new Date(), 3), 'yyyy-MM-dd'),
          format(new Date(), 'yyyy-MM-dd'),
        ];
        this.option.calendar.orient = 'horizontal';
      } else {
        this.option.calendar.range = [
          format(subMonths(new Date(), 2), 'yyyy-MM-dd'),
          format(new Date(), 'yyyy-MM-dd'),
        ];
        this.option.calendar.orient = 'vertical';
      }
      this.$nextTick(() => {
        this.show = true;
      })
    }
  }
};
</script>

<style scoped>

.calendar-actions {
  height: 400px;
}

@media (max-width: 480px) {
  .calendar-actions {
    height: 500px;
  }
}

.calendar-title {
  padding: 10px;
  font-size: 20px;
  font-weight: 600;
  color: var(--color-gray-800);
}
</style>
