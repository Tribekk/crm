<template>
  <div class="card">
    <div class="card-content">
      <h5 class="font-medium text-xl mt-6">
        Ссылка на подписание
      </h5>
      <div class="box p-5 mt-5">
        <div class="buttons">
          <yo-button
            @click="copyToClipboard"
            label="Скопировать ссылку"
            class="btn-sm btn-success _sm-12"
          />
          <yo-button
            @click="$refs.emailPromptDisplayed.show()"
            label="Отправить на email"
            class="btn-sm btn-success _sm-12"
          />
          <yo-button
            v-if="showShareButton()"
            @click="share"
            label="Поделиться"
            class="btn-sm btn-success _sm-12"
          />
        </div>
      </div>
    </div>
    <prompt-modal
      ref="emailPromptDisplayed"
      :confirm-handler="sendSigningLink"
      :value="email"
      :disabled="emailSendButtonDisabled"
      confirm-text="Отправить"
      title="Поделиться"
    >
      <template v-slot:body>
        <yo-validation
          v-slot="validation"
          :rules="{required: true, email: true}"
          ref="validation"
        >
          <yo-field>
            <yo-input
              v-model="email"
              :has-errors="validation.hasErrors"
              label="Укажите email на который отправить ссылку для подписания"
              placeholder="Укажите email"
              type="email"
            />
          </yo-field>
        </yo-validation>
      </template>
    </prompt-modal>
  </div>
</template>

<script>
import YoButton from "@app/components/_ui/YoButton.vue";
import {mapGetters} from "vuex";
import YoInput from "@app/components/_ui/YoInput.vue";
import PromptModal from "@app/components/_ui/Modals/PromptModal/PromptModal.vue";
import YoField from "@app/components/_ui/YoField.vue";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import ApiEmailService from "@/js/api/Bid/EmailService";

export default {
  name: "SignerLinkBlock",
  components: {YoValidation, YoField, YoInput, PromptModal, YoButton},
  props: {
    signLink: {
      required: true,
      type: String,
    },
  },
  computed: {
    ...mapGetters({bid: 'bid/bid'}),
    emailSendButtonDisabled() {
      if (!this.email) {
        return true;
      }
      const errors = this.$refs.validation?.errors || [];
      return errors.length > 0;
    },
  },
  data() {
    return {
      email: null,
    }
  },
  methods: {
    /**
     * Показывать ли кнопку Поделиться
     * @returns {boolean}
     */
    showShareButton() {
      return !!navigator.share;
    },
    copyToClipboard() {
      this.$clipboard(this.signLink);
      this.$toast.success('Ссылка скопирована в буфер обмена');
    },
    showEmailPrompt() {
      this.toggleEmailPromptModal(true);
    },
    async share() {
      let data = {
        title: 'Подписание заявки №' + this.bid.number_request,
        text: 'Заявка №' + this.bid.number_request + '. Ссылка для подписания ',
        url: this.signLink,
      }
      await navigator.share(data)
    },
    sendSigningLink() {
      this.$loader.show();
      return ApiEmailService.sendSigningLink(this.bid.id, {email: this.email, signUrl: this.signLink})
        .then(() => {
          this.$toast.success('Успешно отправлено');
          this.$refs.emailPromptDisplayed.hide()
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide());
    }
  }
}
</script>

<style lang="scss" scoped>
.buttons {
  display: flex;
  gap: 10px;
}
@media (max-width: 480px) {
  .buttons {
    flex-direction: column;
  }
}
</style>
