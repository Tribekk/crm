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

        <template v-if="client.type === 'agent'">
          <div class="form-check col-span-12 flex mt-3">
            <validation-provider name="rulesConfirmed" rules="required" v-slot="v">
              <label for="rulesConfirmed" class="form-check-label">
                <input
                  v-model="rulesConfirmed"
                  name="rulesConfirmed"
                  class="form-check-input"
                  type="checkbox"
                  id="rulesConfirmed"
                >
                <span class="ms-1">
                  Согласен с применением
                  <a class="service text-primary" :href="$server.downloadUrl('storage/reglament.pdf')" target="_blank">регламента сервиса Интегратор</a>
                </span>
              </label>
              <div class="error_text">{{ v.errors[0] }}</div>
            </validation-provider>
          </div>
          <div class="form-check col-span-12 flex mt-3">
            <validation-provider name="rulesConfirmed2" rules="required" v-slot="v">
              <label for="rulesConfirmed2" class="form-check-label">
                <input
                  v-model="rulesConfirmed2"
                  name="rulesConfirmed2"
                  class="form-check-input"
                  type="checkbox"
                  id="rulesConfirmed2"
                >
                <span class="ms-1">
                  Согласен с применением
                  <a class="service text-primary" :href="$server.downloadUrl('storage/reglament_m.pdf')"
                     target="_blank">регламента сервиса Интегратор М</a>
                </span>
              </label>
              <div class="error_text">{{ v.errors[0] }}</div>
            </validation-provider>
          </div>

          <div
            v-if="showVerifyCode"
            class="form-check col-span-12 flex mt-3"
          >
            <validation-provider name="inn" rules="required" v-slot="v">
              <label class="">
                Код подтверждения
                <timer
                  v-if="showTimer"
                  @timeUp="timeUp"
                  :time="120"
                  :custom-class="'font-medium text-primary'"
                />
              </label>

              <yo-input
                v-model="verifyCode"
                :loading="loadingConfirmCode"
                @change="confirmVerifyCode"
                v-mask="'### ###'"
                :class="{_error:v.failed}"
                type="text"
                customClass="intro-x login__input form-control py-3 px-4 block"
                placeholder="000 000"
                pattern="\d{6}"
                inputmode="numeric"
                autocomplete="one-time-code"
              />
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </template>
      </div>

    </ValidationObserver>

    <div class="flex flex-col sm:flex-row gap-2 mt-4">
      <button
        v-if="showRepearVerifyCode"
        @click.prevent.stop="sendCheckVerifyCode"
        class="btn btn-primary py-3 px-4 w-full xl:mr-3 align-top"
      >
        Отправить повторно
      </button>

      <button
        v-if="!verifyCodeSend"
        @click.prevent.stop="sendCheckVerifyCode"
        class="btn btn-primary py-3 px-4 w-full xl:mr-3 align-top"
      >
        Продолжить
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
      rulesConfirmed: null,
      rulesConfirmed2: null,

      verifyCode: false,
      verifyCodeSend: false,
      showVerifyCode: false,
      showTimer: false,
      showRepearVerifyCode: false,
      loadingConfirmCode: false,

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

    this.defineUserType();
  },
  computed: {
    ...mapGetters(['domain']),
    showUserTypeSelector() {
      return !(this.isAgentDomain || this.isRegisteringByRef);
    },
    isAgentDomain() {
      return this.$store.state.domain.type === 'agent';
    },
    isRegisteringByRef() {
      return !!Cookies.get('ref');
    },
    agentType() {
      if (this.domain.type === 'agent') {
        return 'sub_agent';
      }
      return 'agent';
    },
  },
  methods: {
    timeUp() {
      if (this.showVerifyCode) {
        this.showRepearVerifyCode = true;
        this.showTimer = false;
      }
    },

    confirmVerifyCode() {
      this.loadingConfirmCode = true;
      AuthorizationService
        .confirmVerifyCode(this.client.phone, this.verifyCode)
        .then(() => {
          this.showVerifyCode = false;
          this.createUser();
        })
        .catch(() => {
          this.$toast.warning('Код введен неверно')
        })
        .finally(() => {
          this.loadingConfirmCode = false;
        })
    },

    async sendCheckVerifyCode() {
      this.$refs.registrationForm.reset();
      const success = await this.$refs.registrationForm.validate();
      if (!success) {
        return;
      }

      AuthorizationService
        .sendVerifyCode(this.client.phone, this.client.email)
        .then(() => {
          this.verifyCodeSend = true;
          this.showVerifyCode = true;
          this.showTimer = true;
        })
    },

    async createUser() {
      this.$loader.show();
      if (this.client.type === 'agent' && (!this.rulesConfirmed || !this.rulesConfirmed2)) {
        this.$toast.error('Необходимо подтвердить согласие с регламентом сервиса')
        return
      }
      AuthorizationService.registerUser(this.client)
        .then(async (result) => {
          try {
            // eslint-disable-next-line no-undef
            ym(83388388, 'reachGoal', 'regdone')
            // eslint-disable-next-line no-undef
            ym(84869281, 'reachGoal', 'lkreg')
            // eslint-disable-next-line no-undef
            ym(84869281, 'reachGoal', 'inn')
            // eslint-disable-next-line no-undef
            fbq('track', 'Lead');
            // eslint-disable-next-line no-undef
            VK.Goal('lead');
            // eslint-disable-next-line no-undef
            gtag('event', 'registerlk');
          } catch (e) {
            console.error(e);
          }
          this.loading = false;
          this.$store.commit('setShowProject', false);
          await this.$store.dispatch('loadConfig')
            .then(() => {
              this.$store.commit('setShowProject', true);
            });
          document.body.classList.remove('login');
          await this.$router.push({name: 'index'});
          this.$store.commit('setShowProject', true);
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
          this.verifyCodeSend = false;
          this.showVerifyCode = false;
          this.showTimer = false;
          this.verifyCode = null;
        })
        .finally(() => {
          this.$loader.hide();
          this.loading = false;
        });
    },

    defineUserType() {
      if (this.isAgentDomain || this.isRegisteringByRef) {
        this.client.type = 'entity';
      }
    },
    cancelReg() {
      this.$router.push({name: 'login-page'})
    },
  }

};
</script>

<style scoped>
</style>
