<template>
  <modal id="add-comment-modal" ref="addCommentModal">
    <template v-slot:title>
      Заявка {{ bid.number }}
    </template>
    <template v-slot:body>
      <div class="form-group">
        <label for="refillNote">Комментарий</label>
        <textarea
          rows="4"
          id="refillNote"
          class="form-control"
          placeholder="Комментарий к заявке"
          v-model="comment"
        ></textarea>
      </div>
    </template>
    <template v-slot:footer>
      <button
        @click="hide"
        class="btn _sm _primary">
        Отмена
      </button>
      <button
        @click="apply"
        :disabled="!comment"
        class="btn _sm btn-primary ml-2">
        Отправить
      </button>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiBidService from "@/js/api/BidService";

export default {
  name: "AddCommentModal",
  components: {Modal},
  data() {
    return {
      bid: {},
      comment: ''
    }
  },
  computed: {

  },
  methods: {
    show(bid) {
      this.bid = bid;
      this.$refs.addCommentModal.show()
    },
    hide() {
      this.reset()
      this.$refs.addCommentModal.hide()
    },
    apply() {
      this.$loader.show();
      return ApiBidService.setBidComment(
        this.bid.id,
        {
          message: this.comment,
          subjectType: 'bid',
          subjectId: this.bid.id
        }
      )
        .then(response => {
          this.bid.activeAt = response.date;
          this.$toast.success('Комментарий добавлен');
          this.reset()
          this.hide();
        })
        .catch(error => {
          console.error(error);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },
    reset() {
      this.comment = null
    }
  }
}
</script>

<style lang="scss">
// Стиль не scoped. Иначе не получалось перебить стиль в компоненте modal
#active-hours-modal.modal .modal-wrapper .modal-content .modal-body {
// Чтобы dropdown выходил за рамки модального окна
overflow-y: initial;
  font-size: 16px;
}
</style>
