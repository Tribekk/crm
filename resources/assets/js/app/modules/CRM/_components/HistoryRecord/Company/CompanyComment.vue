<template>
  <div class="my-4">
    <div class="flex flex-col border p-2 comment-block">
      <div class="flex justify-space-between items-center text-gray-400">
        <div class="flex gap-3">
          <div>{{ record.createdAt | dateTimeSeconds }}</div>
          <div>{{ record.user.fio }}</div>
        </div>
      </div>
      <div class="word-break-all mt-2" v-html="record.prepareHtmlMessage" />
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import {mapGetters} from "vuex";

export default {
  name: "CompanyComment",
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
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
  },
}
</script>

