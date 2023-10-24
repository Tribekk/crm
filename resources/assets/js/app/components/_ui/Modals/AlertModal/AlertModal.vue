<template>
  <modal id="alert-modal" ref="alertModal" :historyMode="false">
    <template v-slot:title>
      {{ title }}
    </template>
    <div slot="body" v-html="message"></div>
    <template v-slot:footer>
      <button
        @click="confirmClick"
        type="button"
        class="btn btn-primary _sm "
      >
        {{ confirmText }}
      </button>
    </template>
  </modal>
</template>

<script>
import Modal from '@app/components/_ui/Modals/Modal/Modal.vue';

export default {
  name: "AlertModal",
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
    confirmHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.alertModal.hide();
      }
    },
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
      this.$refs.alertModal.show();
    },
  }
}
</script>
