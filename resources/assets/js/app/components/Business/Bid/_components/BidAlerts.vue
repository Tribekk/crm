<template>
  <div>
    <div
      v-if="hasDuplicates && draftStatus"
      class="alert alert-secondary"
    >
      <div>
        Обратите внимание!
        Аналогичная заявка создана другим агентом.
      </div>
      <div class="mt-2">
        В работу будет принята первая переданная в банк.
      </div>
    </div>
    <div
      v-if="returnedToRework"
      class="alert alert-danger flex flex-col"
    >
      <span>
        <b>Заявка возвращена на доработку: </b>
        <span v-html="bid.extended.bank_comment"></span>
      </span>

      <yo-button
        v-if="showEditModeButton"
        @click="editModeButtonClick"
        :label="toggleEditButtonLabel"
        :class="editModeButtonClassList"
        class="w-max mt-4"
      />
    </div>
    <div
      v-if="hasAgentComment"
      class="alert alert-secondary"
    >
      <span>
        <b>Комментарий агента: </b>
        <span v-html="bid.extended.agent_comment"></span>
      </span>
    </div>
    <div
      v-if="declinedStatus"
      class="alert alert-danger"
    >
      <b>Отказ Банка: </b>
      <span v-if="bid.reasons_refusal">
          <span v-html="bid.reasons_refusal" />
      </span>
    </div>
    <div
      v-else-if="hasScoringErrors"
      class="alert alert-danger"
    >
      <b>Ответ Банка: </b>
      <template v-if="hasScoringErrors">
        <span v-html="bid.scoringErrors.join('; ')" />
      </template>
    </div>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import {BidProcessingStatusEnum, BidStatusEnum} from "@/js/api/Enums/EnumList";
import ApiBidService from "@/js/api/BidService";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import YoButton from "@app/components/_ui/YoButton.vue";

export default {
  name: "BidAlerts",
  components: {YoButton},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isMultiBankMasterBid: 'bid/isMultiBankMasterBid',
      isEditable: 'bid/isEditable'
    }),
    hasAgentComment() {
      return !!this.bid.extended.agent_comment;
    },
    returnedToRework() {
      return this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id;
    },
    draftStatus() {
      return this.bid.status === BidStatusEnum.STATUS_DRAFT.id;
    },
    declinedStatus() {
      return this.bid.status === BidStatusEnum.STATUS_BANK_DECLINED.id || this.bid.status === BidStatusEnum.STATUS_PRESCORE_DECLINED.id;
    },
    showEditModeButton() {
      return this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.getId()
        && BidProcessingStatusEnum.from(this.bid.processing_status).equals(BidProcessingStatusEnum.REFILLING);
    },

    toggleEditButtonLabel() {
      if (this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.getId()) {
        if (this.isEditable) {
          return 'Возобновить режим чтения';
        }
      }
      return 'Изменить анкету';
    },

    hasScoringErrors() {
      return this.bid.scoringErrors.length;
    },

    editModeButtonClassList() {
      return {
        'btn-sm': true,
        'btn-warning': !this.isEditable,
        'btn-outline-primary': this.isEditable,
      }
    },
  },
  data() {
    return {
      hasDuplicates: false,
    }
  },
  created() {
    this.checkDraftDuplicates();
  },
  methods: {
    checkDraftDuplicates() {
      return ApiBidService.checkDraftDuplicates(this.bid.id)
        .then(hasDuplicates => {
          this.hasDuplicates = hasDuplicates;
        });
    },
    editModeButtonClick() {
      if (!this.isEditable) {
        return this.confirmEditMode();
      }
      this.toggleEditMode();
    },

    confirmEditMode() {
      if (this.isEditable) {
        return;
      }
      const message = `Вы переходите в режим редактирования заявки. В этом режиме данные заявки будут обновлены.
        Вы уверены, что хотите перевести заявку в режим редактирования?`;

      return ConfirmModal.show({
        title: 'Режим редактирования',
        message,
        confirmHandler: () => {
          ConfirmModal.hide();
          this.toggleEditMode();
        },
        confirmText: 'Да, редактировать заявку',
        declineText: 'Нет',
      });
    },

    toggleEditMode() {
      this.$store.commit('bid/toggleEditableMode', !this.isEditable);
    },
  }
}
</script>

<style scoped>

</style>
