<template>
  <div class="h-full">
    <modal
      ref="dealModal"
      :clickOutside="false"
      :scrollable="false"
      class="no-padding"
      position="right"
      size="full"
      @hide="onHideDeal"
    >
      <template v-slot:body>
        <div v-if="shouldDisplayDeal" class="flex h-full">
          <button @click.prevent="hide" v-tooltip="'Закрыть окно'" class="close-modal">
            <i class="pi pi-times"/>
          </button>
          <info-block/>
          <right-block/>
        </div>
      </template>
    </modal>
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
      isBoardLoaded: 'deal/isBoardLoaded',
      hasPreviousPage: 'hasPreviousPage',
      isTaskTypesLoaded: 'tasks/isTypesLoaded',
    }),
    dealId() {
      return this.$route.params.id
    },
    boardId() {
      if (this.isNewDeal) {
        return this.$route.query.boardId
      }
      return this.deal.board.id
    },
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
    shouldDisplayDeal() {
      return this.isDealLoaded
        && this.isBoardLoaded
        && this.isTaskTypesLoaded
    },
  },
  created() {
    this.loadDepartments()
    this.loadTaskTypes()
    this.loadTaskAssignableUsers()
  },
  async mounted() {
    this.$refs.dealModal.show()
    if (this.isNewDeal) {
      await this.loadBoard(this.boardId)
      this.fillDealFromBlueprint()
    }
  },
  methods: {
    ...mapActions({
      loadBoard: 'deal/loadBoard',
      loadDeal: 'deal/loadDeal',
      loadDepartments: 'loadDepartments',
      loadDealMails: 'deal/loadDealMails',
      loadDealCalls: 'deal/loadDealCalls',
      loadTaskTypes: 'tasks/loadTypes',
      loadTaskAssignableUsers: 'tasks/loadAssignableUsers',
    }),
    ...mapMutations({
      fillDealFromBlueprint: 'deal/fillDealFromBlueprint',
      resetStore: 'deal/reset',
    }),
    hide() {
      this.$refs.dealModal.hide();
    },
    onHideDeal() {
      if (this.hasPreviousPage) {
        this.$router.go(-1)
      } else {
        this.$router.push({name: 'crm-deal-board', params: {id: this.boardId}})
      }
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
          await this.loadBoard(this.boardId)
          this.centrifuge();
        }
      }
    }
  }
}
</script>
<style lang="scss" scoped>
@import "@app/styles/overlay-modal";
</style>
