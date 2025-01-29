<template>
  <div
    :class="customClass"
    class="yo-field"
    v-bind="attributes"
  >
    <slot></slot>
  </div>
</template>

<script>
import _ from "lodash";

export default {
  name: "YoField",
  props: {
    fluid: {
      required: false,
      default: true,
    },
  },
  computed: {
    attributes() {
      return _.merge(this.$attrs, this.$props);
    },
    customClass() {
      if (this.fluid) {
        return '_fluid';
      }
      return '';
    }
  }
}
</script>
<style lang="scss" scoped>
.yo-field {
  display: flex;

  & > *:nth-child(n+2) {
    margin-left: .5em;
  }

  &._fluid {
    .yo-control {
      width: 100%;

      &.yo-button {
        .btn {
          width: 100%;
        }
      }
    }
  }
}
</style>
