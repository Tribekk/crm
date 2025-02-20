<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th>Сделка</th>
        <th>Компания</th>
        <th>ИНН</th>
        <th>Менеджер</th>
        <th>РОП</th>
        <th>Куратор</th>
        <th>Аналитик</th>
        <th>Тип задачи</th>
        <th>Время постановки задачи</th>
        <th>Взята в работу</th>
        <th>Закрыта</th>
        <th>Общее затраченное время</th>
        <th>Фактическое время выполнения</th>
        <th>Результат по сделке</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" :class="{'even': (i % 2 === 0)}" class="interactive">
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
        <td>{{ item.task_types_title }}</td>
        <td>{{ item.responsible_date | dateTimeFilter }}</td>
        <td>{{ item.start_date | dateTimeFilter }}</td>
        <td>{{ item.finish_date | dateTimeFilter }}</td>
        <td>{{ item.lead_time | stopwatch }}</td>
        <td>{{ item.lead_time_fact | stopwatch }}</td>
        <td>{{ item.is_paid ? 'Выдана' : 'Не выдана' }}</td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {dateTimeFilter, stopwatch} from "@/js/api/filters/filters";

export default {
  name: "MonitoringTaskExecutionTimeTable",
  props: {
    items: {
      type: Array,
      required: true
    },
  },
  filters: {
    dateTimeFilter,
    stopwatch,
  },
  methods: {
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
