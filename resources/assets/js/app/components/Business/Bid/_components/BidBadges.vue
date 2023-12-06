<template>
  <span class="bid-badges">
    <span v-if="bid.auto_offer" v-tooltip="'Автопредложение'" class="badge">A</span>
    <span v-if="isMultiBid" v-tooltip="'Групповая заявка'" class="badge">ГР</span>
    <span v-if="showUrgencyLevelBadge" v-tooltip="urgencyLevelTooltip" :class="urgencyLevelBadgeClass" class="badge urgency-badge">СР</span>
  </span>
</template>

<script>
import {mapGetters} from "vuex";
import {UrgencyLevelEnum} from '@/js/api/Enums/EnumList';

export default {
  name: "BidBadges",
  computed: {
    ...mapGetters({bid: 'bid/bid'}),
    isMultiBid() {
      return !!this.bid.multibid_group;
    },
    showUrgencyLevelBadge() {
      return this.bid.urgency_level !== UrgencyLevelEnum.DEFAULT.id;
    },
    urgencyLevelTooltip() {
      return UrgencyLevelEnum.from(this.bid.urgency_level).title;
    },
    urgencyLevelBadgeClass() {
      const level = UrgencyLevelEnum.from(this.bid.urgency_level);
      if (level.equals(UrgencyLevelEnum.LEVEL_01)) {
        return 'urgency-level-01';
      }
      if (level.equals(UrgencyLevelEnum.LEVEL_02)) {
        return 'urgency-level-02';
      }
      if (level.equals(UrgencyLevelEnum.LEVEL_03)) {
        return 'urgency-level-03';
      }
      return '';
    },
  }
}
</script>

<style scoped lang="scss">
.bid-badges {
  vertical-align: text-top;
}
</style>
