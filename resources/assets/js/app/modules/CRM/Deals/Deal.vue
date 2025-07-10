<template>
  <div class="deal-page">
    <div class="layout">
      <button
        @click.prevent="$router.back()"
        v-tooltip="'Закрыть окно'"
        class="hide-button"
      >
        <i class="pi pi-times"/>
      </button>

      <!-- Левая часть -->
      <div class="left-modal-section">
        <ui-widget-card bg="bg-gray-soft" class="w-full h-full">
          <info-block/>
        </ui-widget-card>
      </div>

      <!-- Правая часть -->
      <div class="right-modal-section">
        <ui-widget-card bg="bg-gray-soft" class="w-full h-full">
          <right-block/>
        </ui-widget-card>
      </div>
    </div>
  </div>
</template>
<script>
import InfoBlock from "./InfoBlock/InfoBlock.vue";
import RightBlock from "./RightBlock/RightBlock.vue";
import {mapActions, mapGetters, mapMutations} from "vuex";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import {Centrifuge} from "centrifuge";
import _ from "lodash";

export default {
  name: "Deal",
  components: {Modal, RightBlock, InfoBlock},
  computed: {
    ...mapGetters({
      userId: 'user/id',
      departmentId: 'user/departmentId',
      deal: 'deal/deal',
      isDealLoaded: 'deal/isDealLoaded',
      hasPreviousPage: 'hasPreviousPage',
      userGroupByDepartment: 'list/userGroupByDepartment',
    }),
    dealId() {
      return this.$route.params.id
    },
    isNewDeal() {
      return this.$route.name === 'crm-deal-create'
    },
  },
  created() {
    this.$store.dispatch('list/loadDepartments')
  },
  async mounted() {
    this.fillDealFromBlueprint()
    this.init()
  },
  methods: {
    ...mapActions({
      loadBoard: 'deal/loadBoard',
      loadDeal: 'deal/loadDeal',
      loadDealMails: 'deal/loadDealMails',
      loadDealCalls: 'deal/loadDealCalls',
    }),
    ...mapMutations({
      fillDealFromBlueprint: 'deal/fillDealFromBlueprint',
      resetStore: 'deal/reset',
      fillDeal: 'deal/fillDeal',
    }),
    centrifuge() {
      const endpoint = `${import.meta.env.VITE_APP_BROADCAST_HOST || 'ws://localhost:8000'}/connection/websocket`
      const centrifuge = new Centrifuge(endpoint, {
        token: this.deal.tokenPublic
      })
      const privateChannel = centrifuge.newSubscription(`fkc:deal-${this.dealId}`, {
        token: this.deal.tokenPrivate
      })
      privateChannel.subscribe()
      privateChannel.on('publication', ({data}) => {
        this.$store.dispatch('broadcastProcess', data);
      });
      centrifuge.connect();
    },
    init() {
      if (!this.isNewDeal) return
      const deal = _.cloneDeep(this.deal);
      if (this.$route.params.company) {
        deal.company = _.cloneDeep(this.$route.params.company);
      }
      deal.title = this.$route.params.title ?? deal.title;
      deal.productType = this.$route.params.productType ?? deal.productType;
      deal.execSum = this.$route.params.execSum ?? deal.execSum;
      deal.purchaseLink = this.$route.params.purchaseLink ?? deal.purchaseLink;
      deal.purchaseNumber = this.$route.params.purchaseNumber ?? deal.purchaseNumber;
      deal.procurementObject = this.$route.params.procurementObject ?? deal.procurementObject;
      deal.responsibleUser =  { id: this.userId };
      deal.manager =  { id: this.userId };
      deal.department =  { id: this.departmentId };
      this.fillDeal(deal)
      console.log(deal)
    },
  },
  beforeDestroy() {
    this.resetStore()
  },
  watch: {
    dealId: {
      immediate: true,
      async handler(dealId) {
        if (!this.isNewDeal && dealId) {
          await this.loadDeal(dealId)
          await this.loadDealMails(dealId)
          await this.loadDealCalls(dealId)
          await this.loadBoard(this.deal.board.id)
          this.centrifuge();
        }
      }
    }
  }
}
</script>
<style lang="scss">
@import "@app/components/_ui/Modals/Modal/modal-card-style";
</style>

<script setup>
import UiWidgetCard from "@app/components/_ui/redesign/UiWidgetCard.vue";
</script>

 <style lang="scss">
.app-header-wrapper {
    margin-bottom: 50px !important;
}
.page-content:has(.deal-page) {
  padding-left: 0 !important;
}
</style>
