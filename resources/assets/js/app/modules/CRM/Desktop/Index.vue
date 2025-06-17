<template>
  <div class="desktop-page">
    <!-- Заголовок -->
    <header class="desktop-header">
      <h1 class="desktop-title">
        Финансово консалтинговый центр
        <widgets-setting class="ml-4" />
      </h1>
    </header>

    <!-- Фильтры -->
    <div class="desktop-filters my-4">
      <user-multi-select
        v-model="filter.managers"
        :options="userMultiSelectOptions"
        :disabled="loading"
        @input="filterChange"
      />
      <date-awesome-range
        v-model="filter.period"
        :disabled="loading"
        format="dd.mm.yy"
        placeholder="дд.мм.гггг"
        @input="filterChange"
      />
    </div>

    <!-- Виджеты -->
    <div class="widgets-grid mt-4">
      <ui-widget-card
        v-for="widget in widgets"
        :key="widget.name"
        :custom-class="size(widget)"
      >
        <component :is="widget.name" :ref="widget.name" :filter="filter" />
      </ui-widget-card>
    </div>
  </div>
</template>

<script>
import moment from "moment";
import { mapGetters } from "vuex";
import { objectStorage, remember } from "@/js/api/utils/storage";
import ApiUserService from "@/js/api/UserService";

import UserMultiSelect from "@/js/api/components/UserMultiSelect.vue";
import DateAwesomeRange from "@/js/api/components/DateAwesomeRange.vue";
import WidgetsSetting from "@app/modules/CRM/Desktop/WidgetsSetting.vue";

import { PeriodsEnum } from "@/js/api/Enums/EnumList";

// Виджеты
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

import UiWidgetCard from "@app/components/_ui/redesign/UiWidgetCard.vue";

export default {
  name: "Index",
  components: {
    UserMultiSelect,
    DateAwesomeRange,
    WidgetsSetting,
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
    UiWidgetCard
  },
  computed: {
    ...mapGetters({
      widgets: "user/widgets",
    }),
  },
  data() {
    return {
      filter: {
        period: {
          from: moment().subtract(1, "days").format("YYYY-MM-DD"),
          to: moment().format("YYYY-MM-DD"),
          type: PeriodsEnum.TODAY.id,
        },
        managers: [],
      },
      loading: false,
      userMultiSelectOptions: [],
    };
  },
  async mounted() {
    this.userMultiSelectOptions = await ApiUserService.getGroupByDepartment();
    this.filter = objectStorage("crm.desktop.filter", this.filter);
    await this.refresh();
    setInterval(this.refresh, 10000);
  },
  methods: {
    async refresh() {
      if (!this.widgets?.length) return;
      this.loading = true;
      for (const widget of this.widgets) {
        const component = this.$refs[widget.name]?.[0];
        if (component) component.refresh();
      }
      this.loading = false;
    },
    size(widget) {
      if (widget.size === 2) return "md:col-span-2 col-span-1";
      if (widget.size === 3) return "xl:col-span-3 md:col-span-2 col-span-1";
      return "col-span-1";
    },
    filterChange() {
      remember("crm.desktop.filter", this.filter);
      this.refresh();
    },
  },
};
</script>

<style lang="scss" scoped src="./index-style.scss"></style>
