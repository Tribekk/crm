<template>
  <div class="flex mt-2">
    <button v-if="isDefault"
            @click="changeUrgencyLevel()"
            v-tooltip="'Срочная заявка будет отмечена для сотрудников банка, как приоритетная для рассмотрения'"
            class="btn btn-sm btn-outline-pending mf-2"
    >
      Ускорить рассмотрение
    </button>
    <button v-else
            @click="resetUrgencyLevel"
            class="btn btn-sm btn-outline-pending ml-2"
    >
      Отменить срочность
    </button>
  </div>
</template>

<script>

import ApiBidService from "@/js/api/Bid/BidService";
import {mapGetters} from "vuex";
import {
  UrgencyLevelEnum,
} from "@/js/api/Enums/EnumList";

export default {
  name: 'UrgencyLevel',
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    isDefault() {
      return this.bid.urgency_level === UrgencyLevelEnum.DEFAULT.getId();
    },
  },
  methods: {
    /**
     * Повысить срочность заявки
     *
     * @returns {*}
     */
    changeUrgencyLevel(level = UrgencyLevelEnum.LEVEL_01.getId()) {
      this.$loader.show();
      return ApiBidService.changeUrgencyLevel(this.bid.id, level).then(() => {
        this.bid.urgency_level = level;
      }).catch(e => {
        this.$toast.error("Произошла ошибка");
        console.error(e);
      }).finally(() => {
        this.$loader.hide();
      });
    },
    /**
     * Отменить срочность заявки
     */
    resetUrgencyLevel() {
      this.changeUrgencyLevel(UrgencyLevelEnum.DEFAULT.getId());
    },
  },
};
</script>

