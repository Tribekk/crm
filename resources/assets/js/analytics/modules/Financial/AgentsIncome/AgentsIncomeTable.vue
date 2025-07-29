<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr>
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="date"
          label="Период"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="short_name"
          label="Компания"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="inn"
          label="ИНН"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="exec_sum"
          label="Сумма БГ"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="income"
          label="Доход"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="agent_name"
          label="Агент"
        />
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in data.items" :class="{'even': (i % 2 === 0)}" class="interactive">
        <td>{{ item.date | dateFormat}}</td>
        <td>{{ item.short_name }}</td>
        <td>{{ item.inn }}</td>
        <td>{{ item.exec_sum | priceFilter }}</td>
        <td>{{ item.income | priceFilter }}</td>
        <td>{{ item.agent_name }}</td>
      </tr>
      </tbody>
      <tfoot>
      <tr class="total-1 cursor-pointer font-bold">
        <td></td>
        <td>ИТОГО</td>
        <td></td>
        <td>{{ data.total.exec_sum | priceFilter }}</td>
        <td>{{ data.total.income | priceFilter }}</td>
        <td></td>
      </tr>
      </tfoot>
    </table>
  </div>
</template>

<script>
import {dateFormat, priceFilter} from "@/js/api/filters/filters";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";

export default {
  name: "AgentsIncomeTable",
  components: {ThSort},
  props: {
    data: {
      type: Object,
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
    dateFormat
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
  }
}
</script>

<style lang="scss" scoped>
@media print {
  @page {
    size: landscape
  }
}
</style>
