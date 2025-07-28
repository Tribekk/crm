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
        <ui-widget-card bg="bg-gray-soft" class="w-full">
          <info-block/>
        </ui-widget-card>
      </div>

      <!-- Правая часть -->
      <div id="dealRightSection" class="right-modal-section">
        <ui-widget-card bg="bg-gray-soft" class="w-full">
          <right-block @select="selectSection"/>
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
import Vue from "vue";

export default {
  name: "Deal",
  components: {Modal, RightBlock, InfoBlock},
  computed: {
    ...mapGetters({
      userId: 'user/id',
      departmentId: 'user/departmentId',
      deal: 'deal/deal',
      dealBlueprint: 'deal/dealBlueprint',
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
    this.$store.dispatch('list/loadDepartments');
  },
  async mounted() {
    this.init()
  },
  methods: {
    ...mapActions({
      loadBoard: 'deal/loadBoard',
      newDeal: 'deal/newDeal',
      loadDeal: 'deal/loadDeal',
      loadDealMails: 'deal/loadDealMails',
      loadDealCalls: 'deal/loadDealCalls',
      loadDealHistory: 'deal/loadDealHistory',
    }),
    ...mapMutations({
      resetStore: 'deal/reset',
      fillDeal: 'deal/fillDeal',
    }),
    scrollToBottom() {
      const section = document.getElementById("dealRightSection")
      const content = section.querySelector('.ui-widget-card')
      content.scrollTop = content.scrollHeight
    },
    centrifuge() {
      const endpoint = `${import.meta.env.VITE_APP_BROADCAST_HOST || 'ws://localhost:8000'}/connection/websocket`;

      // Счетчик неудачных попыток
      let failedAttempts = 0;
      const MAX_RECONNECT_ATTEMPTS = 3; // Максимальное количество попыток

      // Конфигурация Centrifuge с обработкой ошибок
      const centrifuge = new Centrifuge(endpoint, {
        token: this.deal.tokenPublic,
        maxReconnectDelay: 10000,
        minReconnectDelay: 1000,
        reconnectAttempts: 3,
      })

      const privateChannel = centrifuge.newSubscription(`fkc:deal-${this.dealId}`, {
        token: this.deal.tokenPrivate
      })

      privateChannel.subscribe()
      privateChannel.on('publication', ({data}) => {
        this.$store.dispatch('broadcastProcess', data);
      });

      centrifuge.on('connecting', () => {
        console.log(`[centrifugo by deal] попытка подключения (${failedAttempts + 1}/${MAX_RECONNECT_ATTEMPTS})`);
      });

      centrifuge.on('connected', () => {
        console.log('[centrifugo by deal] успешное подключение');
        failedAttempts = 0;
      });

      centrifuge.on('disconnected', (ctx) => {
        console.log(`[centrifugo by deal] отключено (${ctx.code}, ${ctx.reason})`);
      });

      centrifuge.on('error', (err) => {
        console.error('[centrifugo by deal] ошибка:', err);
        failedAttempts++;

        // Если превышен лимит попыток - отключаемся
        if (failedAttempts >= MAX_RECONNECT_ATTEMPTS) {
          console.error(`[centrifugo by deal] достигнут лимит попыток (${MAX_RECONNECT_ATTEMPTS}). Отключаемся.`);
          centrifuge.disconnect();
        }
      });

      // Обработчик ошибок подписки
      privateChannel.on('error', (err) => {
        console.error('[centrifugo by deal] ошибка канала:', err);
      });

      centrifuge.connect();
    },
    init() {
      if (!this.isNewDeal) return
      const deal = this.deal;
      if (this.$route.params.company) {
        deal.company = _.cloneDeep(this.$route.params.company);
      }
      if (this.$route.params.inn) {
        deal.company.inn = this.$route.params.inn
        deal.company.entity.inn = this.$route.params.inn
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
      deal.title =  deal.company.inn ? `Сделка с ИНН ${deal.company.inn}` : 'Новая сделка';
      this.fillDeal(deal)
      console.log(this.deal)
    },
    selectSection(section) {
      if (section !== 'tasks' && section !== 'history') {
        return
      }
      this.scrollToBottom()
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
          await this.loadDeal(dealId);
          await this.loadDealMails(dealId);
          await this.loadDealCalls(dealId);
          await this.loadBoard(this.deal.board.id);
          this.loadDealHistory().then(() => this.scrollToBottom());
          this.centrifuge();
        }
      }
    },
    isNewDeal() {
      if (!this.isNewDeal) {
        return
      }
      Vue.nextTick(() => {
        this.newDeal()
        this.init();
      })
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
