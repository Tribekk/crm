<template>
  <div>
    <div class="index-block-title">
      Статистика в текущем месяце
    </div>
    <div class="widget_block">
      <div class="widget-list">
        <div class="widget-item __half __small">
          <div class="widget-value">
            {{ statistics.submittedCount }}
          </div>
          <div class="widget-title">
            Подано
          </div>
        </div>
        <div class="widget-item __half __small">
          <div class="widget-value">
            {{ statistics.workingCount }}
          </div>
          <div class="widget-title">
            В работе банка
          </div>
        </div>
        <div class="widget-item __half __small">
          <div class="widget-value">
            {{ statistics.matchingCount }}
          </div>
          <div class="widget-title">
            Оформление
          </div>
        </div>
      </div>
    </div>
    <status-pie-graphic
      v-if="statisticsPie.length > 0"
      :range="'месяц'"
      :statistics="statisticsPie"
    />
  </div>
</template>

<script>
import StatusPieGraphic from "@app/Page/Index/StatusPieGraphic.vue";
import ApiAdminStatisticsService from "@/js/api/StatisticsService";
import { BidStatusesEnum } from "@/js/api/Enums/BidStatusesEnum";

export default {
  name: "MonthStatistics",
  components: {StatusPieGraphic},
  data() {
    return {
      statistics: {
        submittedCount: 0,
        workingCount: 0,
        releasedCount: 0,
        matchingCount: 0,
      },
      statisticsPie: [],
    }
  },
  props: ['userId'],
  created() {
    this.loadMonthStatistic()
  },
  methods: {
    async loadMonthStatistic() {
      const data = await ApiAdminStatisticsService.monthStatistic(this.userId);
      const statisticsPie = data.statuses.map(item => {
        return {
          name: this.bidStatusesTitle(item.status),
          itemStyle: {
            color: this.getColorByStatuses(item.status)
          },
          value: item.count,
        }
      });
      this.statisticsPie = statisticsPie.length > 0 ? statisticsPie : [{
        name: 'Отсутствуют',
        value: 0,
        itemStyle: {color: '#5470c6'}
      }]

      this.statistics.submittedCount = data.submittedCount;
      this.statistics.workingCount = data.workingCount;
      this.statistics.releasedCount = data.releasedCount;
      this.statistics.matchingCount = data.matchingCount;
    },
    /**
     * Вывести наименование статуса
     */
    bidStatusesTitle(statusId) {
      const status = Object.values(BidStatusesEnum).find(item => item.id === parseInt(statusId, 10));
      return status === undefined ? 'Не допущена' : status.title;
    },

    /**
     * Вывести наименование статуса
     */
    getColorByStatuses(status) {
      switch (status) {
        case 0:
          return '#ee6666'
        case 2:
          return '#5470c6'
        case 3:
          return '#fac858'
        case 4:
          return '#91cc75'
        case 5:
          return '#91cc75'
        case 6:
          return '#91cc75'
        case 7:
          return '#3ba272'
        case 10:
          return '#ee6666'
        case 11:
          return '#ee6666'
        case 12:
          return '#ee6666'
        case 13:
          return '#fc8452'
        case 15:
          return '#91cc75'
        case 16:
          return '#3ba272'
        case 17:
          return '#5470c6'
        case 18:
          return '#ee6666'
        case 19:
          return '#91cc75'
        case 20:
          return '#ea7ccc'
      }
    },
  }
}
</script>

<style scoped lang="scss">

.index-block-title {
  padding: 10px;
  font-size: 20px;
  font-weight: 600;
  color: var(--color-gray-800);
}

</style>
