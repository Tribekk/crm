<template>
  <div>
    <template v-if="canReview">
      <button
        @click="goToReview"
        class="btn btn-primary"
      >
        Взять в рассмотрение
      </button>
    </template>
    <template v-if="bid.status === BidStatusEnum.STATUS_REVIEW.id || bid.status === BidStatusEnum.STATUS_MATCHING.id">
      <button
        @click="proposalPreparation"
        class="btn btn-primary"
      >
        Подготовка
      </button>
    </template>
    <template v-if="showProposalSent">
      <span v-tooltip="tooltipProposalSent">
      <button
        @click="proposalSent"
        class="btn btn-primary"
        :disabled="disabledProposalSent"
      >
        Одобрить заявку
      </button>
      </span>
    </template>
    <template v-if="bid.status === BidStatusEnum.STATUS_PROPOSAL_ACCEPTED.id">
      <span v-tooltip="tooltipReleased">
        <button
          @click="released"
          class="btn btn-primary"
          :disabled="disabledReleased"
        >
          Выдана
        </button>
      </span>
    </template>
    <template v-if="showReturnedToReworkConfirm">
      <button
        @click="returnedToReworkConfirm"
        class="btn btn-outline-warning"
      >
        На доработку
      </button>
    </template>
    <template v-if="showReviewConfirm">
      <button
        @click="goToReviewConfirm"
        class="btn btn-outline-warning"
      >
        Вернуть с доработки
      </button>
    </template>
    <template
      v-if="showDeclinedBid"
      v-tooltip="{ content: showDeclinedBid ? 'Отправить в отказ' : 'Недоступно в текущем статусе' }"
    >
      <button
        @click="declineConfirm"
        class="btn btn-outline-danger"
      >
        Отказ
      </button>
    </template>
    <template
      v-if="showDeclinedBid"
      v-tooltip="{ content: showDeclinedBid ? 'Заявка неактуальна' : 'Недоступно в текущем статусе' }"
    >
      <button
        @click="notActualConfirm"
        class="btn btn-outline-danger"
      >
        Отказ клиента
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
    <template v-if="isVerifyButtonEnabled">
      <button
        @click="verificationPassed"
        class="btn btn-primary"
      >
        Верификация пройдена
      </button>
    </template>
  </div>
</template>

<script>

import {mapGetters} from "vuex";
import {
  BidStatusEnum,
} from "@/js/api/Enums/EnumList";
import ApiBidService from "@/js/api/BidService";
import ApiBidStatusService from "@/js/api/Bid/BidStatusService";
import ReturnedToReworkModal from "@app/components/Business/Modals/ReturnedToReworkModal";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import NotActualModal from "@app/components/Business/Modals/NotActualModal";
import DeclineModal from "@app/components/Business/Modals/DeclineModal";

