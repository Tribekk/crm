<template>
  <div>
    <label v-if="hasDefaultSlot || label">
      <slot>
        {{ label }}
      </slot>
    </label>
    <div class="radio-wrapper">
      <yo-radio
        v-model="model"
        :val="true"
        label="Да"
        v-bind="$attrs"
      />
      <yo-radio
        v-model="model"
        :val="false"
        label="Нет"
        v-bind="$attrs"
      />
    </div>
  </div>
</template>

<script>

import RulesMixin from '@app/components/_ui/Specific/mixins/rules';
import YoRadio from "@app/components/_ui/YoRadio.vue";
import {slot as slotMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoYesNoRadio",
  components: {YoRadio},
  mixins: [RulesMixin, slotMixin],
  props: {
    value: {
      required: true,
    },
    label: {
      required: false,
    }
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
        this.$emit('change', value);
      }
    }
  },
}
</script>
<style lang="scss" scoped>
.radio-wrapper {
  display: flex;
  //height: 50px;
  width: 100%;
  align-items: center;

  .yo-radio + .yo-radio {
    margin-left: 10px;
  }
}
</style>
