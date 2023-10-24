<template>
  <div class="list-filter">
    <div class="flex flex-wrap gap-3">
      <filter-task-id v-model="filter.id"/>
      <filter-bid-id v-model="filter.number_request"/>
      <filter-task-status v-model="filter.status"/>
      <filter-agent v-model="filter.agent"/>
      <filter-client v-model="filter.client"/>
      <yo-button
        @click="$emit('reset')"
        label="Сбросить фильтр"
        class-list="filter-button filter-button-reset"
      />
    </div>
  </div>
</template>

<script>
import FilterTaskId from "@app/modules/Base/SellingTask/SellingTaskListPage/Filters/_components/FilterTaskId.vue";
import FilterBidId from "@app/modules/Base/SellingTask/SellingTaskListPage/Filters/_components/FilterBidId.vue";
import FilterTaskStatus from "@app/modules/Base/SellingTask/SellingTaskListPage/Filters/_components/FilterTaskStatus.vue";
import FilterAgent from "@app/modules/Base/SellingTask/SellingTaskListPage/Filters/_components/FilterAgent.vue";
import FilterClient from "@app/modules/Base/SellingTask/SellingTaskListPage/Filters/_components/FilterClient.vue";
import YoButton from "@app/components/_ui/YoButton.vue";

export default {
  name: "Filters",
  components: {YoButton, FilterClient, FilterTaskStatus, FilterBidId, FilterTaskId, FilterAgent},
  props: {
    filter: {
      required: true,
      type: Object,
    }
  }
}
</script>
