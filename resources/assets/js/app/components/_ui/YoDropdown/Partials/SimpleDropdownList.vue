<template>
  <div
    :class="`_${direction}-direction`"
    class="yo-simple-dropdown__list-wrapper"
  >
    <div
      :style="styles"
      class="yo-simple-dropdown__list"
    >
      <template v-if="containsObjects">
        <div
          v-for="item in items"
          @click="() => $emit('itemSelected', item)"
          :key="getValue(item)"
          class="yo-simple-dropdown__item"
        >
          {{ getLabel(item) }}
        </div>
      </template>
      <!-- Если обычный одномерный массив -->
      <template v-else>
        <div
          v-for="item in items"
          @click="() => $emit('itemSelected', item)"
          :key="item"
          class="yo-simple-dropdown__item"
        >
          {{ item }}
        </div>
      </template>
    </div>
  </div>
</template>

<script>

import _ from "lodash";

export default {
  name: "SimpleDropDownList",
  props: {
    direction: {
      required: true,
      type: String,
    },
    items: {
      required: true,
    },
    styles: {
      required: false
    },
    labelKey: {
      required: false,
      default: 'label',
    },
    valueKey: {
      required: false,
      default: 'value',
    },
  },
  computed: {
    containsObjects() {
      if (this.items.length === 0) {
        return false;
      }
      return _.isObject(this.items[0]);
    },
  },
  methods: {
    getLabel(item) {
      return _.get(item, this.labelKey)
    },
    getValue(item) {
      return _.get(item, this.valueKey)
    },
  }
}
</script>
