<template>
  <div class="row">
    <div class="col-12">
      <button
        @click="copyLinkToClipboard"
        class="btn _sm _success "
      >
        Скопировать ссылку на подписание
      </button>
    </div>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import ApiBidService from "@/js/api/Bid/BidService";

export default {
  name: "SigningLink",
  props: {
    changeNumber: {
      required: true,
    },
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
  },
  methods: {
    copyLinkToClipboard() {
      this.$loader.show();
      return ApiBidService.getClientSigningHash(this.bid.id, {page: this.$route.name, changeNumber: this.changeNumber})
        .then(({link}) => {
          this.$clipboard(link);
          this.$toast.success('Ссылка скопирована в буфер обмена');
        })
        .catch(e => {
          this.$toast.error('Произошла ошибка');
          console.error(e);
        })
        .finally(() => this.$loader.hide())
    }
  }
}
</script>
