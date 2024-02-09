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
            <validation-provider name="email" rules="required" v-slot="v">
              <input
                  v-model="email"
                  class="intro-x login__input form-control py-3 px-4 block"
                  type="email"
                  name="email"
                  id="email"
                  :class="{'_error-bottom':v.failed}"
                  placeholder="Email"
                  autocomplete="false"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>

        </div>
      </ValidationObserver>
      <div class="mt-6">
        <button
            @click="sendResetPasswordLink"
            class="btn btn-primary mr-2"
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
        <router-link :to="{name:'login-page'}" tag="button" class="btn btn-primary">
          На главную
        </router-link>
      </div>
    </template>
  </div>
</template>

<script>
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import {extend, localize} from 'vee-validate';
import {ValidationProvider, ValidationObserver} from 'vee-validate';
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
      successSend: false
    };
  },
  computed: {
    apiHost() {
      return process.env.VUE_APP_API_HOST;
    },
  },
  methods: {
    async sendResetPasswordLink() {
      this.loading = true;
      AuthorizationService.sendResetPasswordLink(this.email).then(result => {
        this.successSend = true;
      }).catch(error => {
        // if (error.status === 400) {
        //   if (error.data.errors) {
        //     this.$refs.resetPasswordForm.setErrors(error.data.errors.message);
        //   } else {
        //     this.$refs.resetPasswordForm.setErrors(error.data.data)
        //   }
        // }
        this.$toast.error(error.data?.errors?.message ?? 'Произошла ошибка');
      }).finally(() => {
        this.loading = false;
      });
    }
  }
};
</script>

<style lang="scss">
</style>
