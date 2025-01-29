<template>
  <modal id="confirmation-modal" ref="confirmModal" :historyMode="false">
    <template v-slot:title>
      {{ title }}
    </template>
    <div slot="body" v-html="message"></div>
    <template v-slot:footer>
      <button
        class="btn btn-primary _sm mr-2"
        type="button"
        @click="confirmClick"
      >
        {{ confirmText }}
      </button>
      <button
        class="btn _primary _sm "
        data-dismiss="modal"
        type="button"
        @click="declineClick"
      >
        {{ declineText }}
      </button>
    </template>
  </modal>
</template>

<script>
import Modal from '@app/components/_ui/Modals/Modal/Modal.vue';

export default {
  name: "ConfirmModal",
  components: {Modal},

  props: {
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
        this.$refs.confirmModal.hide();
      }
    },
    declineHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.confirmModal.hide();
      }
    }
  },

  beforeMount() {
    if (!this.$el) {
      return;
    }
    document.body.appendChild(this.$el);
  },

  mounted() {
    this.show();
  },

  methods: {
    declineClick() {
      this.declineHandler();
    },
    confirmClick() {
      this.confirmHandler();
    },
    show() {
      this.$refs.confirmModal.show();
    },
  }
}
</script>
