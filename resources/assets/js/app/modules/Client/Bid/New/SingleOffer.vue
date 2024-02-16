<template>
  <div class="row mt-2">
    <div class="col-sm-1 mt-4">
      <yo-checkbox
        v-model="offer.is_selected"
        :disabled="!enabled"
        class="mt-5"
        v-tooltip="{content:'Выбрать предложение'}"
        @input="toggleSelect"
      />
    </div>
    <div class="col-sm-3" :class="{'content-opacity-25':!isOpacity}">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input
          :value="bank"
          :has-errors="validation.hasErrors"
          label="Банк"
          disabled="true"
        />
      </yo-validation>
    </div>
    <div class="col-sm-4" :class="{'content-opacity-25':!isOpacity}">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input-numeric
          :value="offer.tariff_value"
          :has-errors="validation.hasErrors"
          label="Тариф, % годовых"
          disabled="true"
          :precision="2"
        />
      </yo-validation>
      <div class="text-right text-gray-400">
        <small v-tooltip="{content: 'Итоговая комиссия'}">₽ {{ offer.final_commission }}</small>
      </div>
    </div>
    <div class="col-sm-4" :class="{'content-opacity-25':!isOpacity}">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input-numeric
          :value="offer.reward_percent"
          :has-errors="validation.hasErrors"
          label="КВ, %"
          disabled="true"
          :precision="2"
        />
      </yo-validation>
      <div class="text-right text-gray-400">
        <small v-tooltip="{content: 'Комиссия агента'}">₽ {{ offer.reward_value }}</small>
      </div>
    </div>
    <template v-if="isSelected">
      <template v-if="!hasDesired">
        <div class="col-12 text-right mb-4">
          <yo-button
            @click="createDesired"
            class="mt-4 btn-link btn-outline-secondary"
            v-tooltip="{content:'Указать желаемую комиссию и КВ'}"
            :disabled="!enabled"
            label="Указать желаемую комиссию и КВ"
          />
        </div>
      </template>
      <template v-else>
        <div class="col-sm-1 mt-4"></div>
        <div class="col-sm-3"></div>
        <div class="col-sm-4">
          <yo-validation v-slot="validation" :rules="{ required: true }">
            <yo-input-numeric
              v-model="offer.desired_tariff_value"
              :has-errors="validation.hasErrors"
              label="Желаемый тариф, % годовых"
              :precision="2"
              :disabled="!enabled"
              @change="updateDesiredTariffValue"
            />
          </yo-validation>
          <div class="text-right text-gray-400">
            <small v-tooltip="{content: 'Итоговая комиссия (желаемая)'}">
              ₽ {{ offer.desired_final_commission }}
            </small>
          </div>
        </div>
        <div class="col-sm-4">
          <yo-validation v-slot="validation" :rules="{ required: true }">
            <yo-input-numeric
              v-model="offer.desired_reward_percent"
              :has-errors="validation.hasErrors"
              label="Желаемый КВ, %"
              :precision="2"
              :disabled="!enabled"
              @change="updateDesiredRewardPercent"
            />
          </yo-validation>
          <div class="text-right text-gray-400">
            <small v-tooltip="{content: 'Комиссия агента (желаемая)'}">
              ₽ {{ offer.desired_reward_value }}
            </small>
          </div>
        </div>
        <div v-if="enabled" class="col-12 text-right mb-4">
          <yo-button
            @click="removeDesired"
            class="mt-4 btn-link btn-outline-primary"
            label="Удалить запрос"
          />
        </div>
      </template>
    </template>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import {
  BidStatusEnum,
} from "@/js/api/Enums/EnumList";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import ApiBidOfferService from "@/js/api/Bid/BidOfferService";
import YoInputNumeric from "@app/components/_ui/YoInputNumeric.vue";
import SvgPencil from "@app/components/svg/SvgPencil.vue";
import SvgAccept from "@app/components/svg/SvgAccept.vue";
import SvgTrash from "@app/components/svg/SvgTrash.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "SingleOffer",
  components: {
    SvgTrash,
    SvgAccept,
    SvgPencil,
    YoInputNumeric,
    YoValidation
  },
  props: {
    offer: {
      type: Object,
      required: true,
    },
    banks: {
      type: Array,
      default: () => [],
    },
  },
  data() {
    return {
      BidStatusEnum,
      editor: false,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      offers: 'bid/offers',
    }),
    isOpacity() {
      if (this.offers.filter(offer => offer.is_selected).length === 0) {
        return true;
      }
      return this.offer.is_selected;
    },
    isSelected() {
      return this.offer.is_selected;
    },
    bank() {
      if (this.offer.bank_id) {
        return this.banks.find(item => item.id === this.offer.bank_id)?.full_name ?? '';
      }
      return this.banks.find(item => item.id === this.offer.desired_bank_id)?.full_name ?? '';
    },
    hasDesired() {
      return !!this.offer.desired_bank_id
        || !!this.offer.desired_tariff_value
        || !!this.offer.desired_reward_percent
        || this.editor;
    },
    enabled() {
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PROPOSAL_SENT,
      );
    },
  },
  methods: {
    async toggleSelect() {
      this.$loader.show();
      await ApiBidOfferService.toggleSelect(this.offer.id);
      await this.$store.dispatch('bid/loadOffers', this.bid.id);
      this.$loader.hide();
    },
    async createDesired() {
      this.editor = true;
    },
    removeDesired() {
      return ConfirmModal.show({
        title: 'Удаление запроса',
        message: 'Вы уверены, что хотите удалить запрос на желаемую комиссию и КВ?',
        confirmText: 'Да',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.editor = false;
          ApiBidOfferService.removeDesired(this.offer.id).then((offer) => {
            if (!!offer) {
              this.$store.commit('bid/updateOffer', offer);
            } else {
              this.$store.commit('bid/removeOffer', this.offer);
            }
          }).finally(() => this.$loader.hide());
        }
      });
    },
    updateDesiredTariffValue() {
      ApiBidOfferService.updateDesiredTariffValue(this.offer.id, this.offer.desired_tariff_value).then((offer) => {
        this.$store.commit('bid/updateOffer', offer);
      }).finally(() => this.$loader.hide());
    },
    updateDesiredRewardPercent() {
      ApiBidOfferService.updateDesiredRewardPercent(this.offer.id, this.offer.desired_reward_percent).then((offer) => {
        this.$store.commit('bid/updateOffer', offer);
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>
