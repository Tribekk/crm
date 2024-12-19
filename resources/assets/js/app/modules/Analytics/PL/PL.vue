<template>
  <div class="content content_full-width">
    <div class="page-head-card">
      <return-route class="no-print" route="analytics" title="Аналитика"/>
      <h1 class="dashboard-title">
        P&L
      </h1>
    </div>
    <div class="mt-4">
      <div class="flex items-center justify-end no-print">
        <yo-select :list="years" v-model="filter.year" @change="changeYear"/>
        <a class="btn ml-2" :href="excel"><i class="pi pi-download mr-2"></i>Excel</a>
        <button class="btn ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
      </div>
      <div class="flex items-center justify-end gap-1 mt-2 no-print">
        <button
          v-for="month in months"
          :key="month.id"
          class="btn btn-sm"
          :class="{'btn-primary': month.id === filter.month }"
          @click="changeMonth(month.id)"
        >
          {{ month.title }}
        </button>
      </div>
      <div class="mt text-right">
        <smart-filter
          @change="filterChange"
          :list="filterList"
          :disabled="loading"
          ref="smartFilter"
          name="crm.tasks"
          class="mt-4"
        />
      </div>
      <div v-if="isEmpty" class="alert alert-secondary  mt-4">
        За заданный период данные для отчета не найдены
      </div>
      <p-l-table v-else :items="items" :from="from" :to="to"/>
    </div>
  </div>
</template>

<script>

import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";
import PLTable from "@app/modules/Analytics/PL/PLTable.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import moment from "moment";
import {MonthsEnum, TaskStatus} from "@/js/api/Enums/EnumList";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import CreatedBidsTable from "@app/modules/Analytics/CreatedBids/CreatedBidsTable.vue";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import {DealProfileType, DealIssuedChannel} from "@app/modules/CRM/Enum/EnumList";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "PL",
  components: {SmartFilter, CreatedBidsTable, PLTable, YoSelect, ReturnRoute},
  data() {
    return {
      filter: {
        year: parseInt(moment().format('Y'), 10),
        month: parseInt(moment().format('M'), 10)
      },
      months: Object.values(MonthsEnum),
      years: [
        2023, 2024, 2025
      ],
      loading: false,
      items: [],
      managersList: [],
      leadersList: [],
    };
  },
  async created() {
    if (localStorage.getItem('analytics.filter')) {
      this.filter = JSON.parse(localStorage.getItem('analytics.filter'));
    }
    this.getData();
    this.managersList = await CrmService.getAssignableUsers();
    this.leadersList = await CrmService.getLeaderUsers();
  },
  computed: {
    isEmpty() {
      return this.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getPLReport(this.filter);
    },
    from() {
      return `${this.filter.year}-${this.filter.month}-01`;
    },
    to() {
      return moment(this.from).endOf('month').format('YYYY-MM-DD');
    },
    filterList() {
      return {
        // по менеджеру, по РОП, по ЛК выдачи и по Банк/портал
        managers: {
          label: 'Менеджер',
          value: 'managers',
          type: 'multiselect',
          options: Object.values(this.managersList).map(user => {
            return { value: user.id, label: user.fio };
          }),
        },
        leaders: {
          label: 'РОП',
          value: 'leaders',
          type: 'multiselect',
          options: Object.values(this.leadersList).map(user => {
            return { value: user.id, label: user.fio };
          }),
        },
        profileTypes: {
          label: 'ЛК выдачи',
          value: 'profileTypes',
          type: 'multiselect',
          options: DealProfileType.forSelect(),
        },
        issuedTypes: {
          label: 'Банк/портал',
          value: 'issuedTypes',
          type: 'multiselect',
          options: DealIssuedChannel.forSelect(),
        },
      };
    },
  },
  methods: {
    async getData() {
      this.loading = true;
      this.$loader.show();
      this.items = await ApiAnalytics.getPL(this.filter) ?? [];
      this.$loader.hide();
      this.loading = false;
    },
    changeYear() {
      localStorage.setItem('analytics.filter', JSON.stringify(this.filter));
      this.getData();
    },
    changeMonth(month) {
      this.filter = {
        ...this.filter,
        month
      };
      localStorage.setItem('analytics.filter', JSON.stringify(this.filter));
      this.getData();
    },
    filterChange(value) {
      this.filter = {...value, year: this.filter.year, month: this.filter.month };
      localStorage.setItem('analytics.filter', JSON.stringify(this.filter));
      this.getData();
    },
    print() {
      window.print();
    },
  },
}
</script>
