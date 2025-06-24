<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle flex items-center">
          Финансово консалтинговый центр
          <widgets-setting class="ml-4" />
        </h1>
      </div>
    </div>
    <div class="row form-group items-center my-4">
      <div class="col-12">
        <div class="flex justify-end items-center">
          <span class="border-r pr-3 mr-2">
            <user-multi-select
              v-model="filter.managers"
              :options="userMultiSelectOptions"
              :disabled="loading"
              @input="filterChange"
            />
          </span>
          <date-awesome-range
            v-model="filter.period"
            :disabled="loading"
            format="dd.mm.yy"
            placeholder="дд.мм.гггг"
            @input="filterChange"
          />
        </div>
      </div>
    </div>

    <div class="grid xl:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-2 mt-4">
      <template v-for="widget in widgets">
        <div v-if="isShow(widget)" :class="size(widget)">
          <component :is="widget.name" :ref="widget.name" v-bind:filter="filter" />
        </div>
      </template>
    </div>

  </div>
</template>
<script>

import {numberFilter, priceFilter} from "@/js/api/filters/filters";
import moment from "moment";
import DateAwesomeRange from "@/js/api/components/DateAwesomeRange.vue";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import UserMultiSelect from "@/js/api/components/UserMultiSelect.vue";
import {mapGetters} from "vuex";
import WidgetsSetting from "@app/modules/CRM/Desktop/WidgetsSetting.vue";
import DashboardStatuses from "@app/modules/CRM/Desktop/Widgets/Deal/DashboardStatuses.vue";
import StatisticsActiveStatuses from "@app/modules/CRM/Desktop/Widgets/Deal/StatisticsActiveStatuses.vue";
import StatisticsActiveSources from "@app/modules/CRM/Desktop/Widgets/Deal/StatisticsActiveSources.vue";
import StatisticsActiveCreatedManagers from "@app/modules/CRM/Desktop/Widgets/Deal/StatisticsActiveCreatedManagers.vue";
import StatisticsActivePaidManagers from "@app/modules/CRM/Desktop/Widgets/Deal/StatisticsActivePaidManagers.vue";
import AnalystWorkload from "@app/modules/CRM/Desktop/Widgets/Task/AnalystWorkload.vue";
import CompletedToday from "@app/modules/CRM/Desktop/Widgets/Task/CompletedToday.vue";
import TasksWithErrors from "@app/modules/CRM/Desktop/Widgets/Task/TasksWithErrors.vue";
import TasksPlanFact from "@app/modules/CRM/Desktop/Widgets/Task/TasksPlanFact.vue";
import Production from "@app/modules/CRM/Desktop/Widgets/Task/Production.vue";
import Tasks24 from "@app/modules/CRM/Desktop/Widgets/Task/Tasks24.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";
import ApiUserService from "@/js/api/UserService";

export default {
  name: "Index",
  components: {
    UserMultiSelect,
    WidgetsSetting,
    DateAwesomeRange,
    StatisticsActivePaidManagers,
    StatisticsActiveCreatedManagers,
    StatisticsActiveSources,
    StatisticsActiveStatuses,
    DashboardStatuses,
    AnalystWorkload,
    CompletedToday,
    TasksWithErrors,
    TasksPlanFact,
    Production,
    Tasks24,
  },
  computed: {
    ...mapGetters({
      widgets: 'user/widgets',
    }),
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
      autoLoad: true,
      userMultiSelectOptions: [],
    }
  },
  async mounted() {
    this.userMultiSelectOptions = await ApiUserService.getGroupByDepartment();
    this.filter = objectStorage('crm.desktop.filter', this.filter)
    this.autoLoad = true
    await this.refresh()
    setInterval(this.refresh, 60000)
  },
  destroyed() {
    this.autoLoad = false;
  },
  methods: {
    async refresh() {
      if (!this.autoLoad) return
      this.loading = true;
      for (const widget of this.widgets) {
        const component = this.$refs[widget.name][0] ?? null;
        if (component) component.refresh()
      }
      this.loading = false;
    },
    isShow(widget) {
      return this.widgets.includes(widget);
    },
    size(widget) {
      if (widget.size === 2) return 'md:col-span-2 col-span-1'
      if (widget.size === 3) return 'xl:col-span-3 md:col-span-2 col-span-1'
      return 'col-span-1'
    },
    filterChange() {
      remember('crm.desktop.filter', this.filter)
      this.refresh();
    },
  },
}
</script>

<style lang="scss" scoped>
.stat-container {
  overflow-y: auto;

  .stat-item {
    min-width: 180px;
  }
}
</style>
