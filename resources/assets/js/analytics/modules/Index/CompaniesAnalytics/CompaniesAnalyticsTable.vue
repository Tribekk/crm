<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr>
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="inn"
          label="ИНН"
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

          name="leader_fio"
          label="РОП"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="manager_fio"
          label="МОП"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="counted"
          label="Время фактическое"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"

          name="is_paid"
          label="Выдана?"
        />
      </tr>
      </thead>
      <tbody>
      <tr-interactive v-for="(item, i) in items" :trCustomClass="{'even': (i % 2 === 0)}">
        <td>
          <a
            target="_blank"
            :href="`/app/crm-companies/${item.company_id}`"
            class="text-underline text-black"
          >
            {{ item.inn }}
          </a>
        </td>
        <td>
          <a
            target="_blank"
            :href="`/app/crm-companies/${item.company_id}`"
            class="text-underline text-black"
          >
            {{ item.short_name }}
          </a>
        </td>
        <td>
          {{ item.leader_fio }}
        </td>
        <td>
          {{ item.manager_fio }}
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.counted)">
            {{ item.counted_minutes | stopwatchInMinutes }}
          </span>
        </td>
        <td>
          {{ item.is_paid === true ? 'Да' : 'Нет' }}
        </td>
      </tr-interactive>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter, stopwatchInMinutes, timeDeviation} from "@/js/api/filters/filters";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";

export default {
  name: "CompaniesAnalyticsTable",
  components: {ThSort, TrInteractive},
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
  computed: {
    items() {
      return this.data.items ?? [];
    },
    total() {
      return this.data.total ?? {};
    },
  },
  filters: {
    numberFilter,
    priceFilter,
    stopwatchInMinutes,
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
    getDeviationTooltip(deviation) {
      return timeDeviation(Math.abs(deviation))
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
