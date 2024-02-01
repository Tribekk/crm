<template v-if="showPreparationSection">
  <div>
    <accordion :isExpanded="true">
      <div class="row">
        <div class="col-sm-12">
          <yo-validation v-slot="validation" :rules="{ required: true }">
            <yo-input
              v-model="bank"
              :has-errors="validation.hasErrors"
              label="Банк"
            />
          </yo-validation>
        </div>
      </div>
    </accordion>
  </div>
</template>

<script>

import {mapGetters} from "vuex";
import {
  BidStatusEnum,
} from "@/js/api/Enums/EnumList";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import YoValidation from "@app/components/_ui/YoValidation.vue";

export default {
  name: "PreparationSection",
  components: {YoValidation, Accordion},
  mixins: [],
  filters: {},
  data() {
    return {
      bank: null,
      reward: {
        basic_tariff_value: 2,
        basic_commission: 0,
        final_reward_percent: 50,
        final_reward: 0,
      },
      BidStatusEnum,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    showPreparationSection() {
      return this.bid.status === BidStatusEnum.STATUS_PROPOSAL_PREPARATION.id
        || this.bid.status === BidStatusEnum.STATUS_MATCHING.id;
    },
  },

  methods: {

  },
}
</script>
