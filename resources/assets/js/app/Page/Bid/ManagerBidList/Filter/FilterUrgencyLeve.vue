<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':propModel.length > 0}"
      class="filter-button filter-tag"
    >
      Срочность
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div class="form-group">
              <div>
                <input :checked="allSelected" @change="selectAll" type="checkbox" id="statusAll">
                <label for="statusAll">Выбрать все</label>
              </div>
            </div>
            <div v-for="level in list" :key="'level'+level.id" class="form-group mt-2">
              <input v-model="propModel" :id="'level'+level.id" type="checkbox" :value="level.id">
              <label :for="'level'+level.id">{{ level.title }}</label>
            </div>
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import {UrgencyLevelEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "FilterUrgencyLevel",
  components: {SvgArrowDown,},
  props: {
    value: {
      required: true,
    },
  },
  computed: {
    /** Список статусов */
    list() {
      return UrgencyLevelEnum.array()
    },
    allSelected() {
      return this.propModel.length === this.list.length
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
    selectAll() {
      if (!this.allSelected) {
        this.propModel = this.list.map(item => item.id);
        return;
      }
      this.propModel = [];
    },
  },
}
</script>
