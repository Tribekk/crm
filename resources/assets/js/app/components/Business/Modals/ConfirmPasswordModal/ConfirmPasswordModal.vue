<template>
  <modal id="confirmation-modal" ref="confirmPasswordModal" :historyMode="false">
    <template v-slot:title>
      Подтверждения пароля
    </template>
    <div slot="body">
      <p class="font-light">
        Для вашей безопасности, пожалуйста, подтвердите свой пароль, чтобы продолжить.
      </p>
      <ValidationObserver ref="confirmForm">
        <validation-provider v-slot="v" name="password" rules="required">
          <div class="form-group mt-3 mb-2">
            <label for="password">Пароль</label>
            <input
              id="password"
              v-model="password"
              :class="{_error:v.failed}"
              autocomplete="off"
              class="form-control"
              type="password"
            >
          </div>
          <span class="error_text">{{ v.errors[0] }}</span>
        </validation-provider>
      </ValidationObserver>
    </div>
    <template v-slot:footer>
      <button
        class="btn btn-primary _sm "
        type="button"
        @click="confirmClick"
      >
        Подтвердить
      </button>
      <button
        class="btn _primary _sm "
        data-dismiss="modal"
        type="button"
        @click="declineClick"
      >
        Отмена
      </button>
    </template>
  </modal>
</template>

<script>
import Modal from '@app/components/_ui/Modals/Modal/Modal.vue';
import AuthUserService from "@/js/api/Base/AuthUserService";
import {extend, ValidationObserver, ValidationProvider} from 'vee-validate';
import {required} from 'vee-validate/dist/rules';

extend('required', required);

export default {
  name: "ConfirmPasswordModal",
  components: {Modal, ValidationProvider, ValidationObserver},
  props: {
    confirmed: {
      required: false,
      type: Function,
      default() {
        this.$refs.confirmModal.hide();
      }
    },
    decline: {
      required: false,
      type: Function,
      default() {
        this.$refs.confirmModal.hide();
      }
    }
  },
  data() {
    return {
      password: null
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
      this.decline();
    },
    confirmClick() {
      AuthUserService.confirmPassword({password: this.password}).then(() => {
        this.$refs.confirmPasswordModal.hide();
        this.confirmed();
      }).catch(() => {
        this.$refs.confirmForm.setErrors({'password': 'Введеный пароль не совпадает с текущим'})
      })
    },
    show() {
      this.$refs.confirmPasswordModal.show();
    },
  }
}
</script>