export default {
  name: "ManagerBidStatusActions",
  components: {},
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
      packages: 'bid/packages',
      offers: 'bid/offers',
    }),
    offerDocuments() {
      if (!this.packages.offer) {
        return [];
      }
      return this.packages.offer.filter(document => document.isRequired && !document.uploaded);
    },
    issueDocuments() {
      if (!this.packages.issue) {
        return [];
      }
      return this.packages.issue.filter(document => document.isRequired && !document.uploaded);
    },
    showReturnedToReworkConfirm() {
      return this.bid.status === this.BidStatusEnum.STATUS_REVIEW.id
        || this.bid.status === this.BidStatusEnum.STATUS_PROPOSAL_PREPARATION.id
        || this.bid.status === this.BidStatusEnum.STATUS_MATCHING.id;
    },
    showReviewConfirm() {
      return this.bid.status === this.BidStatusEnum.STATUS_RETURNED_TO_REWORK.id;
    },
    showProposalSent() {
      return this.bid.status === BidStatusEnum.STATUS_PROPOSAL_PREPARATION.id
        || this.bid.status === BidStatusEnum.STATUS_MATCHING.id;
    },
    tooltipProposalSent() {
      if (!this.bid.extended.verification_passed) {
        return 'Необходимо верифицировать заявку';
      }
      if (this.offerDocuments.length !== 0) {
        return 'Необходимо загрузить документы предложения';
      }
      if (!this.offers || this.offers.length === 0) {
        return 'Необходимо добавить хотя бы одно предложение';
      }
      if (!!this.offers.find(offer => !offer.bank_id)) {
        return 'Необходимо указать банк для всех предложений';
      }
      if (!!this.offers.find(offer => !offer.tariff_value)) {
        return 'Необходимо указать ставку банка для всех предложений';
      }
      if (!!this.offers.find(offer => !offer.reward_percent)) {
        return 'Необходимо указать КВ агента для всех предложений';
      }
      return null;
    },
    disabledProposalSent() {
      return !!this.tooltipProposalSent;
    },
    tooltipReleased() {
      if (this.issueDocuments.length !== 0) {
        return 'Необходимо загрузить документы гарантии';
      }
      return null;
    },
    disabledReleased() {
      return !!this.tooltipReleased;
    },
    /**
     * Доступность "Отказ"
     */
    showDeclinedBid() {
      return this.bid.status === this.BidStatusEnum.STATUS_REVIEW.id
        || this.bid.status === this.BidStatusEnum.STATUS_PROPOSAL_PREPARATION.id
        || this.bid.status === this.BidStatusEnum.STATUS_PROPOSAL_ACCEPTED.id;
    },
    /**
     * Видимость "Верификация пройдена"
     *
     * @returns {boolean}
     */
    isVerifyButtonEnabled() {
      return !this.bid.extended.verification_passed;
    },
    /**
     * Доступность "В рассмотрение"
     */
    canReview() {
      return [
        this.BidStatusEnum.STATUS_PASSED_TO_BANK.id,
        this.BidStatusEnum.STATUS_CLIENT_DECLINED.id,
        this.BidStatusEnum.STATUS_BANK_DECLINED.id,
      ].includes(this.bid.status);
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
    /**
     * Взять в рассмотрение
     *
     * @returns {*}
     */
    goToReview() {
      return ApiBidStatusService.review(this.bid.id).then(() => {
        this.$store.commit('bid/setBidStatus', this.BidStatusEnum.STATUS_REVIEW.getId());
        this.$store.dispatch('bid/loadDocuments', this.bid.id);
        this.$toast.success('Заявка взята в рассмотрение');
      }).finally(() => this.$loader.hide());
    },
    /**
     * Подготовка
     *
     * @returns {*}
     */
    proposalPreparation() {
      return ApiBidStatusService.proposalPreparation(this.bid.id).then(() => {
        this.$store.commit('bid/setBidStatus', this.BidStatusEnum.STATUS_PROPOSAL_PREPARATION.getId());
        this.$store.dispatch('bid/loadDocuments', this.bid.id);
        this.$toast.success('Подготовка заявки');
      }).finally(() => this.$loader.hide());
    },
    /**
     * Одобрено (согласование)
     *
     * @returns {*}
     */
    proposalSent() {
      return ApiBidStatusService.proposalSent(this.bid.id).then(() => {
        this.$store.commit('bid/setBidStatus', this.BidStatusEnum.STATUS_PROPOSAL_SENT.getId());
        this.$store.dispatch('bid/loadDocuments', this.bid.id);
        this.$toast.success('Заявка одобрена');
      }).finally(() => this.$loader.hide());
    },
    /**
     * Выдана
     *
     * @returns {*}
     */
    released() {
      return ApiBidStatusService.released(this.bid.id).then(() => {
        this.$store.commit('bid/setBidStatus', this.BidStatusEnum.STATUS_RELEASED.getId());
        this.$store.dispatch('bid/loadDocuments', this.bid.id);
        this.$toast.success('Выдана');
      }).finally(() => this.$loader.hide());
    },
    /**
     * Диалог: вернуть в доработку
     *
     * @returns {null}
     */
    returnedToReworkConfirm() {
      return ReturnedToReworkModal.show({
        title: "Отправка заявки на доработку",
        confirmText: "Отправить на доработку",
        declineText: "Отменить",
        bidId: this.bid.id,
        confirmHandler: (data) => {
          ReturnedToReworkModal.hide();
          this.returnedToRework(data);
        },
      });
    },
    /**
     * Вернуть в доработку
     *
     * @param comment
     * @returns {*}
     */
    returnedToRework(comment) {
      return ApiBidStatusService.returnedToRework(this.bid.id, comment).then(() => {
        this.$router.push({name: "manager-bid-list"});
      }).catch((error) => {
        console.error(error);
      });
    },
    /**
     * Диалог: вернуть в доработки
     *
     * @returns {null}
     */
    goToReviewConfirm() {
      return ConfirmModal.show({
        title: "Возврат с доработки",
        message: "Вы уверены, что хотите вернуть заявку с доработки?",
        confirmText: "Да, вернуть на рассмотрение",
        confirmHandler: () => {
          ConfirmModal.hide();
          this.goToReview();
        },
      });
    },
    /**
     * Диалог: отказ
     *
     * @returns {null}
     */
    declineConfirm() {
      return DeclineModal.show({
        title: "Отказ по заявке",
        confirmText: "Отправить в отказ",
        declineText: "Отменить",
        bidId: this.bid.id,
        confirmHandler: (reason) => {
          DeclineModal.hide();
          this.decline(reason);
        },
      });
    },
    /**
     * Отказ
     *
     * @param reason
     * @returns {*}
     */
    decline(reason) {
      return ApiBidStatusService.decline(this.bid.id, reason).then(() => {
        this.$store.commit('bid/setBidStatus', this.BidStatusEnum.STATUS_BANK_DECLINED.getId());
        this.$store.dispatch('bid/loadDocuments', this.bid.id);
        this.$toast.success('Заявка отправлена в "Отказ"');
      }).finally(() => this.$loader.hide());
    },
    /**
     * Диалог: отказ клиента
     *
     * @returns {null}
     */
    notActualConfirm() {
      return NotActualModal.show({
        title: "Заявка неактуальна",
        confirmText: "Неактуально",
        declineText: "Отменить",
        bidId: this.bid.id,
        confirmHandler: (data) => {
          NotActualModal.hide();
          this.notActual(data);
        },
      });
    },
    /**
     * Отказ клиента
     *
     * @param data
     * @returns {*}
     */
    notActual(data) {
      return ApiBidStatusService.clientDecline(this.bid.id, data).then(() => {
        this.$router.push({name: "manager-bid-list"});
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
    /**
     * Верификация пройдена
     *
     * @returns {*}
     */
    verificationPassed() {
      return ApiBidService.verificationPassed(this.bid.id).then(() => {
        this.$store.commit('bid/bidVerificationPassed');
        this.$toast.success('Верификация пройдена');
      }).finally(() => this.$loader.hide());
    }
  },
}
</script>
