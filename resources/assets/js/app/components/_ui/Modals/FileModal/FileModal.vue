<template>
  <modal @hide="$emit('hide')" :click-outside="clickOutside" id="file-modal" ref="fileModal">
    <template v-slot:title>
      <slot name="title">
        {{ title }}
      </slot>
    </template>
    <template v-slot:body>
      <slot name="body">
        <label v-if="message" for="file-modal-text">
          {{ message }}
        </label>
        <yo-file
          @input="upload"
          label="Загрузить"
          class-list="btn-sm btn-primary mt-4 mb-2"
        />
        <p v-if="fileName" class="text-right text-gray-400">
          <small>Загружено: <b>{{ fileName }}</b></small>
        </p>
        <template v-if="hasText">
          <yo-input
            v-if="isString"
            v-model="model"
            id="file-modal-text"
            :placeholder="placeholder"
            class="form-control mt-2"
          />
          <textarea
            v-else
            v-model="model"
            id="file-modal-text"
            :placeholder="placeholder"
            rows="5"
            class="form-control mt-2"
          >
          </textarea>
        </template>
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
import YoFile from "@app/components/_ui/YoFile.vue";

export default {
  name: "FileModal",
  components: {YoFile, Modal},

  props: {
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
        this.$refs.fileModal.hide();
      }
    },
    declineHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.fileModal.hide();
      }
    },
    initialText: {
      required: false,
      default: null,
    },
    clickOutside: {
      required: false,
      default: true,
    },
    hasText: {
      required: false,
      type: Boolean,
      default: false,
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
        return this.fileText;
      },
      set(value) {
        if (this.$slots.body) {
          return;
        }
        this.fileText = value;
      }
    },
    confirmButtonDisabled() {
      return !this.file;
    }
  },

  data() {
    return {
      fileText: null,
      file: null,
      fileName: null,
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
      this.confirmHandler(this.file, this.model);
    },
    show() {
      this.fileText = this.initialText;
      this.$refs.fileModal.show();
    },
    hide() {
      this.$refs.fileModal.hide();
    },
    upload(file) {
      this.fileName = file.name;
      this.file = file;
    },
  }
}
</script>
<style lang="scss" scoped>
.file-modal-text {
  min-height: 100px;
}
</style>
