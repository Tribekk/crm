<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="leader_fio"
          label="РОП"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="user_fio"
          label="МОП"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="deals_count"
          label="Кол-во сделок"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="lead_time_in_minutes"
          label="Кол-во часов"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="deals_paid_count"
          label="Кол-во сделок выданных"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="lead_time_paid_in_minutes"
          label="Кол-во часов для выданных сделок"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="deals_work_count"
          label="Кол-во сделок не выданных"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="lead_time_work_in_minutes"
          label="Кол-во часов для не выданных сделок"
        />
      </tr>
      </thead>
      <tbody>
      <tr-interactive v-for="(item, i) in items" :trCustomClass="{'even': (i % 2 === 0)}">
        <td>{{ item.leader_fio }}</td>
        <td>{{ item.user_fio }}</td>
        <td>
          <a
            target="_blank"
            :href="link({tasksAuthor: item.user_id, tasksStatuses: 'FINISHED'})"
            class="text-underline text-black"
          >
            {{ item.deals_count | numberFilter }}
          </a>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.lead_time)">
            {{ item.lead_time_in_minutes | stopwatchInMinutes }}
          </span>
        </td>
        <td>
          <a
            target="_blank"
            :href="link({tasksAuthor: item.user_id, states: 'PAID', tasksStatuses: 'FINISHED'})"
            class="text-underline text-black"
          >
            {{ item.deals_paid_count | numberFilter }}
          </a>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.lead_time_paid)">
            {{ item.lead_time_paid_in_minutes | stopwatchInMinutes }}
          </span>
        </td>
        <td>
          <a
            target="_blank"
            :href="link({tasksAuthor: item.user_id, statesNot: 'PAID', tasksStatuses: 'FINISHED'})"
            class="text-underline text-black"
          >
            {{ item.deals_work_count | numberFilter }}
          </a>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.lead_time_work)">
            {{ item.lead_time_work_in_minutes | stopwatchInMinutes }}
          </span>
        </td>
      </tr-interactive>
      <tr class="total-1">
        <td colspan="2">ИТОГО</td>
        <td>
          <a
            target="_blank"
            :href="link()"
            class="text-underline text-black"
          >
            {{ total.deals_count | numberFilter }}
          </a>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(total.lead_time)">
            {{ total.lead_time_in_minutes | stopwatchInMinutes }}
          </span>
        </td>
        <td>
          <a
            target="_blank"
            :href="link({states: 'PAID'})"
            class="text-underline text-black"
          >
            {{ total.deals_paid_count | numberFilter }}
          </a>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(total.lead_time_paid)">
            {{ total.lead_time_paid_in_minutes | stopwatchInMinutes }}
          </span>
        </td>
        <td>
          <a
            target="_blank"
            :href="link({statesNot: 'PAID'})"
            class="text-underline text-black"
          >
            {{ total.deals_work_count | numberFilter }}
          </a>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(total.lead_time_work)">
            {{ total.lead_time_work_in_minutes | stopwatchInMinutes }}
          </span>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter, timeDeviation, stopwatchInMinutes} from "@/js/api/filters/filters";
import qs from "qs";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";

export default {
  name: "TaskEfficiencyTable",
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
    link(query = {}) {
      return '/app/crm-deals?' + qs.stringify({
        ...query,
        tasksClosedAt: `${this.from};${this.to}`,
      });
    },
  }
}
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

        span {
          font-weight: 500;
        }
      }

      .total-1 {
        font-weight: bold;
        background-color: $gray-light;
        td {
          border-top: 2px solid $gray-dark;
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

