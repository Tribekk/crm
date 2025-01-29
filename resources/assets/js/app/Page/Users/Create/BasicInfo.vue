<template>
  <div class="w-100">
    <ValidationObserver ref="editUserForm">
      <div class="grid grid-cols-12 gap-x-5">

        <div class="col-span-12">
          <div class="form-group">
            <label>ФИО</label>
            <input
              v-model="user.fio"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-span-12 sm:col-span-6">
          <div class="form-group">
            <label>Телефон</label>
            <input v-model="user.phone" autocomplete="off" class="form-control" type="text">
          </div>
        </div>
        <div class="col-span-12 sm:col-span-6">
          <div class="form-group">
            <label>Email</label>
            <input
              v-model="user.email"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-span-12 sm:col-span-6">
          <div class="form-group">
            <label>Пароль</label>
            <validation-provider v-slot="v" name="password" rules="required">
              <div class="input-group">
                <input
                  v-model="user.password"
                  :class="{_error:v.failed}"
                  autocomplete="off"
                  class="form-control"
                  type="password"
                >
              </div>
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-span-12 sm:col-span-6">
          <div class="form-group">
            <label>Подтверждение пароля</label>
            <validation-provider v-slot="v" name="passwordConfirmation" rules="required">
              <div class="input-group">
                <input
                  v-model="user.passwordConfirmation"
                  :class="{_error:v.failed}"
                  autocomplete="off"
                  class="form-control"
                  type="password"
                >
              </div>
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
      </div>
    </ValidationObserver>
  </div>
</template>

<script>
import {extend, localize, ValidationObserver, ValidationProvider} from 'vee-validate';
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: 'BasicInfo',
  props: {
    user: {
      required: true
    }
  },
  components: {
    ValidationProvider,
    ValidationObserver
  },
};
</script>

<style scoped>

</style>
