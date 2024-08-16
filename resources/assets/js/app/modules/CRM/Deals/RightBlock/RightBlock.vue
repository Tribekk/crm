<template>
  <div class="p-4 flex flex-col w-full border border-gray-300 right-block">
    <div class="deal-history flex-grow-1 gap-3 flex flex-col">
      <div
        v-for="record in history"
        class="flex gap-3 flex-col"
      >
        <div
          v-if="record.event === 'comment'"
          class="flex flex-col border p-2 comment-block"
        >
          <div class="text-gray-400 flex gap-3">
            <div>{{ record.createdAt | dateTime }}</div>
            <div>{{ record.user.fio }}</div>
          </div>
          <div>
            {{ record.message }}
          </div>
        </div>

        <div v-else class="flex gap-1 p-2 flex-col">
          <div class="flex gap-3">
            <div class="text-gray-400">
              {{ record.createdAt | dateTime }}
            </div>
            <div>
              {{ record.eventTitle }}
            </div>
            <div v-if="hasContent(record)">
            <span
              @click="toggleContent(record)"
              class="text-gray-400 cursor-pointer text-decoration-underline"
            >
              {{ contentActionTitle(record) }}
            </span>
            </div>
          </div>
          <div
            v-if="isExpanded(record)"
            class="border border-gray-300 p-3"
          >
            <div v-for="(value, key) in record.content">
              <div>Изменено поле: <b>{{ key }}</b></div>
              <div class="mt-2">
                <div><span class="text-gray-400">Было:</span> {{ parseValue(value[0]) }}</div>
                <div><span class="text-gray-400">Стало:</span> {{ parseValue(value[1]) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="input-block flex gap-3">
      <yo-text
        v-model="comment"
        :disabled="isCommentingDisabled"
        class="flex-grow-2"
      />
      <button
        @click="addComment"
        :disabled="isCommentingDisabled"
        class="btn"
      >
        <svg-send class="lucide"/>
      </button>
    </div>
  </div>
</template>
<script>
import YoText from "@app/components/_ui/YoText.vue";
import {mapActions, mapGetters} from "vuex";
import {format} from "date-fns";
import SvgSend from "@app/components/svg/SvgSend.vue";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "RightBlock",
  components: {SvgSend, YoText},
  filters: {
    dateTime(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    }
  },
  computed: {
    ...mapGetters({
      deal: 'crm/currentDeal',
      history: 'crm/currentDealHistory',
    }),
    isCommentingDisabled() {
      return !this.deal.id;
    },
  },
  data() {
    return {
      comment: null,
      expandedRecords: [],
    }
  },
  created() {
    if (this.deal.id) {
      this.loadCurrentDealHistory();
    }
  },
  methods: {
    ...mapActions({
      loadCurrentDealHistory: 'crm/loadCurrentDealHistory',
    }),
    hasContent(record) {
      return Object.values(record.content).length > 0;
    },
    toggleContent(record) {
      if (this.expandedRecords.includes(record.id)) {
        const index = this.expandedRecords.findIndex(item => item === record.id)
        this.expandedRecords.splice(index, 1)
      } else {
        this.expandedRecords.push(record.id);
      }
    },
    contentActionTitle(record) {
      return this.isExpanded(record) ? 'Свернуть' : 'Развернуть'
    },
    isExpanded(record) {
      return this.expandedRecords.includes(record.id);
    },
    addComment() {
      return CrmService.addDealComment(this.deal.id, this.comment)
        .then(() => this.loadCurrentDealHistory())
    },
    parseValue(value) {
      if (value === null || value === undefined) {
        return 'Нет данных'
      }
      if (typeof value === 'boolean') {
        return value ? 'Да' : 'Нет'
      }
      if (String(value).trim() === '') {
        return 'Нет данных'
      }
      return value
    },
  }
}
</script>
<style scoped lang="scss">
.right-block {
  background: rgb(var(--color-gray-50));
}

.comment-block {
  background: rgb(var(--color-white));
}
</style>
