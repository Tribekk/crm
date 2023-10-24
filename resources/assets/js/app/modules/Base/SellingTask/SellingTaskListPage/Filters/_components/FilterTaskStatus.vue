<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':model.length > 0}"
      class="filter-button filter-tag"
    >
      Статус задачи
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div class="form-group">
              <div>
                <input :checked="allSelected" @change="selectAll" type="checkbox" id="select-all-input">
                <label for="select-all-input">Выбрать все</label>
              </div>
            </div>
            <div
              v-for="status in list" :key="status.id"
              class="form-group flex justify-space-between mt-4"
            >
              <div>
                <input v-model="model" :id="`status-input-${status.id}`" type="checkbox" :value="status.id">
                <label :for="`status-input-${status.id}`" class="mr-2">{{ status.title }}</label>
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
import {SellingTaskStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "FilterTaskStatus",
  components: {SvgArrowDown,},
  props: {
    value: {
      required: true,
    }
  },
  computed: {
    list() {
      return SellingTaskStatusEnum.array();
    },
    allSelected() {
      return this.model.length === this.list.length
    },
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      },
    },
  },
  data() {
    return {
    }
  },
  methods: {
    selectAll() {
      let isSelectedAll = this.model.length === this.list.length;
      if (!isSelectedAll) {
        this.model = this.list.map(item => item.id)
        return;
      }
      this.model = [];
    }
  }
}
</script>
