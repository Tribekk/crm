<template>
  <tr :class="trClass" @click="select">
    <slot></slot>
  </tr>
</template>

<script>

export default {
  name: "TrInteractive",
  data() {
    return {
      isSelected: false,
    }
  },
  props: {
    trCustomClass: {
      type: [String, Object],
      default: '',
    },
  },
  computed: {
    trClass() {
      if (typeof this.trCustomClass === 'string') {
        return 'interactive ' + this.trCustomClass +
          +(this.isSelected ? ' selected' : '');
      }
      return {...this.trCustomClass, interactive: true, selected: this.isSelected}
    },
  },
  methods: {
    select() {
      this.isSelected = !this.isSelected
    }
  },
}
</script>

