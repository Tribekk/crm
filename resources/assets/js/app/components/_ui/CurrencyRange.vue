<template>
  <div class="currency-range">
    <slot>
      <label v-if="labelFrom" v-html="labelFrom"></label>
    </slot>
    <yo-currency-input
      v-model="from"
      :customClass="{'_error' : hasErrors, '_md_small': true}"
      :disabled="disabled"
      :placeholder="finalPlaceholder"
      v-bind="$attrs"
      @blur="() => $emit('blur')"
      @focus="() => $emit('focus')"
    />
    <slot>
      <label v-if="labelTo" v-html="labelTo"></label>
    </slot>
    <yo-currency-input
      v-model="to"
      :customClass="{'_error' : hasErrors, '_md_small': true}"
      :disabled="disabled"
      :placeholder="finalPlaceholder"
      v-bind="$attrs"
      @blur="() => $emit('blur')"
      @focus="() => $emit('focus')"
    />
  </div>
</template>


<script>
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "CurrencyRange",
  mixins: [slotMixin, propsMixin],
  props: {
    value: {
      required: true
    },
    disabled: {
      required: false,
      default: false,
    },
    labelFrom: {
      required: false,
      default: 'от',
    },
    labelTo: {
      required: false,
      default: 'до',
    },
    customClass: {
      required: false,
      default: '',
    },
  },
  computed: {
    finalPlaceholder() {
      if (this.$attrs.placeholder) {
        return this.$attrs.placeholder;
      }
      return 'Введите сумму';
    }
  },
  data() {
    return {
      from: null,
      to: null,
    }
  },
  created() {
    if (!this.value) {
      return;
    }
    this.from = this.value.from ?? null;
    this.to = this.value.to ?? null;
  },
  watch: {
    value() {
      if (!this.value) {
        return;
      }
      this.from = this.value.from ?? null;
      this.to = this.value.to ?? null;
    },
    from(from) {
      this.$emit('input', {from, to: this.to});
    },
    to(to) {
      this.$emit('input', {from: this.from, to});
    },
  }
}
</script>

<style scoped lang="scss">
.currency-range {
  display: flex;
  align-items: flex-end;
  gap: 12px;

  label {
    font-size: 0.875rem;
    color: #999;
    margin-bottom: 0.25rem;
  }

  .yo-currency-input {
    flex: 1;
  }
}
</style>
