<template>
  <div>
    <div class="intro-y box bg-primary-2 p-5">
      <div class="text-lg pb-3">
        Банки
      </div>
      <div
        v-for="bankSlug in sortedBankSlugs"
        @click="selectBankSlug(bankSlug)"
        :key="bankSlug"
        :class="{'box-active-menu-item':selectedBankSlug === bankSlug}"
        class="flex items-center px-3 py-2 rounded-md dark:bg-darkmode-700 font-medium cursor-pointer"
      >
        <bank-logo :bank-slug="bankSlug" class="lucide w-4 h-4 mr-2"/>
        {{ getBankSlugTitle(bankSlug) }}
        <div
          v-if="bankRatesCanBeRemoved(bankSlug)"
          @click.stop="confirmRemove(bankSlug)"
          class="ml-auto lucide w-4 h-4"
          v-tooltip="'Удалить настройки ставок для банка'"
        >
          <svg-trash class="lucide w-4 h-4 text-red-700"/>
        </div>
      </div>
      <div class="py-5 border-t mt-4  dark:border-darkmode-400">
        <button
          v-if="showAddButton"
          @click="showAddBankSlugModal"
          class="btn btn-primary w-full"
        >
          <svg-plus class="lucide w-4 h-4"/>
          Добавить банк
        </button>
      </div>

    </div>

    <bank-choose-modal
      ref="bankSelectorModal"
      :except="excludeSlugs"
      @add="addBank"
    />
  </div>
</template>

<script>
import SvgPlus from "@/components/svg/SvgPlus";
import BankChooseModal from "@/modules/Admin/Agents/Show/_components/BankChooseModal";
import { BankSlugsForFilterEnum } from "@/api/Enums/BankSlugEnum";
import _ from 'lodash';
import SvgTrash from "@/components/svg/SvgTrash";
import BankLogo from "@/components/svg/banks/BankLogo";

export default {
  name: "RatesBankSelector",
  components: {BankLogo, SvgTrash, BankChooseModal, SvgPlus},
  props: {
    value: {
      default: 'DEFAULT',
    },
    rates: {
      required: true,
      type: Object,
    },
    bankSlugField: {
      type: String,
      default() {
        return 'bankSlug'
      }
    }
  },
  computed: {
    excludeSlugs() {
      return Object.keys(this.rates).filter(key => key !== 'DEFAULT');
    },
    showAddButton() {
      return this.excludeSlugs.length < Object.values(BankSlugsForFilterEnum).length;
    },
    bankSlugsEnum() {
      const result = {};
      for (const key in BankSlugsForFilterEnum) {
        result[BankSlugsForFilterEnum[key].slug] = BankSlugsForFilterEnum[key];
      }
      return result;
    },
    // Отсортированный список банков. Ставим 'по-умолчанию' в начало списка
    sortedBankSlugs() {
      const sort = slug => slug === 'DEFAULT' ? -1 : 1;
      return Object.keys(this.rates).sort(sort)
    },
  },
  data() {
    return {
      selectedBankSlug: null,
    }
  },
  methods: {

    showAddBankSlugModal() {
      this.$refs.bankSelectorModal.show()
    },

    /**
     * @param {string} bankSlug
     * @returns {*}
     */
    getBankSlugTitle(bankSlug) {
      return this.bankSlugsEnum[bankSlug]?.title || 'По умолчанию';
    },

    /**
     * @param {object} bank
     */
    addBank(bank) {
      const clone = _.cloneDeep(this.rates.DEFAULT);
      const map = item => {
        item[this.bankSlugField] = bank.slug
        return item;
      }
      this.$set(this.rates, bank.slug, _.map(clone, map));
    },

    /**
     * @param {string} slug
     */
    selectBankSlug(slug) {
      this.selectedBankSlug = slug;
      this.$emit('input', slug);
      this.$emit('change', slug);
    },

    /**
     * @param {string} bankSlug
     */
    confirmRemove(bankSlug) {
      const message = `Удалить настройки для банка ${ this.getBankSlugTitle(bankSlug) }?`
      if (!confirm(message)) {
        return;
      }
      this.removeBankRates(bankSlug);
    },

    /**
     * @param {string} bankSlug
     */
    removeBankRates(bankSlug) {
      this.$emit('delete', bankSlug);
    },

    /**
     * @param {string} bankSlug
     * @returns {boolean}
     */
    bankRatesCanBeRemoved(bankSlug) {
      return bankSlug !== 'DEFAULT';
    },
  },
  watch: {
    value: {
      handler(bankSlug) {
        this.selectedBankSlug = bankSlug
      },
      immediate: true,
    },
  }
}
</script>

<style lang="scss" scoped>

</style>
