<template>
  <modal @hide="$emit('hide')" :scrollable="false" :click-outside="clickOutside" id="directory-modal" ref="directoryModal">
    <template v-slot:title>
      <slot name="title">
        {{ title }}
      </slot>
    </template>
    <template v-slot:body>
      <slot name="body">
        <yo-multi-select
          v-model="value"
          :label="label"
          :option-key="optionKey"
          :value-key="valueKey"
          :options="directory"
          class="mt-4 directory-selector"
        />
      </slot>
    </template>
    <template v-slot:footer>
      <button
        @click="confirmClick"
        :disabled="confirmButtonDisabled"
        type="button"
        class="btn btn-primary _sm mr-2"
      >
        {{ confirmText }}
      </button>
      <button
        @click="declineClick"
        type="button"
        class="btn _primary _sm "
        data-dismiss="modal"
      >
        {{ declineText }}
      </button>
    </template>
  </modal>
</template>

<script>
import Modal from '@app/components/_ui/Modals/Modal/Modal.vue';
import YoMultiSelect from "@app/components/_ui/YoMultiSelect.vue";

export default {
  name: "directoryModal",
  components: {YoMultiSelect, Modal},
  props: {
    title: {
      type: String,
      required: false,
      default: '',
    },
    label: {
      type: String,
      required: false,
      default: '',
    },
    placeholder: {
      type: String,
      required: false,
      default: 'Выберите значение',
    },
    confirmText: {
      type: String,
      required: false,
      default: 'ОК',
    },
    declineText: {
      type: String,
      required: false,
      default: 'Закрыть',
    },
    confirmHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.directoryModal.hide();
      }
    },
    declineHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.directoryModal.hide();
      }
    },
    directory: {
      type: Array,
      required: true,
    },
    optionKey: {
      type: String,
      required: false,
      default: 'label',
    },
    valueKey: {
      type: String,
      required: false,
      default: 'value',
    },
    initialValue: {
      required: false,
      default: null,
    },
    disabled: {
      required: false,
      default: null,
    },
    clickOutside: {
      required: false,
      default: true,
    },
  },
  computed: {
    confirmButtonDisabled() {
      if (this.disabled !== null) {
        return this.disabled;
      }
      return !this.value;
    }
  },
  data() {
    return {
      value: null,
    }
  },
  beforeMount() {
    if (!this.$el) {
      return;
    }
    document.body.appendChild(this.$el);
  },
  methods: {
    declineClick() {
      this.declineHandler();
    },
    confirmClick() {
      this.confirmHandler(this.value[this.valueKey], this.value);
    },
    show() {
      this.value = this.find(this.initialValue);
      this.$refs.directoryModal.show();
    },
    hide() {
      this.$refs.directoryModal.hide();
    },
    find(key) {
      return this.directory.find(item => item[this.valueKey] === key);
    },
  }
}
</script>

