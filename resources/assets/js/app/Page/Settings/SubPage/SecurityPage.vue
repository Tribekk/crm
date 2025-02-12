<template>
  <div>
    <div class="box">
      <div class="p-5 flex items-center">
        <div class="mr-auto">
          Пароль
        </div>
        <a v-if="!changePassword" class="color-blue-500" @click="changePassword = true">
          Изменить
        </a>
      </div>
      <div v-if="changePassword" class="p-5 flex items-center">
        <change-password
          @cancel="changePassword = false"
        />
      </div>
    </div>
  </div>
</template>

<script>
import ChangePassword from './components/ChangePassword.vue';
import {extend, ValidationObserver, ValidationProvider} from 'vee-validate';
import {required} from 'vee-validate/dist/rules';

extend('required', required);

export default {
  name: "SecurityPage",
  components: {ChangePassword, ValidationProvider, ValidationObserver},
  data() {
    return {
      changePassword: false,
      confirming: false,
      qrCode: null,
      confirmationCode: null,
      setupKey: false,
      recoveryCodes: [],
      visibleRecoveryCodes: false,
    }
  },
}
</script>

