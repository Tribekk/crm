<template>
  <div>
    <analytics-menu :items="items" />
    <div class="p-4">
      <router-view @load="$emit('load')"/>
    </div>
  </div>
</template>

<script>
import AnalyticsMenu from "@/js/analytics/components/AnalyticsMenu.vue";

export default {
  name: "Index",
  components: {AnalyticsMenu},
  data() {
    return {
      items: [
        {
          name: 'created-bids',
          title: 'Созданные заявки'
        },
        {
          name: "issued-bg",
          title: "Выданные гарантии",
        },
        {
          name: "advertising-traffic",
          title: "Рекламный трафик",
        },
        {
          name: "internship-effectiveness",
          title: "Эффективность стажировки",
        },
        {
          name: "monitoring-task-execution-time",
          title: "Мониторинг времени выполнения задач",
        },
        {
          name: "monitoring-closed-task",
          title: "Задачи, закрытые за 24ч",
        },
        {
          name: "plan-fact",
          title: "План/факт",
        },
        {
          name: "production-standard-hours",
          title: "Выработка нормы часов за месяц",
        },
        {
          name: "error-report",
          title: "Отчёт по ошибкам",
        },
        {
          name: "task-efficiency",
          title: "Эффективность задач, поставленных ОП в ОА",
        },
      ],
    };
  },
}
</script>
