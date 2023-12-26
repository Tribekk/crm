<template>
  <router-link :to="route" :key="bid.id" class="hide-link">
    <div class="row">
      <div class="col-12">
        <b>{{ bid.number_request }}</b>
      </div>
      <div class="col-12">
        {{ bid.principal_short_name }}
      </div>
    </div>
    <div v-if="bid.release_date" class="row">
      <div class="col-12 text-right form-group">
        <label class="text-gray-400">Выдана</label>
      </div>
      <div class="col-12 text-right form-group">
        <label class="text-gray-400">{{ bid.release_date | dateFormat }}</label>
      </div>
    </div>
  </router-link>
</template>

<script>

import {format, parseISO} from "date-fns";

export default {
  name: "ActiveBidItem",
  props: {
    bid: {
      type: Object
    }
  },
  filters: {
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yy HH:mm');
    },
  },
  computed: {
    route() {
      return this.$store.getters['user/isEmployee'] ? { name: 'manager-bid', params: { id: this.bid.id } }
        : { name: 'client-bid-new', params: { id: this.bid.id } };
    },
  },
}
</script>

