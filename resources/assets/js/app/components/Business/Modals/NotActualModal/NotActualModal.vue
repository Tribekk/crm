<template>
  <modal id="not-actual-modal" ref="notActualModal" :historyMode="false">
    <template v-slot:title>
      {{ title }}
    </template>
    <template v-slot:body>
      <p>Вы уверены, что хотите отправить заявку в "Неактуально"? Если да, укажите причину отказа и нажмите кнопку
        {{ confirmText }}</p>
      <div class="form-group mt-2">
        <label>Укажите причину отказа:</label>
        <select v-model="declineReason" class="mt-4 form-select">
          <option disabled>
            -
          </option>
          <option
            v-for="(type, key) in reasons"
            :key="key"
            :value="type"
          >
            {{ type.title }}
          </option>
        </select>
        <textarea
          v-if="isRequiredComment"
          v-model="commentReason"
          type="text"
          class="mt-4"
          :placeholder="commentLabel"
        />
      </div>
    </template>
    <template v-slot:footer>
      <button
        :disabled="!maybeSend"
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
import FailuresReasonsEnum from "@/js/api/Enums/FailuresReasonsEnum";

export default {
  name: "NotActualModal",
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
        this.$refs.notActualModal.hide();
      }
    },
    declineHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.notActualModal.hide();
      }
    }
  },
  data() {
    return {
      declineReason: null,
      commentReason: null,
    }
  },
  beforeMount() {
    document.body.appendChild(this.$el);
  },
  mounted() {
    this.show();
  },
  computed: {
    /**
     * Список причин отказа
     *
     * @returns {({id: number, title: string} | {id: number, title: string} | {id: number, title: string} | {id: number, title: string} | {id: number, title: string})[]}
     */
    reasons() {
      return Object.values(FailuresReasonsEnum);
    },
    isRequiredComment() {
      if (!this.declineReason) {
        return false;
      }
      return this.declineReason.is_required_comment ?? false;
    },
    /**
     * Текст перед полем ввода причины
     *
     * @returns {string}
     */
    commentLabel() {
      if (!this.declineReason) {
        return '';
      }
      return this.declineReason.comment_label ?? 'Введите причину отказа';
    },
    /**
     * Может ли быть отправлен запрос на отказ
     *
     * @returns {boolean}
     */
    maybeSend() {
      return !this.isRequiredComment
        || !!this.commentReason;
    },
  },
  methods: {
    declineClick() {
      this.declineHandler();
    },
    confirmClick() {
      this.confirmHandler({
        reason: this.declineReason.title + (this.isRequiredComment ? `. ${this.commentReason}` : '')
      });
    },
    show() {
      this.$refs.notActualModal.show();
    },
  }
}
</script>
