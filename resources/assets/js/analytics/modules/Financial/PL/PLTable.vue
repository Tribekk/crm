<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="period"
          label="Период"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="full_name"
          label="Компания"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="inn"
          label="ИНН"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="product_type"
          label="Продукт"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="paid_for"
          label="Дата выдачи продукта"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="issued_channel"
          label="Банк/портал"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="profile_type"
          label="ЛК выдачи"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="sum"
          label="Сумма, руб."
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="rate"
          label="Тариф на банк/портал, руб."
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="commission"
          label="Сумма комиссионного вознаграждения, руб."
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="source_type"
          label="Источник поступления заявки"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="client_type"
          label="Первичная/повторная сделка"
        />
        <th :colspan="maxAgentsCount * 3" class="bg-second-0">Агенты</th>
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="income"
          label="Доход ФКЦ, руб."
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="manager_fio"
          label="ФИО Менеджера"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="income_manager"
          label="ЗП Менеджера, руб."
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="leader_fio"
          label="ФИО Руководителя"
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="income_leader"
          label="ЗП РОП, руб."
        />
        <th-sort
          :rowspan="2"
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="company_income"
          label="Доходы компании, руб."
        />
        <th rowspan="2" class="bg-second-0">Сделка</th>
        <th rowspan="2" class="bg-second-0">Комментарий</th>
      </tr>
      <tr class="bg-second-0">
        <template v-for="i in maxAgentsCount">
          <th class="bg-second-0 row-2">ФИО агента/клиента</th>
          <th class="bg-second-0 row-2">Комиссионное вознаграждение, руб.</th>
          <th class="bg-second-0 row-2">Статус оплаты, руб.</th>
        </template>
      </tr>
      </thead>
      <tbody>
      <tr-interactive v-for="(item, i) in items" :trCustomClass="{'even': (i % 2 === 0)}">
        <td>{{ item.period | periodFilter }}</td>
        <td>{{ item.full_name }}</td>
        <td>{{ item.inn }}</td>
        <td>{{ item.product_type }}</td>
        <td>{{ item.paid_for | dateTimeFilter }}</td>
        <td>{{ item.issued_type }}</td>
        <td>{{ item.profile_type }}</td>
        <td>{{ item.sum | priceFilter }}</td>
        <td>{{ item.rate | priceFilter }}</td>
        <td>{{ item.commission | priceFilter }}</td>
        <td>{{ item.source_type }}</td>
        <td>{{ item.client_type }}</td>
        <template v-for="i in maxAgentsCount">
          <td>{{ item.agents[i - 1]?.agent_name ?? '' }}</td>
          <td>{{ (item.agents[i - 1]?.agent_commission ?? '') | priceFilter }}</td>
          <td>{{ item.agents[i - 1]?.payment_status ?? '' }}</td>
        </template>
        <td>{{ item.income | priceFilter }}</td>
        <td>{{ item.manager_fio }}</td>
        <td>{{ item.income_manager | priceFilter }}</td>
        <td>{{ item.leader_fio }}</td>
        <td>{{ item.income_leader | priceFilter }}</td>
        <td>{{ item.company_income | priceFilter }}</td>
        <td>
          <a target="_blank" :href="`/app/crm-deals/show/${item.deal_id}`" class="text-underline text-black">
            {{ item.deal_title }}
          </a>
        </td>
        <td>{{ item.accounting_comment }}</td>
      </tr-interactive>
      <tr class="interactive total-1" >
        <td colspan="7">ИТОГО</td>
        <td>{{ total.sum | priceFilter }}</td>
        <td>{{ total.rate | priceFilter }}</td>
        <td>{{ total.commission | priceFilter }}</td>
        <td :colspan="2 + (maxAgentsCount * 3)"></td>
        <td>{{ total.income | priceFilter }}</td>
        <td></td>
        <td>{{ total.income_manager | priceFilter }}</td>
        <td></td>
        <td>{{ total.income_leader | priceFilter }}</td>
        <td>{{ total.company_income | priceFilter }}</td>
        <td></td>
        <td></td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {dateFormat, dateTimeFilter, numberFilter, priceFilter} from "@/js/api/filters/filters";
import {DealClientType, DealSourceChannel} from "@app/modules/CRM/Enum/EnumList";
import moment from "moment";
import {MonthsEnum} from "@/js/api/Enums/EnumList";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";

export default {
  name: "PLTable",
  components: {TrInteractive, ThSort},
  data() {
    return {
      // sort: {column: null, direction: null},
    };
  },
  computed: {
    DealClientType() {
      return DealClientType
    },
    DealSourceChannel() {
      return DealSourceChannel
    },
    maxAgentsCount() {
      return Math.max(...this.items.map(item => item.agents_count));
    },
    items() {
      return this.data.items ?? [];
    },
    total() {
      return this.data.total ?? {};
    },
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
  filters: {
    priceFilter,
    numberFilter,
    dateFormat,
    dateTimeFilter,
    periodFilter(period) {
      const months = Object.values(MonthsEnum).map(m => m.title);
      return months[moment(period).format('M') - 1] + ', ' + moment(period).format('Y');
    },
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    }
  },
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
        border: 1px solid $gray-dark;
        text-align: left;
        white-space: nowrap;

        &.row-2 {
          top: 32px;
        }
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
        padding: 0.5rem;
        color: $text-main;
        border-bottom: 1px solid $gray-dark;
        vertical-align: middle;
        white-space: nowrap;

        a {
          color: $text-main;
          text-decoration: underline;

          &:hover {
            color: darken($text-main, 10%);
          }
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

