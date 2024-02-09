<template>
  <div class="form-login">
    <div v-if="!success" class="reset-password-form">
      <loader v-if="loading" :background="true" background-theme="_background_white"/>
      <h2>Придумайте новый пароль</h2>
      <ValidationObserver ref="resetPasswordForm">
        <div class="reset-password-form_input">
          <validation-provider name="password" rules="required" v-slot="v">
            <input
              v-model="password"
              :class="{_error:v.failed}"
              type="password"
              placeholder="Пароль"
              class="form-control"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
        <div class="reset-password-form_input mt-2">
          <validation-provider name="passwordConfirmation" rules="required" v-slot="v">
            <input
              v-model="passwordConfirmation"
              :class="{_error:v.failed}"
              type="password"
              class="form-control"
              placeholder="Повторите пароль"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </ValidationObserver>
      <div class="text-right">
        <button @click="sendNewPassword" class="btn btn-primary mt-2">
          Сохранить
        </button>
      </div>
    </div>
    <div v-else class="form-login">
      <div class="alert alert-secondary">
        Пароль успешно изменен!
      </div>
      <div class="text-right">
        <router-link :to="{name:'login-page'}" tag="button" class="btn btn-primary">
          На главную
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import { extend, localize } from 'vee-validate';
import { ValidationProvider, ValidationObserver } from 'vee-validate';
import { required } from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import AuthorizationService from "@/js/api/Base/AuthorizationService";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: 'Recovery',
  components: { Loader, ValidationProvider, ValidationObserver },
  data() {
    return {
      loading: false,
      success: false,
      token: null,
      email: null,
      password: null,
      passwordConfirmation: null,
    };
  },
  created() {
    this.token = this.$route.query.tokenRecovery;
    this.email = this.$route.query.email;
  },
  methods: {
    async sendNewPassword() {
      this.loading = true;
      const result = await AuthorizationService.resetPassword({
        token: this.token,
        email: this.email,
        password: this.password,
        passwordConfirmation: this.passwordConfirmation,
      });
      if (result.status === 400) {
        this.$refs.resetPasswordForm.setErrors(result.data.errors);
        return;
      }
      if (!!result) {
        this.success = true;
      }
      this.loading = false;
    }
  }
};
</script>

<style lang="scss">
</style>
