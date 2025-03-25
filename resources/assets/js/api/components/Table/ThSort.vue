<template>
  <th @click="onSort">
    <div class="flex items-center">
      {{ label }}
      <i :class="style" class="ml-2 cursor-pointer"></i>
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
  },
  computed: {
    style() {
      if (this.sort.column !== this.name) {
        return 'pi pi-sort-amount-down text-gray-300 text-sm mx-1'
      }
      return this.sort.direction === 'desc'
        ? 'pi pi-sort-amount-down text-black text-sm mx-1'
        : 'pi pi-sort-amount-down-alt text-black text-sm mx-1'
    },
  },
  methods: {
    onSort() {
      this.$emit('sort', this.name, this.sort.direction === 'desc' ? 'asc' : 'desc');
    },
  },
}
</script>
