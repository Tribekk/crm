<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Финансово консалтинговый центр</h1>
      </div>
    </div>
    <div class="row form-group items-center my-4">
      <div class="col-12">
        <div class="flex justify-end items-center">
          <span class="border-r pr-3 mr-2">
            <user-select
              @input="filterChange"
              v-model="filter.managers"
              :disabled="loading"
            />
          </span>
          <date-awesome-range
            @input="filterChange"
            v-model="filter.period"
            format="dd.mm.yy"
            placeholder="дд.мм.гггг"
            :disabled="loading"
          />
        </div>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-2 mt-4">
      <div class="col-span-2">
        <dashboard-statuses v-bind:filter="filter" ref="dashboardStatuses"/>
      </div>
      <div class="col-span-1 mt-4">
        <statistics-active-statuses v-bind:filter="filter" ref="statisticsActiveStatuses"/>
      </div>
      <div class="col-span-1 mt-4">
        <statistics-active-sources v-bind:filter="filter" ref="statisticsActiveSources"/>
      </div>
      <div class="col-span-1 mt-4">
        <statistics-active-created-managers v-bind:filter="filter" ref="statisticsActiveCreatedManagers"/>
      </div>
      <div class="col-span-1 mt-4">
        <statistics-active-paid-managers v-bind:filter="filter" ref="statisticsActivePaidManagers"/>
      </div>
      <div class="col-span-1 mt-4">
        <statistics-task-analytics v-bind:filter="filter" ref="statisticsTaskAnalytics"/>
      </div>
      <div class="col-span-1 mt-4">
        <statistics-task-types v-bind:filter="filter" ref="statisticsTaskTypes"/>
      </div>
    </div>

  </div>
</template>
<script>

import {numberFilter, priceFilter} from "@app/util/filters";
import moment from "moment";
import DateAwesomeRange from "@app/components/_ui/DateAwesomeRange.vue";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import UserSelect from "@app/components/_ui/UserSelect.vue";
import DashboardStatuses from "@app/modules/CRM/Desktop/DashboardStatuses.vue";
import StatisticsActiveStatuses from "@app/modules/CRM/Desktop/StatisticsActiveStatuses.vue";
import StatisticsActiveSources from "@app/modules/CRM/Desktop/StatisticsActiveSources.vue";
import StatisticsActiveCreatedManagers from "@app/modules/CRM/Desktop/StatisticsActiveCreatedManagers.vue";
import StatisticsActivePaidManagers from "@app/modules/CRM/Desktop/StatisticsActivePaidManagers.vue";
import StatisticsTaskAnalytics from "@app/modules/CRM/Desktop/StatisticsTaskAnalytics.vue";
import StatisticsTaskTypes from "@app/modules/CRM/Desktop/StatisticsTaskTypes.vue";

export default {
  name: "Index",
  components: {
    StatisticsActivePaidManagers,
    StatisticsActiveCreatedManagers,
    StatisticsActiveSources,
    StatisticsActiveStatuses,
    StatisticsTaskAnalytics,
    StatisticsTaskTypes,
    DashboardStatuses,
    UserSelect,
    DateAwesomeRange,
  },
  filters: {
    priceFilter,
    numberFilter
  },
  data() {
    return {
      filter: {
        period: {
          from: moment(new Date()).add(-1, 'd').format('YYYY-MM-DD'),
          to: moment(new Date()).format('YYYY-MM-DD'),
          type: PeriodsEnum.TODAY.id,
        },
        managers: [],
      },
      loading: false,
    }
  },
  mounted() {
    if (localStorage.getItem('crm.desktop.filter')) {
      this.filter = JSON.parse(localStorage.getItem('crm.desktop.filter'));
    }
    this.refresh();
  },
  methods: {
    async refresh() {
      this.loading = true;
      await this.$refs.dashboardStatuses.refresh();
      await this.$refs.statisticsActiveStatuses.refresh();
      await this.$refs.statisticsActiveSources.refresh();
      await this.$refs.statisticsActiveCreatedManagers.refresh();
      await this.$refs.statisticsActivePaidManagers.refresh();
      await this.$refs.statisticsTaskAnalytics.refresh();
      await this.$refs.statisticsTaskTypes.refresh();
      this.loading = false;
    },
    filterChange() {
      localStorage.setItem('crm.desktop.filter', JSON.stringify(this.filter));
      this.refresh();
    },
  },
}
</script>

<style scoped lang="scss">
.stat-container {
  overflow-y: auto;

  .stat-item {
    min-width: 180px;
  }
}
</style>
