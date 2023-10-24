<template>
  <div class="form-login my-auto">
    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">Вход</h2>
    <loader v-if="loading" :background="true" background-theme="_background_white"/>
    <ValidationObserver ref="loginForm">
      <div class="intro-x mt-8grid grid-cols-12 gap-x-5">
        <div class="col-span-12 mt-4">
          <validation-provider name="email" rules="required" v-slot="v">
            <input
              v-model="client.email"
              class="intro-x login__input form-control py-3 px-4 block"
              type="email"
              name="email"
              id="email"
              :class="{'_error-bottom':v.failed}"
              placeholder="Логин"
              autocomplete="false"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
        <div class="col-span-12 mt-3">
          <validation-provider name="password" rules="required" v-slot="v">
            <input
              v-model="client.password"
              @keyup.enter="login"
              class="intro-x login__input form-control py-3 px-4 block"
              type="password"
              name="password"
              id="password"
              :class="{'_error-bottom':v.failed}"
              placeholder="Пароль"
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
      <button @click="login" class="btn btn-primary py-3 px-4 w-full xl:mr-3 align-top">
        Войти
      </button>
      <router-link
        :to="{name:'registration-page'}"
        @click="login"
        tag="button"
        class="btn btn-outline-secondary py-3 px-4 w-full"
      >
        Регистрация
      </router-link>
    </div>
  </div>
</template>

<script>
import Loader from '@app/components/_ui/Loaders/Loader/Loader.vue';
import AuthorizationService from "@/js/api/Base/AuthorizationService";
import { extend, localize } from 'vee-validate';
import { ValidationProvider, ValidationObserver } from 'vee-validate';
import { required } from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import Cookies from "js-cookie";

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
  created() {
    if (window.location.search) {
      Cookies.set('utm', window.location.search, {SameSite: 'LAX'});
    }
    Cookies.set('referrer', document.referrer);
  },
  methods: {
    async login() {
      this.loading = true;
      AuthorizationService.loginUser(this.client.email, this.client.password)
        .then(result => {
          window.location.href = '/'
        })
        .catch(error => {
          console.log(error);
          if (error.status === 400) {
            if (error.data.errors) {
              this.$refs.loginForm.setErrors(error.data.errors);
            } else {
              this.$refs.loginForm.setErrors(
                {
                  'email': ' ',
                  'password': error.data.data.message
                }
              )
            }
          }
        })
        .finally(() => {
          this.loading = false;
        });

    },
  }
};
</script>

<style scoped>

</style>
