<template>
  <div class="form-login my-auto">
    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">Вход</h2>
    <loader v-if="loading" :background="true" background-theme="_background_white"/>
    <ValidationObserver ref="loginForm">
      <div class="intro-x mt-8grid grid-cols-12 gap-x-5">
        <div class="col-span-12 mt-4">
          <validation-provider v-slot="v" name="email" rules="required">
            <input
              id="email"
              v-model="client.email"
              :class="{'_error-bottom':v.failed}"
              autocomplete="false"
              class="intro-x login__input form-control py-3 px-4 block"
              name="email"
              placeholder="Логин"
              type="email"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
        <div class="col-span-12 mt-3">
          <validation-provider v-slot="v" name="password" rules="required">
            <input
              id="password"
              v-model="client.password"
              :class="{'_error-bottom':v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              name="password"
              placeholder="Пароль"
              type="password"
              @keyup.enter="login"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
        <div class="text-right mt-2">
          <router-link :to="{name:'password-forgot'}" class="text-inherit">Забыли пароль?</router-link>
        </div>
      </div>
    </ValidationObserver>
    <div class="flex flex-col sm:flex-row gap-2 mt-4">
      <button class="btn btn-primary py-3 px-4 w-full xl:mr-3 align-top" @click="login">
        Войти
      </button>
      <router-link
        :to="{name:'registration-page'}"
        class="btn btn-outline-secondary py-3 px-4 w-full"
        tag="button"
        @click="login"
      >
        Регистрация
      </router-link>
    </div>
  </div>
</template>

<script>
import Loader from '@app/components/_ui/Loaders/Loader/Loader.vue';
import AuthorizationService from "@/js/api/Base/AuthorizationService";
import {extend, localize, ValidationObserver, ValidationProvider} from 'vee-validate';
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: 'LoginPage',
  components: {Loader, ValidationProvider, ValidationObserver},
  data() {
    return {
      client: {
        email: null,
        password: null,
      },
      loading: false,
      url: null,
    };
  },
  methods: {
    async login() {
      this.loading = true;
      AuthorizationService.loginUser(this.client.email, this.client.password).then((result) => {
        window.location.href = '/'
      }).catch(error => {
        if (error.status === 400) {
          const message = error.data?.errors?.message
            ?? error.data?.data?.message
            ?? 'Неверно указан логин или пароль';
          this.$refs.loginForm.setErrors({'email': ' ', 'password': message});
        }
      }).finally(() => {
        this.loading = false;
      });

    },
  }
};
</script>

<style scoped>

</style>
