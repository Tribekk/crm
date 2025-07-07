<template>
  <div class="flex gap-1 p-2 flex-col event-block">
    <div class="flex gap-3">
      <div class="text-gray-400">
        {{ record.createdAt | dateTimeSeconds }}
      </div>
      <div>
        Создана новая заявка на YoFin
        <a
          :href="record.content.link"
          class="text-decoration-underline text-black"
          target="_blank"
        >
          №{{ record.content.bidId }}
        </a>
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";

export default {
  name: "BidCreatedEvent",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  props: {
    record: {
      required: true,
      type: Object,
    }
  },
}
</script>

