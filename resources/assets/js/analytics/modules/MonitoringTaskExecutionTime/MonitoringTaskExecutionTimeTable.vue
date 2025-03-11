<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th class="bg-second-0">Сделка</th>
        <th class="bg-second-0">Компания</th>
        <th class="bg-second-0">ИНН</th>
        <th class="bg-second-0">Менеджер</th>
        <th class="bg-second-0">РОП</th>
        <th class="bg-second-0">Куратор</th>
        <th class="bg-second-0">Аналитик</th>
        <th class="bg-second-0">Тип задачи</th>
        <th class="bg-second-0">Время постановки задачи</th>
        <th class="bg-second-0">Взята в работу</th>
        <th class="bg-second-0">Закрыта</th>
        <th class="bg-second-0">Общее затраченное время</th>
        <th class="bg-second-0">План</th>
        <th class="bg-second-0">Фактическое время выполнения</th>
        <th class="bg-second-0">Время проверки</th>
        <th class="bg-second-0">Закрытые за 24 часа</th>
        <th class="bg-second-0">Результат по сделке</th>
        <th class="bg-second-0">Бюджет по сделке</th>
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
          {{ item.lead_time | stopwatch }}
        </td>
        <td>
          {{ item.estimate | stopwatch }}
        </td>
        <td>
          {{ item.lead_time_fact | stopwatch }}
        </td>
        <td>
          {{ item.check_time_fact | stopwatch }}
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
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {dateTimeFilter, stopwatch, priceFilter} from "@/js/api/filters/filters";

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
    priceFilter,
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
