<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':propModel.length > 0}"
      class="filter-button filter-tag"
    >
      Признаки
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div class="form-group">
              <div>
                <input :checked="selectedAllSigns" @change="selectAllStatus" type="checkbox" id="statusAll">
                <label for="statusAll">Выбрать все</label>
              </div>
            </div>
            <div v-for="sign in signList" :key="'sign'+sign.key" class="form-group mt-4">
              <input v-model="propModel" :id="'sign'+sign.key" type="checkbox" :value="sign.key">
              <label :for="'sign'+sign.key">
                {{ sign.title }}
              </label>
            </div>
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

export default {
  name: "FilterSigns",
  components: {SvgArrowDown,},
  props: {
    value: {
      required: true,
    },

  },
  computed: {
    /** Список статусов */
    signList() {
      return [
        {key: 'REFERRAL_BIDS', title: 'Реферальные заявки'},
        {key: 'AUTO_OFFER', title: 'Автопредложение'},
        {key: 'PAYMENT_RECEIVED', title: 'Оплата поступила'},
        {key: 'VERIFICATION_PASSED', title: 'Верификация пройдена'},
        {key: 'PROF_SIGNED', title: 'Профсуждение подписано'},
      ];
    },
    selectedAllSigns() {
      return this.propModel.length === this.signList.length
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
    selectAllStatus() {
      let isSelectedAll = this.propModel.length === this.signList.length;
      if (!isSelectedAll) {
        this.propModel = this.signList.map(item => item.key);
        return
      }
      this.propModel = [];
    },
  },
}
</script>

<style lang="scss" scoped>

</style>
