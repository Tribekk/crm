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
        {
          name: "companies-analytics",
          title: "Компании в аналитике",
        },
        {
          name: "task-summary",
          title: "Сводка",
        },
        {
          name: "bo-summary",
          title: "Сводка БО",
        },
      ],
    };
  },
}
</script>
