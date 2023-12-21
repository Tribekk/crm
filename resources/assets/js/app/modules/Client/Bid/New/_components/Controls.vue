<template>
  <div class="controls text-right">
    <div v-if="isEditable" class="inline">
      <yo-button
        @click="save"
        label="Сохранить"
        class-list="btn-primary w-100 sm:w-auto"
      />
    </div>
  </div>
</template>

<script>
import YoButton from "@app/components/_ui/YoButton.vue";
import {mapGetters} from "vuex";
import PageService from "@app/service/Page/PageService";
import ApiBidService from "@/js/api/Bid/BidService";

export default {
  name: "Controls",
  components: {YoButton},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isEditable: 'bid/isEditable',
      hasValidationErrorsForPage: 'bid/hasValidationErrorsForPage',
    }),
  },
  data() {
    return {
      pageService: new PageService(this.$store),
    }
  },
  methods: {
    async save() {
      return ApiBidService.saveBid(this.$store.getters['bid/bid']);
    },
  }
}
</script>

<style scoped>
.controls {
  & > * + * {
    margin-left: .5em;
  }
}
</style>
