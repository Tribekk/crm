<template>
  <div class="list-filter">
    <div class="flex flex-wrap gap-3">
      <filter-bid v-model="filter"/>
      <filter-principal v-model="filter"/>
      <filter-summ v-model="filter"/>
      <filter-status v-model="filter.statuses" :statusAmount="statusAmount"/>
      <filter-alleged-date-issue v-model="filter"/>
      <filter-bank v-model="filter.banks"/>
      <filter-contract-type v-model="filter.contractTypes"/>
      <filter-bid-type v-model="filter.bgTypes"/>
      <filter-purchase v-model="filter"/>
      <filter-delivery-states v-model="filter.deliveryStates" />
      <filter-urgency-level v-model="filter.urgencyLevels"/>

      <div class="cbox-tag">
        <input v-model="filter.favorite" type="checkbox" id="favorite">
        <label for="favorite">
          <svg-bookmark height="20" width="20" class="favorite __active"/>
          Избранные
        </label>
      </div>
      <div class="cbox-tag">
        <input v-model="filter.activeBid" type="checkbox" id="activeBid">
        <label for="activeBid">
          Только активные заявки
        </label>
      </div>
      <div class="cbox-tag">
        <input v-model="filter.sortByUrgency" type="checkbox" id="sortByUrgency">
        <label for="sortByUrgency">
          Сначала срочные
        </label>
      </div>
    </div>
    <div class="flex flex-wrap gap-3 mt-4">
      <div @click="$emit('applyFilter')" class="filter-element btn btn-primary">
        Применить
      </div>
      <div v-if="!isCleanSort" @click="resetSort" class="filter-button filter-button-reset">
        Сбросить сортировку
      </div>
      <div v-if="!isCleanFilters" @click="resetFilter" class="filter-button filter-button-reset">
        Сбросить фильтр
      </div>
    </div>
  </div>
</template>

<script>

import FilterContractType from "@app/Page/Bid/List/Filter/FilterContractType.vue";
import FilterBank from "@app/Page/Bid/List/Filter/FilterBank.vue";
import FilterStatus from "@app/Page/Bid/List/Filter/FilterStatus.vue";
import FilterSumm from "@app/Page/Bid/List/Filter/FilterSumm.vue";
import FilterPrincipal from "@app/Page/Bid/List/Filter/FilterPrincipal.vue";
import FilterBid from "@app/Page/Bid/List/Filter/FilterBid.vue";
import SvgBookmark from "@app/components/svg/SvgBookmark.vue";
import FilterBidType from "@app/Page/Bid/List/Filter/FilterBidType.vue";
import FilterPurchase from "@app/Page/Bid/List/Filter/FilterPurchase.vue";
import FilterAllegedDateIssue from "@app/Page/Bid/List/Filter/FilterAllegedDateIssue.vue";
import FilterDeliveryStates from "@app/Page/Bid/List/Filter/FilterDeliveryStates.vue";
import FilterUrgencyLevel from "@app/Page/Bid/List/Filter/FilterUrgencyLeve.vue";

export default {
  name: "BidsFilterBlock",
  components: {
    FilterDeliveryStates,
    FilterUrgencyLevel,
    FilterAllegedDateIssue,
    FilterPurchase,
    FilterBidType,
    SvgBookmark,
    FilterBid,
    FilterPrincipal,
    FilterSumm,
    FilterStatus,
    FilterBank,
    FilterContractType
  },
  props: {
    filter: {
      required: true,
      type: Object
    },
    statusAmount: {
      type: Array
    },
    resetSort: {
      type: Function
    },
    resetFilter: {
      type: Function
    },
    isCleanSort: {
      type: Boolean
    },
    isCleanFilters: {
      type: Boolean
    }
  },
}
</script>

<style lang="scss" scoped>


</style>
