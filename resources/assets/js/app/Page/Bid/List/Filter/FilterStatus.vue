<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':propModel.length > 0}"
      class="filter-button filter-tag"
    >
      Статус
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
            <div v-for="status in statusList" v-if="statusCount(status.id) > 0" :key="'status'+status.id" class="form-group mt-2">
              <input v-model="propModel" :id="'status'+status.id" type="checkbox" :value="status.id">
              <label :for="'status'+status.id">
                {{
                  status.title
                }}
                ({{ statusCount(status.id) }})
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
import { BidStatusesEnum, BidStatusesForFilterEnum } from "@/js/api/Enums/BidStatusesEnum";

export default {
  name: "FilterStatus",
  components: {SvgArrowDown,},
  props: {
    value: {
      required: true,
    },
    statusAmount: {
      default: () => {
        return [];
      }
    }

  },
  computed: {
    /** Список статусов */
    statusList() {
      if (this.$store.getters['user/hasRole'](['super-admin'])) {
        return Object.values(BidStatusesEnum)
      }
      return Object.values(BidStatusesForFilterEnum)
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
    statusCount(id) {
      const count = parseInt(this.statusAmount.map(item => {
        if (item.status === id && item.count) {
          return item.count
        }
        if (item.status === id) {
          return item.amount;
        }
        return 0;
      }).filter(Boolean));
      return isNaN(count) ? 0 : count;
    },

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

<style lang="scss" scoped>

</style>
