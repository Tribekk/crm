<template>
  <div>
    <div class="box">
      <div class="p-5 flex items-center">
        <div class="mr-auto">
          Пароль
        </div>
        <a v-if="!changePassword" @click="changePassword = true" class="color-blue-500">
          Изменить
        </a>
      </div>
      <div v-if="changePassword" class="p-5 flex items-center">
        <change-password
          @cancel="changePassword = false"
        />
      </div>
    </div>

    <h5 v-if="false" class="font-medium text-base mt-8 ml-5">Двухэтапная аутентификация</h5>
    <div v-if="false" class="box p-5 mt-4">
      <p class="font-light">
        Когда двухфакторная аутентификация включена, вам будет предложено ввести безопасный случайный токен во время
        аутентификации. Вы можете получить этот токен из приложения Google Authenticator вашего телефона
      </p>
      <button
        v-if="!twoFactorEnabled"
        @click="confirmTwoFactorEnabled"
        class="btn btn-primary mt-3"
      >
        Подключить
      </button>

      <template v-if="confirming">
        <p
          class="font-light mt-3"
        >
          Чтобы завершить включение двухфакторной аутентификации, отсканируйте следующий QR-код с помощью приложения
          authenticator вашего телефона или введите ключ настройки и введите сгенерированный OTP-код.
        </p>
        <div>
          <div
            v-if="qrCode.svg"
            v-html="qrCode.svg"
            class="mt-4"
          >
          </div>
          <div>
            Setup Key: {{ setupKey }}
          </div>

          <ValidationObserver ref="confirmCodeForm">
            <validation-provider name="confirmationCode" rules="required" v-slot="v">
              <div class="form-group mt-3 mb-2">
                <label for="confirmationCode">Код-подтверждения</label>
                <input
                  v-model="confirmationCode"
                  :class="{_error:v.failed}"
                  type="text"
                  id="confirmationCode"
                  autocomplete="off"
                  class="form-control"
                >
                <span class="error_text">{{ v.errors[0] }}</span>
              </div>
            </validation-provider>
          </ValidationObserver>
          <button
            @click="confirmedCodeTwoFactor"
            type="button"
            class="btn btn-primary _sm "
          >
            Подтвердить
          </button>

        </div>
      </template>
      <button
        v-if="twoFactorEnabled && !visibleRecoveryCodes"
        @click="showRecoveryCodes"
        type="button"
        class="btn btn-primary _sm mt-3"
      >
        Показать коды восстановления
      </button>
      <button
        v-if="twoFactorEnabled"
        @click="disableTwoFactor"
        type="button"
        class="btn btn-danger _sm mt-3"
      >
        Выключить
      </button>
      <div v-if="twoFactorEnabled && ! confirming">
        <template v-if="recoveryCodes.length>0">
          <p
            class="font-light mt-3"
          >
            Сохраните эти коды восстановления в безопасном менеджере паролей. Их можно использовать для восстановления
            доступа к вашей учетной записи, если ваше устройство двухфакторной аутентификации потеряно.
          </p>
          <div class="grid gap-1 max-w-xl mt-4 px-4 py-4 text-sm bg-gray rounded-lg">
            <div v-for="code in recoveryCodes" :key="code">
              {{ code }}
            </div>
          </div>
          <button
            v-if="visibleRecoveryCodes"
            @click="generateRecoveryCodes"
            type="button"
            class="btn btn-primary _sm mt-3"
          >
            Перегенерировать коды
          </button>
        </template>
      </div>
    </div>
  </div>
</template>

<script>
import ChangePassword from './components/ChangePassword.vue';
import TwoFactorAuthService from "@/js/api/Base/TwoFactorAuthService";
import ConfirmPasswordModal from "@app/components/Business/Modals/ConfirmPasswordModal/ConfirmPasswordModal.vue";
import { ValidationProvider, ValidationObserver, extend } from 'vee-validate';
import { required } from 'vee-validate/dist/rules';

extend('required', required);

export default {
  name: "SecurityPage",
  components: {ChangePassword, ValidationProvider, ValidationObserver},
  data() {
    return {
      changePassword: false,
      twoFactorEnabled: false,
      confirming: false,
      qrCode: null,
      confirmationCode: null,
      setupKey: false,
      recoveryCodes: [],
      visibleRecoveryCodes: false,
    }
  },
  created() {
    this.twoFactorEnabled = this.$store.getters['user/twoFactorEnabled'];
  },
  methods: {
    confirmTwoFactorEnabled() {
      return ConfirmPasswordModal.show({
        confirmed: () => {
          this.enableTwoFactor();
        },
      });
    },
    disableTwoFactor() {
      TwoFactorAuthService.disableTwoFactor()
        .then(() => {
          this.confirming = false;
          this.twoFactorEnabled = false;
        })
    },
    enableTwoFactor() {
      TwoFactorAuthService.enableTwoFactor()
        .then(() => {
          this.confirming = true;
          this.twoFactorEnabled = false;

          this.loadQrCode()
          this.loadSetupKey()
          this.loadRecoveryCodes()
        })
    },

    confirmedCodeTwoFactor() {
      TwoFactorAuthService.confirmedCodeTwoFactor({code: this.confirmationCode})
        .then(() => {
          this.qrCode = null
          this.setupKey = null
          this.confirming = false
          this.twoFactorEnabled = true
          this.$store.commit('setTwoFactorEnabled', true);
          this.$toast.success('2FA Успешно включен')
        })
        .catch(() => {
          this.$refs.confirmCodeForm.setErrors({'confirmationCode': 'Предоставленный код двухфакторной аутентификации недействительный.'})
        })
    },
    loadRecoveryCodes() {
      TwoFactorAuthService.loadRecoveryCodes()
        .then(result => {
          this.recoveryCodes = result
        })
    },
    generateRecoveryCodes() {
      TwoFactorAuthService.generateRecoveryCodes()
        .then(() => {
          this.loadRecoveryCodes();
        })
    },
    loadQrCode() {
      TwoFactorAuthService.getQrCode()
        .then(result => {
          this.qrCode = result
        })
    },
    loadSetupKey() {
      TwoFactorAuthService.getSetupKey()
        .then(result => {
          this.setupKey = result
        })
    },
    showRecoveryCodes() {
      this.loadRecoveryCodes();
      this.visibleRecoveryCodes = true;
    },
  }
}
</script>

<style scoped>

</style>
