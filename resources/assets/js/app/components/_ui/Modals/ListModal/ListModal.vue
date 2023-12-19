<template>
  <modal @hide="$emit('hide')" :click-outside="clickOutside" id="list-modal" ref="listModal">
    <template v-slot:title>
      <slot name="title">
        {{ title }}
      </slot>
    </template>
    <template v-slot:body>
      <slot name="body">
        <label
          v-if="message"
        >
          {{ message }}
        </label>
        <select
          v-model="value"
          class="form-select mt-2"
        >
          <option v-for="option in options"
                  :key="option.value"
                  :value="option.value"
          >
            {{ option.title }}
          </option>
        </select>
      </slot>
    </template>
    <template v-slot:footer>
      <button
        @click="confirmClick"
        type="button"
        class="btn btn-primary _sm mr-2"
        :disabled="!value"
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

export default {
  name: "ListModal",
  components: {Modal},
  props: {
    options: {
      type: Array,
      required: true,
    },
    value: {
      required: false,
      default: null,
    },
    title: {
      required: false,
      default: '',
    },
    message: {
      required: false,
      default: '',
    },
    confirmText: {
      required: false,
      default: 'ОК',
    },
    declineText: {
      required: false,
      default: 'Закрыть',
    },
    confirmHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.listModal.hide();
      }
    },
    declineHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.listModal.hide();
      }
    },
    clickOutside: {
      required: false,
      default: true,
    },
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
      this.confirmHandler(this.value);
    },
    show() {
      this.$refs.listModal.show();
    },
    hide() {
      this.$refs.listModal.hide();
    },
  }
}
</script>

