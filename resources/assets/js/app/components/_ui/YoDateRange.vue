<template>
  <div class="yo-control yo-date flex items-end">
    <slot>
      <label v-if="labelFrom" v-html="labelFrom" class="mr-2"></label>
    </slot>
    <yo-date-picker
      v-model="from"
      v-bind="$attrs"
      @focus="() => $emit('focus')"
      @blur="() => $emit('blur')"
      :customClass="{'_error' : this.hasErrors, '_md_small': true}"
      :disabled="disabled"
      :format="format"
      :placeholder="finalPlaceholder"
    />
    <slot>
      <label v-if="labelTo" v-html="labelTo" class="mx-2"></label>
    </slot>
    <yo-date-picker
      v-model="to"
      v-bind="$attrs"
      @focus="() => $emit('focus')"
      @blur="() => $emit('blur')"
      :customClass="{'_error' : this.hasErrors, '_md_small': true}"
      :disabled="disabled"
      :format="format"
      :placeholder="finalPlaceholder"
    />
  </div>
</template>

<script>
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoDateRange",
  mixins: [slotMixin, propsMixin],
  components: {YoDatePicker},
  props: {
    value: {
      required: true
    },
    format: {
      required: false,
      default: 'DD.MM.YYYY',
    },
    disabled: {
      required: false,
      default: false,
    },
    labelFrom: {
      required: false,
      default: 'с',
    },
    labelTo: {
      required: false,
      default: 'по',
    },
  },
  computed: {
    finalPlaceholder() {
      if (this.$attrs.placeholder) {
        return this.$attrs.placeholder;
      }
      return 'Введите дату';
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
