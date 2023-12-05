<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':propModel.length>0}"
      class="filter-button filter-tag"
    >
      Банк
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div class="form-group">
              <div>
                <input :checked="selectedAllBank" @change="selectAllBank" type="checkbox" id="banksAll">
                <label for="banksAll">Выбрать все</label>
              </div>
            </div>
            <div v-for="bank in bankList" :key="'bank-'+bank.slug" class="form-group flex justify-space-between mt-4">
              <div>
                <input v-model="propModel" :id="'bank-'+bank.slug" type="checkbox" :value="bank.slug">
                <label :for="'bank-'+bank.slug" class="mr-2">{{ bank.title }}</label>
              </div>
              <bank-logo :bank-slug="bank.slug" class="bank-filter-icon"/>
            </div>
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import { BankSlugsForFilterEnum } from "@/js/api/Enums/BankSlugEnum";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";

export default {
  name: "FilterBank",
  components: {BankLogo, SvgArrowDown,},
  props: {
    value: {
      required: true,
      default: []
    }
  },
  computed: {
    /** Список банков */
    bankList() {
      // TODO: временно, от задвоения ОТП-Банка (BASE-2318)
      return Object.values(BankSlugsForFilterEnum).filter(item => item.slug !== 'otpBankKik' && item.slug !== 'modul');
    },
    selectedAllBank() {
      return this.propModel.length === this.bankList.length
    },
    propModel: {
      get() {
        return this.value
      },
      set(value) {
        this.$emit('input', value)
      },
    },

  },
  methods: {
    selectAllBank() {
      let isSelectedAll = this.propModel.length === this.bankList.length;
      if (!isSelectedAll) {
        this.propModel = this.bankList.map(item => item.slug);
        return
      }
      this.propModel = [];
    },
  }
}
</script>

<style lang="scss" scoped>

</style>
