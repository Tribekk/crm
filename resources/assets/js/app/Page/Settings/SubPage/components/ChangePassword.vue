<template>
  <div class="w-100">
    <ValidationObserver ref="changePasswordForm">
      <div class="grid grid-cols-12 gap-2">
        <div class="col-span-12 lg:col-span-4">
          <div class="form-group">
            <label for="password">Текущий пароль</label>
            <validation-provider v-slot="v" name="currentPassword" rules="required">
              <input
                id="password"
                v-model="currentPassword"
                :class="{_error:v.failed}"
                class="form-control"
                type="password"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-span-12 lg:col-span-4">
          <div class="form-group">
            <label for="new-password">Новый пароль</label>
            <validation-provider v-slot="v" name="newPassword" rules="required">
              <input
                id="new-password"
                v-model="newPassword"
                :class="{_error:v.failed}"
                class="form-control"
                type="password"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-span-12 lg:col-span-4">
          <div class="form-group">
            <label for="confirm-new-password">Повторите еще раз</label>
            <validation-provider v-slot="v" name="newConfirmPassword" rules="required">
              <input
                id="confirm-new-password"
                v-model="newConfirmPassword"
                :class="{_error:v.failed}"
                class="form-control"
                type="password"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
      </div>
    </ValidationObserver>

    <div class="mt-3 flex gap-2">
      <button class="btn btn-primary" @click="savePassword">Изменить</button>
      <button class="btn _light" @click="$emit('cancel')">Отмена</button>
    </div>

  </div>
</template>

<script>
import AuthUserService from "@/js/api/Base/AuthUserService";
import {extend, localize, ValidationObserver, ValidationProvider} from 'vee-validate';
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: 'ChangePassword',
  components: {ValidationProvider, ValidationObserver},
  data() {
    return {
      currentPassword: null,
      newPassword: null,
      newConfirmPassword: null,
    }
  },
  methods: {
    async savePassword() {
      const result = await AuthUserService.changePassword({
        currentPassword: this.currentPassword,
        newPassword: this.newPassword,
        newConfirmPassword: this.newConfirmPassword,
      })
      if (result.status === 400) {
        this.$refs.changePasswordForm.setErrors(result.data.errors);
        return;
      }
      this.$toast.success('Новый пароль сохранен!');
      this.$emit('cancel')
    }
  }
};
</script>

<style scoped>

</style>
