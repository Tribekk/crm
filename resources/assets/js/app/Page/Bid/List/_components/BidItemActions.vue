<template>
  <div>
    <div @click.prevent="favorite()"
         class="absolute top-6 right-3 pointer"
         v-tooltip="{ content: 'Добавить в избранное', trigger:'hover' }"
    >
      <svg-bookmark :class="{ '__active': isFavorite }" class="favorite"/>
    </div>
    <div v-if="canShare"
         @click.prevent="share()"
         class="absolute bottom-4 right-3 pointer"
         v-tooltip="{ content: 'Поделиться', trigger:'hover' }"
    >
      <svg-share class="share w-5"/>
    </div>
  </div>
</template>

<script>

import SvgBookmark from "@app/components/svg/SvgBookmark.vue";
import SvgShare from "@app/components/svg/SvgShare.vue";
import ApiBidService from "@/js/api/BidService";
import {BgTypesEnum} from "@/js/api/Enums/BgTypesEnum";

export default {
  name: 'BidItemActions',
  components: {SvgShare, SvgBookmark},
  props: {
    bid: {
      type: Object,
      required: true,
    },
  },
  computed: {
    isFavorite() {
      return this.bid.favorite ?? false;
    },
    canShare() {
      return window.navigator.canShare;
    },
    bgTypeTitle() {
      const bgType = Object.values(BgTypesEnum).find(item => item.id === parseInt(this.bid.bgType, 10));
      return bgType === undefined ? 'Не определен' : bgType.name;
    },
    link() {
      const location = window.location
      return location.protocol + '//' + location.host + '/bids/' + this.bid.id;
    },
    navigatorText() {
      return 'Заявка ' + this.bid.number
        + ' - ' + this.bgTypeTitle
        + '; Клиент ' + this.bid.principal.shortName
        + ' (' + this.bid.principal.inn + '). ';
    },
  },
  methods: {
    favorite() {
      ApiBidService.turnFavorite(this.bid.id).then(() => {
        this.bid.favorite = !this.bid.favorite;
      });
    },
    share() {
      navigator.share({
        title: 'Заявка ' + this.bid.number,
        text: this.navigatorText,
      }).catch(error => {
        console.log(error);
      });
    },
  },
}
</script>

<style lang="scss" scoped>
@import "../style";
</style>
