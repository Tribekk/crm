<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':propModel.length>0}"
      class="filter-button filter-tag"
    >
      Тип заявки
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div class="form-group">
              <div>
                <input :checked="selectedAllTypes" @change="selectAllBgType" type="checkbox" id="contractTypeAll">
                <label for="contractTypeAll">Выбрать все</label>
              </div>
            </div>
            <div
              v-for="type in bgTypeList" :key="'contractType-'+type.id"
              class="form-group flex justify-space-between mt-4"
            >
              <div>
                <input v-model="propModel" :id="'bgType-'+type.id" type="checkbox" :value="type.id">
                <label :for="'bgType-'+type.id" class="mr-2">{{ type.name }}</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import { BgTypesEnum } from "@/js/api/Enums/BgTypesEnum";

export default {
  name: "FilterBidType",
  components: {SvgArrowDown,},
  props: {
    value: {
      required: true,
      default: []
    }
  },
  computed: {
    bgTypeList() {
      return Object.values(BgTypesEnum)
    },
    selectedAllTypes() {
      return this.propModel.length === this.bgTypeList.length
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
    selectAllBgType() {
      let isSelectedAll = this.propModel.length === this.bgTypeList.length;
      if (!isSelectedAll) {
        this.propModel = this.bgTypeList.map(item => item.id)
        return
      }
      this.propModel = []
    }
  }
}
</script>

<style lang="scss" scoped>

</style>
