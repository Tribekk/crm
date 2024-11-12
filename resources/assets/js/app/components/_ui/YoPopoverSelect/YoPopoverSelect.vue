<template>
  <v-dropdown>
    <div class="filter-button filter-tag" :class="inputClass">
      {{ title }}
      <i class="pi pi-angle-down ml-2" />
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div v-if="canSelectAll" class="form-group">
              <div>
                <input @change="selectAll" type="checkbox" id="statusAll">
                <label for="statusAll">Выбрать все</label>
              </div>
            </div>
            <div v-for="item in items" :key="'item'+item[valueKey]" class="form-group">
              <input v-model="value" :id="'item'+item[valueKey]" type="checkbox" :value="item[valueKey]">
              <label :for="'item'+item[valueKey]">{{ item.title || item[valueKey] }}</label>
            </div>
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>
export default {
  name: "YoPopoverSelect",
  props: {
    value: {
      required: true
    },
    valueKey: {
      default: 'value'
    },
    title: {
      required: true
    },
    items: {
      required: true,
      type: Array
    },
    inputClass: {},
    canSelectAll: {
      type: Boolean,
      default: false
    }
  },
  methods: {
    selectAll() {
      let isSelectedAll = this.value.length === this.items.length;
      if (!isSelectedAll) {
        this.value = [];
      }

      this.items.forEach(item => {
        if (!isSelectedAll) {
          this.items.push(item['valueKey']);
        } else {
          this.items = this.items.filter(e => e !== item['valueKey']);
        }
      });
    },
  }
}
</script>

<style scoped>

</style>
