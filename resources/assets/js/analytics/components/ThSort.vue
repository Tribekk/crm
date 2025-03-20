<template>
  <th :rowspan="rowspan" :class="classes">
    <div class="flex items-center gap-2">
      <span
        @click="onSort"
        class="text-underline cursor-pointer"
        v-tooltip="sort.direction === 'desc' ? 'Сортировать по возрастанию' : 'Сортировать по убыванию'"
      >
        {{ label }}
      </span>
      <template v-if="sort.column === name">
        <i v-if="sort.direction === 'desc'" class="pi pi-chevron-down text-sm"/>
        <i v-else class="pi pi-chevron-up text-sm"/>
      </template>
    </div>
  </th>
</template>

<script>

export default {
  name: "ThSort",
  props: {
    label: {
      type: String,
      required: true,
    },
    name: {
      type: String,
      required: true,
    },
    sort: {
      type: Object,
      required: true,
    },
    classes: {
      type: String,
      default: '',
    },
    rowspan: {
      type: Number,
      default: 1,
    },
  },
  methods: {
    onSort() {
      this.$emit('sort', this.name, this.sort.direction === 'desc' ? 'asc' : 'desc');
    },
  },
}
</script>
