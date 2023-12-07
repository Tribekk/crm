<template>
  <modal id="returned-to-rework-modal" ref="returnedToReworkModal" :historyMode="false">
    <template v-slot:title>
      {{ title }}
    </template>
    <template v-slot:body>
      <p>Вы уверены, что хотите отправить заявку в "Доработку"? Если да, укажите причину и нажмите кнопку {{ confirmText }}</p>
      <div class="form-group mt-2">
        <label>Укажите причину:</label>
        <textarea v-model="comment" type="text" class="mt-4" placeholder="Опишите причину доработки" />
      </div>
    </template>
    <template v-slot:footer>
      <button
        :disabled="!maybeSend()"
        @click="confirmClick"
        type="button"
        class="btn btn-primary _sm mr-2"
      >
        {{ confirmText }}
      </button>
      <button
        @click="declineClick"
        type="button"
        class="btn _primary _sm"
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
  name: "ReturnedToReworkModal",
  components: {Modal},

  props: {
    bidId: {
      required: true,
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
        this.$refs.returnedToReworkModal.hide();
      }
    },
    declineHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.returnedToReworkModal.hide();
      }
    }
  },

  data() {
    return {
      declineReason: '',
      comment: '',
      isCommentReason: false,
    }
  },

  beforeMount() {
    document.body.appendChild(this.$el);
  },

  mounted() {
    this.show();
  },

  methods: {
    /**
     * Может ли быть отправлен запрос на доработку
     *
     * @returns {boolean}
     */
    maybeSend() {
      return !!this.comment;
    },
    declineClick() {
      this.declineHandler();
    },
    confirmClick() {
      this.confirmHandler(this.comment);
    },
    show() {
      this.$refs.returnedToReworkModal.show();
    },
  }
}
</script>
