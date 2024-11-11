<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':propModel.length>0}"
      class="filter-button filter-tag"
    >
      Тип продукта
      <i class="pi pi-angle-down ml-2" />
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div class="form-group">
              <div>
                <input
                  :checked="selectedAllTypes"
                  @change="selectAllContractType"
                  type="checkbox"
                  id="contractTypeAll"
                >
                <label for="contractTypeAll">Выбрать все</label>
              </div>
            </div>
            <div
              v-for="type in contractTypeList" :key="'contractType-'+type.id"
              class="form-group flex justify-space-between mt-4"
            >
              <div>
                <input
                  v-model="propModel"
                  :id="'contractType-'+type.id"
                  type="checkbox"
                  :value="type.id"
                >
                <label :for="'contractType-'+type.id" class="mr-2">{{ type.fullTitle }}</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";

export default {
  name: "FilterContractType",
  props: {
    value: {
      required: true,
      default: []
    }
  },
  computed: {
    contractTypeList() {
      return Object.values(ContractTypesEnum)
    },
    selectedAllTypes() {
      return this.propModel.length === this.contractTypeList.length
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
    selectAllContractType() {
      let isSelectedAll = this.propModel.length === this.contractTypeList.length;
      if (!isSelectedAll) {
        this.propModel = this.contractTypeList.map(item => item.id)
        return
      }
      this.propModel = []
    }
  }
}
</script>

<style lang="scss" scoped>

</style>
