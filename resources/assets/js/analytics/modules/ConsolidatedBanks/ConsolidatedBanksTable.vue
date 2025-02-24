<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th class="bg-second-0">Банк</th>
        <th class="bg-second-0">Сумма КВ</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in data.items" :class="{'even': (i % 2 === 0)}" class="interactive">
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
import {priceFilter} from "@/js/api/filters/filters";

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
}
</script>

<style lang="scss" scoped>
@media print {
  @page {
    size: landscape
  }
}
</style>
