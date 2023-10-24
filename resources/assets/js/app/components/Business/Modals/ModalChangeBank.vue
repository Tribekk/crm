<template>
  <modal ref="modalChangeBank">
    <template v-slot:title>
      Выбрать другое предложение
    </template>
    <template v-slot:body>
      <div v-if="activeLog">
        <div v-if="activeLog" class="flex flex-wrap">
        <div
          v-for="log in activeLog.logs"
          :key="log.bankSlug"
          class="mb-3 card p-3 me-2"
        >
          <div class="flex flex-1">
            <bank-logo :bank-slug="log.bankSlug" class="me-2"/>
            <b>{{ getBankName(log.bankSlug) }}</b>
          </div>
          <div>
            <small class="me-4">Комиссия:</small>
            <b>{{ log.response.commission.basicCommission | priceFormat }}</b> ₽

          </div>
          <div>
            <small class="me-4">КВ:</small>
            <b>{{ log.rates.rewardPercent }}</b> %
          </div>
          <button
            v-if="log.bankSlug !== activeLog.bid.bankSlug"
            @click="changeBank(log)"
            class="btn  _outline-secondary _sm"
          >
            Выбрать
          </button>
        </div>
        </div>
        <hr class="mt-2 mb-2"/>

        <div>
          <div class="flex">
            <bank-logo :bank-slug="'rejectedBank'" class="me-2"/>
            Индивидуальное рассмотрение
            <button
              @click="changeToAbandoned"
              class="btn  _outline-secondary ms-4 _sm"
            >
              Выбрать
            </button>
          </div>
          <div>
            <small>В банках-партнёрах, не интегрированных на платформу</small>
          </div>

        </div>

      </div>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiLogFilingService from "@/js/api/LogFilingService";
import { BankSlugsEnum } from "@/js/api/Enums/BankSlugEnum";
import { priceFilter } from "@app/util/filters";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import ApiBidService from "@/js/api/BidService";
import BankService from "@app/service/Bank/BankService";

export default {
  name: "ModalChangeBank",
  components: {BankLogo, Modal},
  props: ['bidId'],
  data() {
    return {
      activeLog: null,
      creating: false,
      bankService: new BankService(this.$store),
    }
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
  },
  methods: {
    show() {
      this.$refs.modalChangeBank.show()
    },
    async loadLog() {
      this.activeLog = null;
      console.log('loadLog');
      ApiLogFilingService.getSuccessByBidId(this.bidId)
        .then(res => {
          console.log('load ');
          console.log(res);
          this.activeLog = res;
        })
    },
    async changeBank(log) {
      this.$loader.show();
      await ApiLogFilingService.applyLog(log.id)
        .then(() => {
          this.$toast.success('Выбрано предложение банка ' + this.getBankName(log.bankSlug))
          this.$refs.modalChangeBank.hide()
          this.$emit('changeBank');
        })
        .catch(() => {
          this.$toast.error('Не удалось сменить банк')
        });
      this.$loader.hide();
    },
    getBankName(slug) {
      if (!slug) return 'YoFin';
      return Object.values(BankSlugsEnum).find(item => {
        return item.slug === slug
      }).title
    },

    changeToAbandoned() {
      ApiBidService.upload(this.bidId, 'rejectedBank', true)
        .then(result => {
          console.log(result);
          this.selectOffer('rejectedBank', true, result.bids[0].id);
        })
    },
    async selectOffer(selectedBank, abandoned, bidId) {
      this.$loader.show();
      const data = await ApiBidService.selectOffer(bidId, {
        bankSlug: selectedBank,
        abandoned: abandoned
      });
      if (data) {
        this.$loader.hide();
        const desiredIndexPage = this.bankService.getAnketaEntryPage(selectedBank)
        this.$router.push({name: desiredIndexPage, params: {id: bidId}});
      }
    },

  },
  watch: {
    bidId() {
      this.loadLog();
    }
  }
}
</script>

<style lang="scss" scoped>

</style>
