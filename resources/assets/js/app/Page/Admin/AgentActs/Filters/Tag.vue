<template>
  <div class="cbox-tag">
    <input
      @change="e => $emit('input', e.target.checked)"
      :checked="value === true"
      :id="hash"
      type="checkbox">
    <label :for="hash">
      <slot></slot>
    </label>
  </div>
</template>

<script>
export default {
  name: "Tag",
  props: {
    value: {
      required: false,
      type: Boolean,
    }
  },
  data() {
    return {
      hash: null,
    }
  },
  created() {
    this.hash = (Math.random() + 1).toString(36).substring(7)
  }
}
</script>
