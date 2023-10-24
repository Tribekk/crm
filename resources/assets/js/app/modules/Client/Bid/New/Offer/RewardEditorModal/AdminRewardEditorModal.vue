<template>
  <modal @hide="onModalHide" ref="rewardEditorModal" :size="modalSize">

    <template v-slot:title>
      Комиссия
    </template>

    <template v-slot:body>
      <div v-if="$store.getters['user/isAdmin'] && bid.agreeStock" class="alert alert-info">
        Агент готов участвовать в ации
      </div>

      <div class="intro-y box p-4 flex flex-col sm:flex-row gap-4 mb-4">
        <div class="truncate sm:whitespace-normal flex items-center bid-info-item">
          <div
            class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-rub/>
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Сумма заявки
            </h6>
            <h6 class="font-medium text-lg">
              {{ bid.extended.exec_sum | priceFormat }}
            </h6>
          </div>
        </div>

        <div class="truncate sm:whitespace-normal flex items-center xl:mt-0 bid-info-item">
          <div
            class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-calendar/>
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Срок
            </h6>
            <h6 class="font-medium text-lg">
              {{ bid.bg_days | daysFormat }}
            </h6>
          </div>
        </div>
        <div v-if="$store.getters['user/hasPermission'](['commission.change-rate'])" class="truncate ml-auto">
          <button
            @click="$refs.changeAgentRateModal.show()"
            class="btn btn-primary h-auto text-gray-700 w-100 btn-lg"
          >
            Изменить ставку агента
          </button>
        </div>
      </div>

      <div class="grid grid-cols-12 gap-6">
        <commission-block
          @apply="apply"
          :bid="bid"
          :commission="commission"
          :class="commissionBlockClass"
          :is-editable="isEditable"
          class="col-span-12"
        />
        <div v-if="showYoCoinBlock" class="col-span-12 md:col-span-5 flex flex-col">
          <yo-coin-block
            @spend="amount => $emit('spendYoCoins', amount)"
            @refund="amount => $emit('refundYoCoins', amount)"
            :bid="bid"
            :commission="commission"
            :is-editable="isEditable"
            :wallet="wallet"
            class="flex-1"
          />
          <div v-if="isEditable" class="flex gap-2 mt-2">

            <button @click="$emit('apply')" class="btn btn-primary h-auto text-gray-700 w-100 btn-lg">
              Применить
            </button>


            <button @click="$emit('reset')" class="btn btn-primary h-auto text-gray-700 w-100 btn-lg">
              Сбросить
            </button>
          </div>
        </div>
      </div>
      <div v-if="!showYoCoinBlock">
        <div v-if="isEditable" class="flex gap-2 mt-2">

          <button @click="$emit('apply')" class="btn btn-primary h-auto text-gray-700 w-100 btn-lg">
            Применить
          </button>


          <button @click="$emit('reset')" class="btn btn-primary h-auto text-gray-700 w-100 btn-lg">
            Сбросить
          </button>
        </div>
      </div>
      <!-- Ошибки -->
      <div v-if="hasErrors" class="row mt-4">
        <div class="col-12">
          <div class="alert alert-danger" v-html="errorsString"></div>
        </div>
      </div>

      <!-- Замечания -->
      <div v-if="hasWarnings" class="row mt-4">
        <div class="col-12">
          <div class="alert alert-secondary" v-html="warningsString"></div>
        </div>
      </div>

      <h2 class="font-medium text-xl mt-4">
        Комиссия YoFin
      </h2>
      <div class="grid grid-cols-12 mt-4">
        <admin-commission-block
          @apply="apply"
          :bid="bid"
          :commission="commission"
          :is-editable="isEditable"
          class="col-span-12"
        />
      </div>

      <!-- Ошибки -->
      <div v-if="hasGeneralErrors" class="row mt-4">
        <div class="col-12">
          <div class="alert alert-danger" v-html="generalErrorsString"></div>
        </div>
      </div>

      <!-- Замечания -->
      <div v-if="hasGeneralWarnings" class="row mt-4">
        <div class="col-12">
          <div class="alert alert-secondary" v-html="generalWarningsString"></div>
        </div>
      </div>

      <change-agent-rate-modal
        v-if="$store.getters['user/hasPermission'](['commission.change-rate'])"
        ref="changeAgentRateModal"
        :commission="commission"
        :bid="bid"
      />
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import CommissionBlock
  from "@app/modules/Client/Bid/New/Offer/RewardEditorModal/_components/CommissionBlock.vue";
