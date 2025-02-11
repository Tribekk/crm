<template>
  <div
    class="flex flex-col border p-2"
  >
    <div class="text-gray-400 flex gap-3">
      <div>{{ record.createdAt | dateTimeSeconds }}</div>
      <div> {{ getTitle(record) }}</div>
    </div>
    <div class="word-break-all">
      {{ record.message }}
    </div>
    <div>
      Инициатор: {{ record.user.fio }}
    </div>
  </div>
</template>

<script>
import {format} from "date-fns";
import TitleBuilder from "./TitleBuilder";

export default {
  name: "LogRecord",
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
  methods: {
    getTitle(record) {
      return TitleBuilder.build(record)
    },
  }
}
</script>
