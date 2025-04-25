<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="deal_title"
          label="Сделка"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="full_name"
          label="Компания"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="inn"
          label="ИНН"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="authors_fio"
          label="Менеджер"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="author_leaders_fio"
          label="РОП"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="responsible_curator_fio"
          label="Куратор"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="responsible_fio"
          label="Аналитик"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="task_types_title"
          label="Тип задачи"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="responsible_date"
          label="Время постановки задачи"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="start_date"
          label="Взята в работу"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="finish_date"
          label="Закрыта"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="lead_time"
          label="Общее затраченное время"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="estimate"
          label="План"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="lead_time_fact"
          label="Фактическое время выполнения"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="check_time_fact"
          label="Время проверки"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="is_closed_24"
          label="Закрытые за 24 часа"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="is_paid"
          label="Результат по сделке"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="budget_company"
          label="Бюджет по сделке"
        />
      </tr>
      </thead>
      <tbody>
      <tr-interactive v-for="(item, i) in items" :trCustomClass="{'even': (i % 2 === 0)}">
        <td>
          <a
            target="_blank"
            :href="link('crm-deals', item.deal_id)"
            class="text-black text-decoration-underline"
          >
            {{ item.deal_title }}
          </a>
        </td>
        <td>
          <a
            target="_blank"
            :href="link('crm-companies', item.company_id)"
            class="text-black text-decoration-underline"
          >
            {{ item.full_name }}
          </a>
        </td>
        <td>
          <a
            target="_blank"
            :href="link('crm-companies', item.company_id)"
            class="text-black text-decoration-underline"
          >
            {{ item.inn }}
          </a>
        </td>
        <td>{{ item.authors_fio }}</td>
        <td>{{ item.author_leaders_fio }}</td>
        <td>{{ item.responsible_curator_fio }}</td>
        <td>{{ item.responsible_fio }}</td>
        <td>
          <a
            target="_blank"
            :href="`/app/tasks/${item.id}`"
            class="text-black text-decoration-underline"
          >
            {{ item.task_types_title }}
          </a>
        </td>
        <td>
          {{ item.responsible_date | dateTimeFilter }}
        </td>
        <td>
          {{ item.start_date | dateTimeFilter }}
        </td>
        <td>
          {{ item.finish_date | dateTimeFilter }}
        </td>
        <td>
          {{ item.lead_time | stopwatchInMinutes }}
        </td>
        <td>
          {{ item.estimate | stopwatchInMinutes }}
        </td>
        <td>
          {{ item.lead_time_fact | stopwatchInMinutes }}
        </td>
        <td>
          {{ item.check_time_fact | stopwatchInMinutes }}
        </td>
        <td>
          {{ item.is_closed_24 ? 'Да' : 'Нет' }}
        </td>
        <td>
          {{ item.is_paid ? 'Выдана' : 'Не выдана' }}
        </td>
        <td>
          {{ item.budget_company | priceFilter }}
        </td>
      </tr-interactive>
      </tbody>
    </table>
  </div>
</template>

<script>
import {dateTimeFilter, priceFilter, stopwatchInMinutes} from "@/js/api/filters/filters";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";

export default {
  name: "MonitoringTaskExecutionTimeTable",
  components: {TrInteractive, ThSort},
  props: {
    items: {
      type: Array,
      required: true
    },
    sort: {
      type: Object,
      required: true
    },
  },
  filters: {
    dateTimeFilter,
    stopwatchInMinutes,
    priceFilter,
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
    link(name, id) {
      return `/app/${name}/${id}`;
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
