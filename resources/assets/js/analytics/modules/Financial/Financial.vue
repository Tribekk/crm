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
  name: "Financial",
  components: {AnalyticsMenu},
  data() {
    return {
      items: [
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
          name: "agents-income",
          title: "Доход агентов",
        },
        {
          name: "internship-effectiveness",
          title: "Год работы",
        },
        {
          name: "salary",
          title: "Зарплата МОП",
          isShow: this.$store.getters['user/hasPermission']('analytic.financial.read.salary')
        },
        {
          name: "department-income",
          title: "Доход по отделам: план/факт",
        },
      ],
    };
  },
}
</script>
