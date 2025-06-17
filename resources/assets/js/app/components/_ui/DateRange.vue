<template>
  <div class="date-range-wrapper">
    <label v-if="labelFrom" class="label" v-html="labelFrom" />
    <yo-date-picker
      v-model="from"
      :customClass="{'_error': hasErrors, '_md_small': true}"
      :disabled="disabled"
      :format="format"
      :placeholder="finalPlaceholder"
      :position="positionFrom"
      v-bind="$attrs"
      @blur="() => $emit('blur')"
      @focus="() => $emit('focus')"
    />
    <label v-if="labelTo" class="label" v-html="labelTo" />
    <yo-date-picker
      v-model="to"
      :customClass="{'_error': hasErrors, '_md_small': true}"
      :disabled="disabled"
      :format="format"
      :placeholder="finalPlaceholder"
      :position="positionTo"
      v-bind="$attrs"
      @blur="() => $emit('blur')"
      @focus="() => $emit('focus')"
    />
  </div>
</template>


<script>
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "DateRange",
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
    positionFrom: {
      type: String,
      default: 'auto'
    },
    positionTo: {
      type: String,
      default: 'auto'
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

<style scoped lang="scss">
.date-range-wrapper {
  display: flex;
  align-items: flex-end;
  gap: 0.5rem;
  width: 100%;
}

.label {
  font-size: 0.875rem;
  color: #666;
  margin-bottom: 2px;
}

::v-deep(.yo-date-picker._md_small) {
  min-height: 32px;
  font-size: 0.875rem;
  border-radius: 8px;
}
</style>
