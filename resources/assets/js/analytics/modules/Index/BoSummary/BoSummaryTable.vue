<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
        <tr class="bg-second-0">
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="user_fio"
            label="Аналитик"
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="task_count"
            label="Кол-во задач"
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="worked_minutes"
            label="Отработано, ч"
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="rate_hours"
            label="Норма, ч"
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="deviation_minutes"
            label="Отклонение, ч"
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="deviation_percent"
            label="Отклонение, %"
          />
        </tr>
      </thead>
      <tbody>
        <tr-interactive v-for="(item, i) in items" :key="i" :trCustomClass="{ even: i % 2 === 0 }">
          <td>{{ item.user_fio }}</td>
          <td>{{ item.task_count }}</td>
          <td>{{ item.worked_minutes | stopwatchInMinutes }}</td>
          <td>{{ item.rate_hours | priceFilter }}</td>
          <td>
            <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
              {{ item.deviation_minutes | stopwatchInMinutes }}
            </span>
          </td>
          <td>
            <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
              {{ item.deviation_percent | deviationFilter }}%
            </span>
          </td>
        </tr-interactive>
      </tbody>
    </table>
  </div>
</template>

<script>
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import { priceFilter, stopwatchInMinutes, timeDeviation } from "@/js/api/filters/filters";

export default {
  name: "BoSummaryTable",
  components: { TrInteractive, ThSort },
  props: {
    items: { type: Array, required: true },
    sort: { type: Object, required: true },
  },
  filters: {
    stopwatchInMinutes,
    priceFilter,
    deviationFilter(v) {
      return priceFilter(Math.abs(v));
    },
  },
  methods: {
    onSort(column, direction) {
      this.$emit("sort", column, direction);
    },
    getDeviationStyle(item) {
      return item.deviation < 0 ? "text-success font-bold" : "text-danger font-bold";
    },
    getDeviationTooltip(item) {
      return item.deviation < 0
        ? 'Превышено на ' + timeDeviation(Math.abs(item.deviation))
        : 'Недоработано на ' + timeDeviation(Math.abs(item.deviation));
    },
  },
};
</script>

<style lang="scss" scoped>
@import "@/scss/redesign/theme";

.table-analytics {
  background-color: #fff;
  border-radius: 1rem;
  box-shadow: $shadow-soft;
  padding: 1.5rem;
  overflow-x: auto;

  .table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
    line-height: 1.4;

    thead {
      th {
        background-color: $gray-soft;
        color: $text-main;
        font-weight: 600;
        padding: 0.75rem 0.5rem;
        border-bottom: 1px solid $gray-dark;
        text-align: left;
        white-space: nowrap;
      }
    }

    tbody {
      tr {
        transition: background-color 0.2s;

        &.even {
          background-color: $page-bg;
        }

        &:hover {
          background-color: $lavender-soft;
        }
      }

      td {
        padding: 0.5rem 0.5rem;
        color: $text-main;
        border-bottom: 1px solid $gray-dark;
        vertical-align: middle;
        white-space: nowrap;
      }
    }
  }
}

@media print {
  @page {
    size: landscape;
  }

  .table-analytics {
    box-shadow: none;
    padding: 0;
    background: none;
  }

  .table th,
  .table td {
    font-size: 0.75rem;
    padding: 0.3rem;
  }
}
</style>

