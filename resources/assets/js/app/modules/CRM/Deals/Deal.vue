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

export default {
  name: "Deal",
  components: {Modal, RightBlock, InfoBlock},
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      isDealLoaded: 'deal/isDealLoaded',
      hasPreviousPage: 'hasPreviousPage',
      isTaskTypesLoaded: 'tasks/isTypesLoaded',
      userGroupByDepartment: 'list/userGroupByDepartment',
    }),
    dealId() {
      return this.$route.params.id
    },
    isNewDeal() {
      return this.$route.name === 'crm-deal-create'
    },
    shouldDisplayDeal() {
      return this.isDealLoaded
        && this.isTaskTypesLoaded
    },
  },
  created() {
    this.$store.dispatch('list/loadDepartments')
    this.loadTaskTypes()
  },
  async mounted() {
    this.$refs.dealModal.show()
    this.fillDealFromBlueprint()
  },
  methods: {
    ...mapActions({
      loadBoard: 'deal/loadBoard',
      loadDeal: 'deal/loadDeal',
      loadDealMails: 'deal/loadDealMails',
      loadDealCalls: 'deal/loadDealCalls',
      loadTaskTypes: 'tasks/loadTypes',
    }),
    ...mapMutations({
      fillDealFromBlueprint: 'deal/fillDealFromBlueprint',
      resetStore: 'deal/reset',
    }),
    hide() {
      this.$refs.dealModal.hide();
    },
    onHideDeal() {
      this.$router.go(-1)
    },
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