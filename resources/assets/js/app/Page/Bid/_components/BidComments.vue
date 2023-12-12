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
          <svg-comment class="text-gray-600"/>
          <span v-if="value" class="badge-count">
            {{ value.count }}
          </span>
        </div>
        <svg-comment
          v-else
          v-tooltip="'Нет комментариев'"
          class="text-gray-200"
        />
      </div>
    </div>
  </div>
</template>

<script>

import tableFilterMixin from "@app/mixins/table-filter";
import SvgComment from "@app/components/svg/SvgComment.vue";
import moment from "moment";

export default {
  name: 'BidComments',
  mixins: [tableFilterMixin],
  props: {
    value: {
      type: [Object, null],
      default: null,
    },
  },
  components: {
    SvgComment,
  },
  computed: {
    comment() {
      return {
        content: 'Последний комментарий оставлен '
          + moment(this.value.last.createdAt).format('DD.MM.YYYY H:m:s')
          + '<br>' + this.value.last.note,
        html: true,
      }
    },
  },
};
</script>

