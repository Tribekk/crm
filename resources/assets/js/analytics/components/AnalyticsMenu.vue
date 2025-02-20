<template>
  <div class="main-menu flex items-center py-2 px-6 gap-6">
    <a href="/app" title="Главная страница" class="logo">
      <img alt="" src="/build/assets/logo-CD1uI_wp.png">
    </a>
    <div class="menu-items">
      <button
        v-for="item in items"
        @click.prevent="go(item.name)"
        :class="{'btn-primary': isCurrent(item.name), 'btn-outline-secondary': !isCurrent(item.name)}"
        class="btn btn-sm m-1 "
      >
        {{ item.title }}
      </button>
    </div>
  </div>
</template>

<script>

export default {
  name: "AnalyticsMenu",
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
          name: "pl",
          title: "P&L",
        },
        {
          name: "revenue",
          title: "Еженедельный отчет по выручке",
        },
        {
          name: "consolidated-banks",
          title: "Сводный отчет по банкам",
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
          title: "Контроль закрытых аналитиком задач",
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
          name: "task-efficiency",
          title: "Эффективность задач, поставленных ОП в ОА",
        },
      ],
    };
  },
  methods: {
    isCurrent(name) {
      return this.$route.name === name
    },
    go(name) {
      localStorage.setItem('analytics.name', name)
      this.$router.push({name})
    },
  },
}
</script>
