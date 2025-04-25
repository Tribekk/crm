<template>
  <div class="flex gap-1 p-2 flex-col event-block">
    <div class="flex gap-3">
      <div class="text-gray-400">
        {{ record.createdAt | dateTimeSeconds }}
      </div>
      <div>
        {{ record.eventTitle }}
      </div>
      <div v-if="hasContent(record)">
        <span
          class="text-gray-400 cursor-pointer text-decoration-underline"
          @click="toggleContent(record)"
        >
          {{ contentActionTitle(record) }}
        </span>
      </div>
    </div>
    <div v-if="isExpanded(record)" class="border border-gray-300 p-3">
      <div v-for="(value, key) in record.content" class="mt-3">
        <div>Изменено поле: <b>{{ key }}</b></div>
        <div class="mt-1">
          <div><span class="text-gray-400">Было:</span> {{ value[0] | valueFilter }}</div>
          <div><span class="text-gray-400">Стало:</span> {{ value[1] | valueFilter }}</div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";

export default {
  name: "Event",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
    valueFilter(value) {
      if (value === null || value === undefined) return 'Нет данных'
      if (typeof value === 'boolean') return value ? 'Да' : 'Нет'
      if (String(value).trim() === '') return 'Нет данных'
      return value
    }
  },
  data() {
    return {
      expandedRecords: [],
    }
  },
  props: {
    record: {
      required: true,
      type: Object,
    }
  },
  methods: {
    hasContent(record) {
      return Object.values(record.content).length > 0;
    },
    contentActionTitle(record) {
      return this.isExpanded(record) ? 'Свернуть' : 'Развернуть'
    },
    isExpanded(record) {
      return this.expandedRecords.includes(record.id);
    },
    toggleContent(record) {
      if (this.expandedRecords.includes(record.id)) {
        const index = this.expandedRecords.findIndex(item => item === record.id)
        this.expandedRecords.splice(index, 1)
      } else {
        this.expandedRecords.push(record.id);
      }
    },
  }
}
</script>

