<template>
  <div class="form-login my-auto">
    <template v-if="!successSend">
      <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">
        Восстановление пароля
      </h2>

      <loader v-if="loading" :background="true" background-theme="_background_white"/>
      <ValidationObserver ref="resetPasswordForm">
        <div class="intro-x mt-8">
          <div>
            <label for="email">Введите email</label>
            <validation-provider v-slot="v" name="email" rules="required">
              <input
                id="email"
                v-model="email"
                :class="{'_error-bottom':v.failed}"
                autocomplete="false"
                class="intro-x login__input form-control py-3 px-4 block"
                name="email"
                placeholder="Email"
                type="email"
              >
              <span v-if="!!error" class="error_text text-right">{{ error }}</span>
            </validation-provider>
          </div>

        </div>
      </ValidationObserver>
      <div class="mt-6">
        <button
          class="btn btn-primary mr-2"
          @click="sendResetPasswordLink"
        >
          Восстановить
        </button>
        <router-link :to="{name:'login-page'}" class="btn">
          Отмена
        </router-link>
      </div>
    </template>
    <template v-else>
      <div class="alert alert-secondary">
        Сообщение для сброса пароля отправлено!
      </div>
      <div class="text-right">
        <router-link :to="{name:'login-page'}" class="btn btn-primary" tag="button">
          На главную
        </router-link>
      </div>
    </template>
  </div>
</template>

<script>
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import {extend, localize, ValidationObserver, ValidationProvider} from 'vee-validate';
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import AuthorizationService from "@/js/api/Base/AuthorizationService";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: 'Index',
  components: {Loader, ValidationProvider, ValidationObserver},
  data() {
    return {
      loading: false,
      section: 'login',
      email: null,
      successSend: false,
      error: null,
    };
  },
  methods: {
    async sendResetPasswordLink() {
      this.loading = true;
      this.error = null;
      AuthorizationService.sendResetPasswordLink(this.email).then(result => {
        this.successSend = true;
      }).catch(error => {
        this.error = error.data?.errors?.message ?? error.data?.message ?? 'Произошла ошибка';
      }).finally(() => {
        this.loading = false;
      });
    }
  }
};
</script>

<style lang="scss">
</style>
