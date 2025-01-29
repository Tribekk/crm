<template>
  <div class="yo-control yo-date">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <yo-date-picker
      :id="fieldId"
      v-model="model"
      :customClass="{'_error' : this.hasErrors}"
      :disabled="disabled"
      :format="format"
      :placeholder="finalPlaceholder"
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
  name: "YoDate",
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
  },
  computed: {
    finalPlaceholder() {
      if (this.$attrs.placeholder) {
        return this.$attrs.placeholder;
      }
      return `Введите дату`;
    }
  },
  data() {
    return {
      model: null,
    }
  },
  created() {
    this.model = this.value;
  },
  watch: {
    value(newValue) {
      this.model = newValue;
    },
    model(newValue) {
      this.$emit('input', newValue);
    }
  }
}
</script>
