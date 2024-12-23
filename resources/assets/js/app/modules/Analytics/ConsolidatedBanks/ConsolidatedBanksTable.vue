<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <td>Банк</td>
        <td>Сумма КВ</td>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in data.items" class="interactive" :class="{'even': (i % 2 === 0)}">
        <td>{{ item.issuedChannel }}</td>
        <td>{{ item.commission | priceFilter }}</td>
      </tr>
      </tbody>
      <tfoot>
      <tr class="total-1 cursor-pointer font-bold">
        <td>ИТОГО</td>
        <td>{{ data.commission | priceFilter }}</td>
      </tr>
      </tfoot>
    </table>
  </div>
</template>

<script>
import {priceFilter} from "@app/util/filters";

export default {
  name: "ConsolidatedBanksTable",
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
  },
  filters: {
    priceFilter
  },
  data() {
    return {
      show: [],
    };
  },
}
</script>

<style scoped lang="scss">
@media print {
  @page {
    size: landscape
  }
}
</style>
