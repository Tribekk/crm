<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="curator_fio"
          label="Куратор"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="fio"
          label="Аналитик"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="count"
          label="Количество закрытых задач"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="with_errors_count"
          label="Количество задач с ошибками"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="percent"
          label="% без ошибок"
        />
      </tr>
      </thead>
      <tbody>
      <tr-interactive v-for="(item, i) in items" :trCustomClass="{'even': (i % 2 === 0)}">
        <td>{{ item.curator_fio }}</td>
        <td>{{ item.fio }}</td>
        <td>
          <a target="_blank" :href="link({responsible: item.id, task_statuses: 'FINISHED' })" class="text-underline text-black">
            {{ item.count | numberFilter }}
          </a>
        </td>
        <td>
          <a target="_blank" :href="link({responsible: item.id, task_statuses: 'FINISHED', hasError: true })" class="text-underline text-black">
            {{ item.with_errors_count | numberFilter }}
          </a>
        </td>
        <td :class="getPercentStyle(item)">
          <span v-if="item.count !== 0">
            {{ item.percent | numberFilter }}%
          </span>
          <span v-else>-</span>
        </td>
      </tr-interactive>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter} from "@/js/api/filters/filters";
import qs from "qs";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";

export default {
  name: "ErrorReportTable",
  components: {TrInteractive, ThSort},
  props: {
    items: {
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
    numberFilter,
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
    getPercentStyle(item) {
      return item.percent >= 90
        ? 'text-success font-bold'
        : 'text-danger font-bold';
    },
    link(query = {}) {
      return '/app/tasks?' + qs.stringify({
        ...query,
        finishDate: `${this.from};${this.to}`,
      });
    },
  },
}
</script>

<style scoped lang="scss">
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
        border-bottom: 1px solid $gray-dark;
        color: $text-main;
        white-space: nowrap;

        a {
          color: $text-main;
          text-decoration: underline;

          &:hover {
            color: darken($text-main, 10%);
          }
        }

        .text-success {
          color: $primary !important;
        }

        .text-danger {
          color: $danger !important;
        }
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