import YoCoinBlock from "@app/modules/Client/Bid/New/Offer/RewardEditorModal/_components/YoCoinBlock.vue";
import _ from 'lodash';
import { BankSlugsEnum } from "@/js/api/Enums/BankSlugEnum";
import AdminCommissionBlock
  from "@app/modules/Client/Bid/New/Offer/RewardEditorModal/_components/AdminCommissionBlock.vue";
import { daysFilter, priceFilter } from "@app/util/filters";
import SvgRub from "@app/components/svg/SvgRub.vue";
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";
const ChangeAgentRateModal = () => import('@app/modules/Client/Bid/New/Offer/RewardEditorModal/ChangeAgentRateModal.vue');

export default {
  name: "AdminRewardEditorModal",
  components: {ChangeAgentRateModal, SvgCalendar, SvgRub, AdminCommissionBlock, YoCoinBlock, CommissionBlock, Modal},
  props: {
    bid: {
      required: true,
      type: Object,
    },
    commission: {
      required: true,
      type: Object,
    },
    wallet: {
      required: true,
      type: Object,
    },
    isEditable: {
      required: true,
      type: Boolean,
    },
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
    daysFormat(v) {
      if (!v) return '-'
      return daysFilter(v)
    },
  },
  data() {
    return {
      initialFinalCommission: null,
    }
  },
  computed: {
    showYoCoinBlock() {
      // TODO: у кубани пока нет обработки yocoins на бэке
      if (this.bid.bank_slug === BankSlugsEnum.BANK_KUBAN_CREDIT.slug) {
        return false;
      }
      return this.wallet.allowed;
    },
    modalSize() {
      if (this.showYoCoinBlock) {
        return 'lg';
      }
      return 'md';
    },
    commissionBlockClass() {
      if (this.showYoCoinBlock) {
        return 'md:col-span-7';
      }
      return '';
    },
    hasErrors() {
      return !_.isEmpty(this.commission.agent.note?.errors);
    },
    hasWarnings() {
      return !_.isEmpty(this.commission.agent.note?.warnings);
    },
    errorsString() {
      if (!this.hasErrors) {
        return '';
      }
      return this.commission.agent.note.errors.join('<br>');
    },
    warningsString() {
      return this.commission.agent.note.warnings.join('<br>');
    },

    hasGeneralErrors() {
      return !_.isEmpty(this.commission.yofin.note?.errors);
    },
    hasGeneralWarnings() {
      return !_.isEmpty(this.commission.yofin.note?.warnings);
    },
    generalErrorsString() {
      if (!this.hasErrors) {
        return '';
      }
      return this.commission.yofin.note.errors.join('<br>');
    },
    generalWarningsString() {
      return this.commission.yofin.note.warnings.join('<br>');
    }
  },
  methods: {
    show() {
      this.initialFinalCommission = this.commission.finalCommission;
      this.$refs.rewardEditorModal.show();
    },
    hide() {
      this.$refs.rewardEditorModal.hide();
    },
    apply() {
      this.initialFinalCommission = this.commission.finalCommission;
      this.$emit('apply');
    },
    onModalHide() {
      this.commission.finalCommission = this.initialFinalCommission;
    },
  }
}
</script>

<style lang="scss" scoped>
.modal-wrapper.modal-width-lg {
  max-width: 1000px;
}

.alert {
  font-size: 16px;
}
</style>
