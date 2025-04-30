<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="fio"
          label="ФИО"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="dateEmployment"
          label="Дата приема на работу"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="months"
          label="Кол-во месяцев"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="netIncomeTotal"
          label="Общ. доход, руб."
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="netIncomeAvg"
          label="Средняя, руб."
        />
        <th v-for="period in periods" class="bg-second-0">
          {{ period.title }}
        </th>
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="stage2"
          label="Средняя 2 этап, руб."
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="stage3"
          label="Средняя 3 этап, руб."
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="stage4"
          label="Средняя 4 этап, руб."
        />
      </tr>
      </thead>
      <tbody>
      <tr-interactive v-for="(manager, i) in managers" :trCustomClass="{'even': (i % 2 === 0)}">
        <td>{{ manager.fio }}</td>
        <td>{{ manager.dateEmployment | dateFormat }}</td>
        <td>{{ manager.months | numberFilter }}</td>
        <td>{{ manager.netIncomeTotal | priceFilter }}</td>
        <td>{{ manager.netIncomeAvg | priceFilter }}</td>
        <td v-for="period in periods">
          <span v-if="manager.items[period.period].isWorked">
            {{ manager.items[period.period].netIncome | priceFilter }}
          </span>
          <span v-else>-</span>
        </td>
        <td>{{ manager.stage2 | priceFilter }}</td>
        <td>{{ manager.stage3 | priceFilter }}</td>
        <td>{{ manager.stage4 | priceFilter }}</td>
      </tr-interactive>
      </tbody>
    </table>
  </div>
</template>

<script>
import {dateFormat, numberFilter, priceFilter} from "@/js/api/filters/filters";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";

export default {
  name: "InternshipEffectivenessTable",
  components: {TrInteractive, ThSort},
  props: {
    managers: {
      type: Array,
      required: true
    },
    periods: {
      type: Array,
      required: true
    },
    from: {
      type: String,
      required: true
    },
    to: {
      type: String,
      required: true
    },
    sort: {
      type: Object,
      required: true
    },
  },
  filters: {
    priceFilter,
    numberFilter,
    dateFormat,
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
  },
}
</script>

<style lang="scss" scoped>
@media print {
  @page {
    size: landscape
  }
}
</style>
