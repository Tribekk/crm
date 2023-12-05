<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':propModel.length > 0}"
      class="filter-button filter-tag"
    >
      Доставка
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div class="form-group">
              <div>
                <input :checked="selectedAllStatus" @change="selectAllStatus" type="checkbox" id="statusAll">
                <label for="statusAll">Выбрать все</label>
              </div>
            </div>
            <div v-for="status in statusList" :key="'status'+status.id" class="form-group mt-2">
              <input v-model="propModel" :id="'status'+status.id" type="checkbox" :value="status.id">
              <label :for="'status'+status.id">{{ status.title }}</label>
            </div>
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import { DeliveryStatusEnum } from '@/js/api/Enums/EnumList';

export default {
  name: "FilterDeliveryStates",
  components: {SvgArrowDown,},
  props: {
    value: {
      required: true,
    },
  },
  computed: {
    /** Список статусов */
    statusList() {
      return DeliveryStatusEnum.array();
    },
    selectedAllStatus() {
      return this.propModel.length === this.statusList.length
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
      let isSelectedAll = this.propModel.length === this.statusList.length;
      if (!isSelectedAll) {
        this.propModel = this.statusList.map(item => item.id);
        return
      }
      this.propModel = [];
    },
  },
}
</script>
