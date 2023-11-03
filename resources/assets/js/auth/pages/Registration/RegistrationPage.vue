<template>
  <div class="form-login">
    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">Регистрация</h2>
    <ValidationObserver ref="registrationForm">
      <div class="grid grid-cols-12 gap-x-5">

        <div class="col-span-12 md:col-span-6 mt-2">
          <validation-provider name="type" rules="required" v-slot="v">
            <input
              v-model="client.type"
              type="hidden"
            />
            <div class="mt-2 btn-group">
              <button
                @click="client.type = 'entity'"
                :class="{'btn-primary': client.type === 'entity'}"
                class="btn w-1/2"
              >
                Клиент
              </button>
              <button
                @click="client.type = agentType"
                :class="{'btn-primary': client.type === agentType}"
                class="btn w-1/2"
              >
                Агент
              </button>
            </div>
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

        <div class="form-login_input col-span-12 mt-3">
          <validation-provider name="fio" rules="required" v-slot="v">
            <label for="fio">ФИО</label>
            <input
              v-model="client.fio"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              type="text"
              name="fio"
              placeholder="ФИО"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

        <div class="form-login_input col-span-12 mt-3">
          <validation-provider name="email" rules="required" v-slot="v">
            <label for="email">Email</label>
            <input
              v-model="client.email"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              type="text"
              name="email"
              placeholder="Логин (эл. почта)"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

        <div class="form-login_input col-span-12 mt-3">
          <validation-provider name="phone" rules="required" v-slot="v">
            <label for="phone">Номер телефона</label>
            <input
              v-mask="'+7 (###) ###-##-##'"
              v-model="client.phone"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              type="text"
              name="phone"
              placeholder="Мобильный телефон"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

        <div class="form-login_input col-span-12 sm:col-span-6 mt-3">
          <validation-provider name="password" rules="required" v-slot="v">
            <label for="password">Задайте пароль</label>
            <input
              v-model="client.password"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              type="password"
              name="password"
              placeholder="Пароль"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
        <div class="form-login_input col-span-12 sm:col-span-6 mt-3">
          <validation-provider name="passwordConfirmation" rules="required" v-slot="v">
            <label for="passwordConfirmation">Повторите пароль</label>
            <input
              v-model="client.passwordConfirmation"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              name="passwordConfirmation"
              type="password"
              placeholder="Пароль"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

      </div>

    </ValidationObserver>

    <div class="flex flex-col sm:flex-row gap-2 mt-4">

      <button
        @click.prevent.stop="createUser"
        class="btn btn-primary py-3 px-4 w-full xl:mr-3 align-top"
      >
        Зарегистрироваться
      </button>

      <button
        @click.prevent.stop="cancelReg"
        class="btn py-3 px-4 w-full xl:mr-3 align-top"
      >
        Отмена
      </button>
    </div>
  </div>
</template>

<script>
import Cookies from "js-cookie";
import AuthorizationService from "@/js/api/Base/AuthorizationService";
import YoInput from "@app/components/_ui/YoInput.vue";
import Timer from "@app/components/_ui/Loaders/Timer/Timer.vue";
import { extend, localize, ValidationObserver, ValidationProvider } from "vee-validate";
import { mask } from "vue-the-mask";
import { mapGetters } from "vuex";
import ru_not from "@app/util/validate/messages-empty.json";
import { required } from "vee-validate/dist/rules";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: 'RegistrationPage',
  components: {
    YoInput,
    Timer,
    ValidationProvider, ValidationObserver
  },
  directives: {
    mask
  },
  data() {
    return {
      loading: false,
      loadedInfo: false,

      client: {
        type: null,
        fio: null,
        phone: null,
        email: null,
        password: null,
        passwordConfirmation: null,
      },
    };
  },
  created() {
    if (window.location.search) {
      Cookies.set('utm', window.location.search, {SameSite:'LAX'});
    }
    Cookies.set('referrer', document.referrer);
  },
  computed: {

    agentType() {
      return 'agent';
    },
  },
  methods: {

    async createUser() {

      AuthorizationService.registerUser(this.client)
        .then(async (result) => {
          window.location.href = '/'
        })
        .catch(error => {
          console.log('error');
          console.log(error);
          if (error.response.data.errors) {
            this.$refs.registrationForm.setErrors(error.response.data.errors);
          } else if (error.response.data.message) {
            this.$refs.registrationForm.setErrors({
              inn: error.response.data.message
            });
          } else {
            this.$toast.error('При регистрации возникла ошибка:(')
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },

    cancelReg() {
      this.$router.push({name: 'login-page'})
    },
  }

};
</script>

<style scoped>
</style>
