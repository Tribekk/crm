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
  name: "Sales",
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
      ],
    };
  },
}
</script>
