<template>
  <modal id="decline-modal" ref="declineModal" :historyMode="false">
    <template v-slot:title>
      {{ title }}
    </template>
    <template v-slot:body>
      <p>Вы уверены, что хотите отправить заявку в "Отказ"? Если да, укажите причину отказа и нажмите кнопку
        {{ confirmText }}</p>
      <div class="form-group mt-2">
        <label>Укажите причину отказа:</label>
        <select @change="onChangeDeclineReason" v-model="declineReason" class="mt-4 form-select">
          <option disabled>
            -
          </option>
          <option
            v-for="(type, key) in reasons()"
            :key="key"
            :value="type.title"
          >
            {{ type.title }}
          </option>
        </select>
        <textarea v-if="isCommentReason"
                  v-model="commentReason"
                  type="text"
                  class="mt-4"
                  placeholder="Введите причину отказа"
        />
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
import ManagerReasonsEnum from "@/js/api/Enums/ManagerReasonsEnum";

export default {
  name: "DeclineModal",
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
        this.$refs.declineModal.hide();
      }
    },
    declineHandler: {
      required: false,
      type: Function,
      default() {
        this.$refs.declineModal.hide();
      }
    }
  },

  data() {
    return {
      declineReason: '',
      commentReason: '',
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
     * Изменить причину отказа
     */
    onChangeDeclineReason() {
      this.declineReason === ManagerReasonsEnum.OTHER.title
        ? this.isCommentReason = true
        : this.isCommentReason = false
    },
    /**
     * Подготовить данные для отказа
     */
    declineBid() {
      if (this.declineReason) {
        this.declineReason = this.declineReason + '. ' + this.commentReason;
      }
      return this.declineReason;
    },

    /**
     * Может ли быть отправлен запрос на отказ
     *
     * @returns {boolean}
     */
    maybeSend() {
      let type = Object.values(ManagerReasonsEnum).find(item => item.title === this.declineReason);
      if (type) {
        return !(type.is_required_comment === true && !this.commentReason)
      }

      return false
    },
    /**
     * Список причин отказа
     *
     * @returns {({id: number, title: string} | {id: number, title: string} | {id: number, title: string} | {id: number, title: string} | {id: number, title: string})[]}
     */
    reasons() {
      return Object.values(ManagerReasonsEnum);
    },
    declineClick() {
      this.declineHandler();
    },
    confirmClick() {
      this.confirmHandler(this.declineBid());
    },
    show() {
      this.$refs.declineModal.show();
    },
  }
}
</script>
