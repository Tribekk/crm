<template>
  <div
    class="grid grid-cols-3 gap-2"
  >
    <template v-for="(item, index) in list">
      <div class="col-span-1 text-gray-400">
        {{ label }}
      </div>
      <div class="col-span-2 relative">
      <span
        v-if="shouldDisplayAddButton(index)"
        @click="addEmptyValue(item)"
        class="add-item-button"
      >
        <svg-circle-plus width="15"/>
      </span>
        <span
          v-if="shouldDisplayDeleteButton(index)"
          @click="deleteValue(item, index)"
          class="remove-item-button"
        >
        <svg-x-circle width="15"/>
      </span>
        <slot v-bind:item="item"></slot>
      </div>
    </template>
  </div>
</template>
<script>

import SvgXCircle from "@app/components/svg/SvgXCircle.vue";
import SvgCirclePlus from "@app/components/svg/SvgCirclePlus.vue";

export default {
  name: "ContactValues",
  components: {SvgCirclePlus, SvgXCircle},
  props: {
    contact: {
      required: true,
      type: Object,
    },
    collectionName: {
      required: true,
      type: String,
    },
    label: {
      required: true,
      type: String,
    }
  },
  computed: {
    list() {
      return this.contact[this.collectionName]
    }
  },
  methods: {
    shouldDisplayAddButton(index) {
      return index === 0
    },
    addEmptyValue(item) {
      this.contact[this.collectionName].push({value: null})
    },
    shouldDisplayDeleteButton(index) {
      return index > 0
    },
    deleteValue(item, index) {
      this.contact[this.collectionName].splice(index, 1)
    },
  }
}
</script>


<style scoped lang="scss">
.add-item-button {
  color: rgb(var(--color-gray-300));
  position: absolute;
  left: -1.2rem;
  cursor: pointer;
}

.remove-item-button {
  color: rgb(var(--color-red-300));
  position: absolute;
  left: -1.2rem;
  cursor: pointer;
}
</style>
