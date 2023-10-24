<template>
  <div>
    <template v-if="displayAsLink">
      <router-link
          :to="{name: 'client-bid-index-new', params: {id: this.bid.id}}"
          class="bid-number"
          target="_blank"
      >
        {{ this.bid.numberRequest }}
      </router-link>
    </template>
    <template v-else>
      <span class="bid-number">{{ this.bid.numberRequest }}</span>
    </template>
    <span v-if="bid.isAutoOffer" v-tooltip="'Автопредложение'" class="badge">A</span>
  </div>
</template>
<script>
export default {
  name: "AttachedBidNumber",
  props: {
    bid: {
      required: true,
      type: Object,
    },
    displayAsLink: {
      required: false,
      default: false,
    }
  }
}
</script>
<style scoped>
a.bid-number {
  text-decoration: underline;
}

.bid-number {
  color: rgb(var(--color-gray-500));
}
</style>
