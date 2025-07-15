<template>
  <div>
    <div class="flex flex-col text-sm px-2">
      <div class="text-gray-400">
        <div class="flex items-top gap-3">
          <div class="flex flex-col">
            <div>{{ record.createdAt | dateTimeSeconds }}</div>
            <div class="text-gray-300">{{ record.user.fio }}</div>
          </div>
          <div>
            <div>
              <b>Компания создана</b>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";

export default {
  name: "CompanyCreated",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  props: {
    record: {
      required: true,
      type: Object,
    },
  },
}
</script>

