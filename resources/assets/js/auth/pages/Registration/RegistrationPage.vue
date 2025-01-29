<template>
  <div class="form-login">
    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">Регистрация</h2>
    <ValidationObserver ref="registrationForm">
      <div class="grid grid-cols-12 gap-x-5">

        <div class="col-span-12 md:col-span-6 mt-2">
          <validation-provider v-slot="v" name="type" rules="required">
            <input
              v-model="client.type"
              type="hidden"
            />
            <div class="mt-2 btn-group">
              <button
                :class="{'btn-primary': client.type === 'entity'}"
                class="btn w-1/2"
                @click="client.type = 'entity'"
              >
                Клиент
              </button>
              <button
                :class="{'btn-primary': client.type === agentType}"
                class="btn w-1/2"
                @click="client.type = agentType"
              >
                Агент
              </button>
            </div>
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

        <div class="form-login_input col-span-12 mt-3">
          <validation-provider v-slot="v" name="fio" rules="required">
            <label for="fio">ФИО</label>
            <input
              v-model="client.fio"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              name="fio"
              placeholder="ФИО"
              type="text"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

        <div class="form-login_input col-span-12 mt-3">
          <validation-provider v-slot="v" name="email" rules="required">
            <label for="email">Email</label>
            <input
              v-model="client.email"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              name="email"
              placeholder="Логин (эл. почта)"
              type="text"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

        <div class="form-login_input col-span-12 mt-3">
          <validation-provider v-slot="v" name="phone" rules="required">
            <label for="phone">Номер телефона</label>
            <input
              v-model="client.phone"
              v-mask="'+7 (###) ###-##-##'"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              name="phone"
              placeholder="Мобильный телефон"
              type="text"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

        <div class="form-login_input col-span-12 sm:col-span-6 mt-3">
          <validation-provider v-slot="v" name="password" rules="required">
            <label for="password">Задайте пароль</label>
            <input
              v-model="client.password"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              name="password"
              placeholder="Пароль"
              type="password"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
        <div class="form-login_input col-span-12 sm:col-span-6 mt-3">
          <validation-provider v-slot="v" name="passwordConfirmation" rules="required">
            <label for="passwordConfirmation">Повторите пароль</label>
            <input
              v-model="client.passwordConfirmation"
              :class="{_error:v.failed}"
              class="intro-x login__input form-control py-3 px-4 block"
              name="passwordConfirmation"
              placeholder="Пароль"
              type="password"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>

      </div>

    </ValidationObserver>

    <div class="flex flex-col sm:flex-row gap-2 mt-4">

      <button
        class="btn btn-primary py-3 px-4 w-full xl:mr-3 align-top"
        @click.prevent.stop="createUser"
      >
        Зарегистрироваться
      </button>

      <button
        class="btn py-3 px-4 w-full xl:mr-3 align-top"
        @click.prevent.stop="cancelReg"
      >
        Отмена
      </button>
    </div>
  </div>
</template>

<script>
import AuthorizationService from "@/js/api/Base/AuthorizationService";
import YoInput from "@app/components/_ui/YoInput.vue";
import Timer from "@app/components/_ui/Loaders/Timer/Timer.vue";
import {extend, localize, ValidationObserver, ValidationProvider} from "vee-validate";
import {mask} from "vue-the-mask";
import ru_not from "@app/util/validate/messages-empty.json";
import {required} from "vee-validate/dist/rules";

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
  computed: {

    agentType() {
      return 'agent';
    },
  },
  methods: {

    async createUser() {

      AuthorizationService.registerUser(this.client).then(async (result) => {
        window.location.href = '/'
      }).catch(error => {
        if (error.response.data.errors) {
          this.$refs.registrationForm.setErrors(error.response.data.errors);
        } else if (error.response.data.message) {
          this.$refs.registrationForm.setErrors({
            inn: error.response.data.message
          });
        } else {
          this.$toast.error('При регистрации возникла ошибка:(')
        }
      }).finally(() => {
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
