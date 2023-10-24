<template>
  <router-link
    :to="{name :'bid-view', params:{id:bid.id}}"
    class="bid-item" :key="bid.id"
  >
    <div class="number-request-block">
      <bank-logo :bank-slug="bid.bank_slug"/>

      <div class="bid-label">
        <div class="number-request">
          {{ bid.number_request }}
        </div>
        <div class="principal-name">
          {{ bid.principal_full_name }}
        </div>
      </div>
    </div>
    <div class="price">
      {{ bid.final_reward | priceFormat }} ₽
    </div>
  </router-link>
</template>

<script>
import { priceFilter } from "@app/util/filters";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";

export default {
  name: "ReleasedBidItem",
  components: {BankLogo},
  props: {
    bid: {
      type: Object
    }
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
  },
}
</script>

<style scoped>

</style>
