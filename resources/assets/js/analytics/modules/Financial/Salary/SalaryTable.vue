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
          label="МОП"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="salary"
          label="з/п"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="advance"
          label="Аванс"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="advance"
          label="Дата выплаты"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="official_salary"
          label="Оф. з/п"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="balance"
          label="Остаток"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="paid"
          label="Выплачено"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="paid"
          label="Дата выплаты"
        />
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in data.items" :class="{'even': (i % 2 === 0)}" class="interactive">
        <td>{{ item.fio }}</td>
        <td>{{ item.salary | priceFilter }}</td>
        <td>{{ item.advance | priceFilter }}</td>
        <td>{{ item.advance_paid_for }}</td>
        <td>{{ item.official_salary }}</td>
        <td>{{ item.balance }}</td>
        <td>{{ item.paid }}</td>
        <td>{{ item.paid_for }}</td>
      </tr>
      </tbody>
      <tfoot>
<!--      <tr class="total-1 cursor-pointer font-bold">-->
<!--        <td>ИТОГО</td>-->
<!--        <td>{{ data.commission | priceFilter }}</td>-->
<!--      </tr>-->
      </tfoot>
    </table>
  </div>
</template>

<script>
import {priceFilter} from "@/js/api/filters/filters";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";

export default {
  name: "SalaryTable",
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
    priceFilter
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
