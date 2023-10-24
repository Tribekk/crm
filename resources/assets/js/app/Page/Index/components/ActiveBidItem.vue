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

  </router-link>
</template>

<script>
import { priceFilter } from "@app/util/filters";
import { getBidStatusesTitle } from "@/js/api/Enums/BidStatusesEnum";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";

export default {
  name: "ActiveBidItem",
  components: {BankLogo},
  props: {
    bid: {
      type: Object
    }
  },
  methods: {
    getBidStatusesTitle,
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
  },
}
</script>

<style lang="scss" scoped>
.bid-item {
  display: flex;
  width: 100%;
  flex-direction: row;
  justify-content: space-between;
  margin-bottom: 12px;
  color: var(--color-gray-600);
  align-items: center;

  .number-request-block {
    display: flex;
    align-items: center;

    .bid-label {
      margin-left: 15px;

      .number-request {
        font-size: 16px;
        font-weight: 500;
      }

      .principal-name {
        font-size: 12px;
      }
    }
  }

  .price {
    font-weight: 600;
  }
}
</style>
