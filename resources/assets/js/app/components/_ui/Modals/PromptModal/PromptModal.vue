<template>
  <modal @hide="$emit('hide')" :click-outside="clickOutside" id="prompt-modal" ref="promptModal">
    <template v-slot:title>
      <slot name="title">
        {{ title }}
      </slot>
    </template>
    <template v-slot:body>
      <slot name="body">
        <label
          v-if="message"
          for="prompt-modal-text"
        >
          {{ message }}
        </label>
        <yo-input
          v-if="isString"
          v-model="model"
          id="prompt-modal-text"
          :placeholder="placeholder"
          class="form-control mt-2"
        />
        <textarea
          v-else
          v-model="model"
          id="prompt-modal-text"
          :placeholder="placeholder"
          rows="5"
          class="form-control mt-2"
        >
        </textarea>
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

export default {
  name: "promptModal",
  components: {Modal},

  props: {
    // На случай, если модель находится в слоте body, ее можно передать в value
    value: {
      required: false,
      default: null,
    },
    title: {
      required: false,
      default: '',
    },
    // Не будет выведено, если передать свое содержимое в slot:body
    message: {
      required: false,
      default: '',
    },
    placeholder: {
      required: false,
      default: 'Введите текст',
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
        this.$refs.promptModal.hide();
      }
    },
    declineHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.promptModal.hide();
      }
    },
    allowSendOnEmpty: {
      required: false,
      default: false,
    },
    initialText: {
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
    isString: {
      required: false,
      type: Boolean,
      default: false,
    },
  },

  computed: {
    model: {
      get() {
        if (this.$slots.body) {
          return this.value;
        }
        return this.promptText;
      },
      set(value) {
        if (this.$slots.body) {
          return;
        }
        this.promptText = value;
      }
    },
    confirmButtonDisabled() {
      if (this.disabled !== null) {
        return this.disabled;
      }
      if (!this.model && !this.allowSendOnEmpty) {
        return true;
      }
      return false;
    }
  },

  data() {
    return {
      promptText: null,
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
      this.confirmHandler(this.model);
    },
    show() {
      this.promptText = this.initialText;
      this.$refs.promptModal.show();
    },
    hide() {
      this.$refs.promptModal.hide();
    },
  }
}
</script>
<style lang="scss" scoped>
.prompt-modal-text {
  min-height: 100px;
}
</style>
