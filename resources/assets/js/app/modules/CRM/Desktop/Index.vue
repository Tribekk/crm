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
    <dashboard-statuses v-bind:filter="filter" ref="dashboardStatuses"/>
  </div>
</template>
<script>

import {numberFilter, priceFilter} from "@app/util/filters";
import moment from "moment";
import DateAwesomeRange from "@app/components/_ui/DateAwesomeRange.vue";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import UserSelect from "@app/components/_ui/UserSelect.vue";
import DashboardStatuses from "@app/modules/CRM/Desktop/DashboardStatuses.vue";

export default {
  name: "Index",
  components: {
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
    min-width: 200px;
  }
}
</style>
