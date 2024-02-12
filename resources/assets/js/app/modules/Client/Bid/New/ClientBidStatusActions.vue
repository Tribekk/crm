<template>
  <div>
    <template v-if="bid.status === BidStatusEnum.STATUS_DRAFT.id">
      <button
        @click="passToBank"
        class="btn btn-primary"
      >
        Направить на рассмотрение
      </button>
    </template>
    <template v-if="showClientDecline">
      <button
        @click="clientDeclineConfirm"
        class="btn btn-secondary"
      >
        Неактуальна
      </button>
    </template>
    <template v-if="bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id">
      <button
        @click="passToBank"
        class="btn btn-primary"
      >
        Вернуть с доработки
      </button>
    </template>
    <template v-else-if="bid.status === BidStatusEnum.STATUS_PROPOSAL_SENT.id">
      <button
        @click="proposalAccepted"
        class="btn btn-primary"
      >
        Принять предложение
      </button>
    </template>
    <template v-if="showRemove">
      <button
        @click="removeConfirm"
        class="btn btn-secondary"
      >
        Удалить заявку
      </button>
    </template>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import {
  BidStatusEnum,
} from "@/js/api/Enums/EnumList";
import ApiBidService from "@/js/api/Bid/BidService";
import ApiBidStatusService from "@/js/api/Bid/BidStatusService";
import NotActualModal from "@app/components/Business/Modals/NotActualModal";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "ClientBidStatusActions",
  components: {
    NotActualModal,
  },
  mixins: [],
  filters: {},
  data() {
    return {
      BidStatusEnum,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    /**
     * Доступен ли отказ клиента по заявке
     *
     * @returns {boolean}
     */
    showClientDecline() {
      return (
          this.bid.status === BidStatusEnum.STATUS_DRAFT.id
          || this.bid.status === BidStatusEnum.STATUS_PASSED_TO_BANK.id
          || this.bid.status === BidStatusEnum.STATUS_REVIEW.id
          || this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id
          || this.bid.status === BidStatusEnum.STATUS_PROPOSAL_PREPARATION.id
          || this.bid.status === BidStatusEnum.STATUS_PROPOSAL_SENT.id
      );
    },
    /**
     * Доступно ли удаление заявки
     *
     * @returns {boolean}
     */
    showRemove() {
      return !!this.bid.id
        && this.bid.status === BidStatusEnum.STATUS_DRAFT.id
        && !this.$store.getters['user/userForSign'];
    },
  },
  methods: {
    async save() {
      return ApiBidService.saveBid(this.$store.getters['bid/bid']);
    },
    /**
     * Направить на согласование (Направлено)
     *
     * @returns {*}
     */
    passToBank() {
      this.$loader.show();
      return this.save().then(() => {
        return ApiBidStatusService.passToBank(this.bid).then((status) => {
          this.$store.commit('bid/setBidStatus', status);
          this.$store.dispatch('bid/loadDocuments', this.bid.id);
        })
      }).catch(e => {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }).finally(() => this.$loader.hide());
    },
    /**
     * Одобрено (согласование)
     *
     * @returns {*}
     */
    proposalAccepted() {
      this.$loader.show();
      return ApiBidStatusService.proposalAccepted(this.bid.id).then(() => {
        this.$store.commit('bid/setBidStatus', this.BidStatusEnum.STATUS_PROPOSAL_ACCEPTED.getId());
        this.$store.dispatch('bid/loadDocuments', this.bid.id);
        this.$toast.success('Предложение принято');
      }).finally(() => this.$loader.hide());
    },
    /**
     * Отказ клиента: диалоговое окно
     */
    clientDeclineConfirm() {
      return NotActualModal.show({
        title: 'Отправка заявки в отказ',
        confirmText: 'Отправить в отказ',
        declineText: 'Отменить',
        bidId: this.bid.id,
        confirmHandler: (data) => {
          NotActualModal.hide();
          this.clientDecline(this.bid.id, data);
        },
      });
    },
    /**
     * Отказ клиента
     *
     * @param bidId
     * @param data
     * @returns {*}
     */
    clientDecline(bidId, data) {
      return ApiBidStatusService.clientDecline(bidId, data).then(() => {
        this.$router.push({name: "bid-list"});
      }).catch((error) => {
        console.error(error);
      });
    },
    /**
     * Удаление заявки: диалоговое окно
     */
    removeConfirm() {
      return ConfirmModal.show({
        title: 'Удаление заявки',
        message: 'Вы уверены, что хотите удалить заявку?',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.removed();
        },
      });
    },
    /**
     * Удаление заявки
     */
    removed() {
      return ApiBidStatusService.removed(this.bid.id).then(() => {
        this.$router.push({name: 'bid-list'});
      }).catch((error) => {
        console.error(error);
      });
    },
  },
}
</script>
