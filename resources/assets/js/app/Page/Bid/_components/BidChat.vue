<template>
  <div>
    <div class="text-sm text-center mt-4">
      <div
        class="cursor-pointer"
      >
        <div
          v-if="value"
          class="badge-count-container"
          v-tooltip="comment"
        >
          <svg-chat class="text-gray-600"/>
          <span v-if="value" class="badge-count">
            {{ value.count }}
          </span>
        </div>
        <svg-chat
          v-else
          v-tooltip="'Нет новых сообщений'"
          class="text-gray-200"
        />
      </div>
    </div>
  </div>
</template>

<script>

import moment from "moment";
import SvgChat from "@app/components/svg/SvgChat.vue";

export default {
  name: 'BidChat',
  props: {
    value: {
      type: [Object, null],
      default: null,
    },
  },
  components: {
    SvgChat,
  },
  computed: {
    comment() {
      return {
        content: 'Последнее сообщение оставлено '
          + moment(this.value.last.created_at).format('DD.MM.YYYY H:m:s')
          + '<br>' + this.value.last.message_text,
        html: true,
      }
    },
  },
};
</script>

