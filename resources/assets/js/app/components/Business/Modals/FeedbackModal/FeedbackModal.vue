<template>
  <modal ref="feedbackModal">
    <template v-slot:title>Оставить предложение</template>
    <template v-slot:body>
      <ValidationObserver ref="refillWalletForm">
        <div class="grid grid-cols-12 gap-x-5">
          <div class="col-span-12">
            <div class="form-group">
              <label for="refillNote">Укажите ваше замечание</label>
              <textarea
                v-model="text"
                rows="4"
                id="refillNote"
                class="form-control"
              ></textarea>
            </div>
          </div>
          <div class="col-span-12 mt-4">
            <button
              @click="send"
              class="btn btn-primary"
            >
              Сообщить
            </button>
          </div>
        </div>
      </ValidationObserver>

    </template>
    <template v-slot:footer>

    </template>
  </modal>
</template>

<script>
import { extend, localize } from "vee-validate";
import { ValidationObserver } from "vee-validate";
import ru_not from "@app/util/validate/messages-empty.json";
import { required } from "vee-validate/dist/rules";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiFeedbackService from "@/js/api/FeedbackService";

localize("ru_not", ru_not);
extend("required", required);

export default {
  name: "FeedbackModal",
  components: {Modal, ValidationObserver},
  props: {
    type: {
      type: String
    },
  },
  data() {
    return {
      text: ''
    }
  },
  methods: {
    show() {
      this.$refs.feedbackModal.show()
    },
    hide() {
      this.$refs.feedbackModal.hide()
    },
    async send() {
      await ApiFeedbackService.create({
        type: this.type,
        text: this.text,
      });
      this.text = '';
      this.$refs.feedbackModal.hide()
      this.$toast.success('Комментарий отправлен!')
    }
  }

}
</script>

<style lang="scss" scoped>

</style>
