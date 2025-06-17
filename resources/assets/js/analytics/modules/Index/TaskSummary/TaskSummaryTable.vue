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
          label="Куратор/аналитик"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="rate_time_month"
          label="Норма часов за месяц(ы)"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="deviation"
          label="Не хватает до нормы"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="rate_time_period"
          :label="`Норма часов на ${current}`"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="estimate"
          label="Время, план"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="actual_time"
          label="Время, факт"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="actual_estimate_percent"
          label="План/факт"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="count"
          label="Задачи, шт"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="count_with_errors"
          label="Задач с ошибками, шт"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="percent_without_errors"
          label="Доля задач без ошибок"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="tasks_24_count"
          label="Не за 24ч, шт"
        />
      </tr>
      </thead>
      <tbody>
      <tr class="total-0 cursor-pointer">
        <td>ИТОГО:</td>
        <td></td>
        <td></td>
        <td></td>
        <td>{{ data.estimate | stopwatchInMinutes }}</td>
        <td>{{ data.actual_time | stopwatchInMinutes }}</td>
        <td :class="{'text-danger': data.actual_estimate_percent > 10}">{{ data.actual_estimate_percent }}%</td>
        <td>{{ data.count }}</td>
        <td>{{ data.count_with_errors }}</td>
        <td :class="{'text-danger': data.percent_without_errors < 90}">{{ data.percent_without_errors }}%</td>
        <td>{{ data.tasks_24_count }}</td>
      </tr>
      <template v-for="(curator, i) in data.items">
        <tr :key="i" class="total-1 cursor-pointer">
          <td>
            <div class="flex items-center gap-2">
              <i v-if="isShow(curator)" class="pi pi-minus-circle cursor-pointer no-print"
                 @click="hideCurator(curator)"/>
              <i v-else class="pi pi-plus-circle cursor-pointer no-print" @click="showCurator(curator)"/>
              {{ curator.fio }}
            </div>
          </td>
          <td></td>
          <td></td>
          <td></td>
          <td>{{ curator.estimate | stopwatchInMinutes }}</td>
          <td>{{ curator.actual_time | stopwatchInMinutes }}</td>
          <td :class="{'text-danger': curator.actual_estimate_percent > 10}">{{ curator.actual_estimate_percent }}%</td>
          <td>{{ curator.count }}</td>
          <td>{{ curator.count_with_errors }}</td>
          <td :class="{'text-danger': curator.percent_without_errors < 90}">{{ curator.percent_without_errors }}%</td>
          <td>{{ curator.tasks_24_count }}</td>
        </tr>
        <tr-interactive
          v-for="(user, j) in curator.persons"
          v-show="isShow(curator)"
          :trCustomClass="{'even': (j % 2 === 0)}"
        >
          <td>{{ user.fio }}</td>
          <td>{{ user.rate_time_month }}</td>
          <td :class="{'text-danger': user.deviation < 0}">{{ user.deviation | stopwatchInMinutes }}</td>
          <td>{{ user.rate_time_period }}</td>
          <td>{{ user.estimate | stopwatchInMinutes }}</td>
          <td>{{ user.actual_time | stopwatchInMinutes }}</td>
          <td :class="{'text-danger': user.actual_estimate_percent > 10}">{{ user.actual_estimate_percent }}%</td>
          <td>{{ user.count }}</td>
          <td>{{ user.count_with_errors }}</td>
          <td :class="{'text-danger': user.percent_without_errors < 90}">{{ user.percent_without_errors }}%</td>
          <td>{{ user.tasks_24_count }}</td>
        </tr-interactive>
      </template>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter, stopwatchInMinutes} from "@/js/api/filters/filters";
import qs from "qs";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import moment from "moment/moment";

export default {
  name: "TaskSummaryTable",
  components: {ThSort, TrInteractive},
  data() {
    return {
      hidden: [],
    }
  },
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
    current() {
      if (!this.data.to) return '-'
      return moment(this.data.to).format('DD.MM')
    },
  },
  filters: {
    numberFilter,
    priceFilter,
    stopwatchInMinutes
  },
  methods: {
    isShow(curator) {
      return !this.hidden.includes(curator.id);
    },
    hideCurator(curator) {
      if (!this.isShow(curator)) {
        return;
      }
      this.hidden.push(curator.id);
    },
    showCurator(curator) {
      if (this.isShow(curator)) {
        return;
      }
      const i = this.hidden.indexOf(curator.id);
      this.hidden.splice(i, 1);
    },
    onSort(column, direction) {
      this.$emit('sort', column, direction);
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

        .pi {
          font-size: 1rem;
        }
      }

      .total-0, .total-1 {
        font-weight: 600;
        background-color: $gray-light;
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

