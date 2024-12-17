<template>
  <div class="w-100">
    <ValidationObserver ref="editUserForm">
      <div class="row">
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="lastName">Фамилия</label>
            <validation-provider name="firstName" rules="required" v-slot="v">
              <input
                v-model="value.lastName"
                :class="{_error:v.failed}"
                :disabled="!isEditable"
                rules="required"
                type="text"
                class="form-control"
                id="lastName"
                autocomplete="off"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="firstName">Имя</label>
            <validation-provider name="firstName" rules="required" v-slot="v">
              <input
                v-model="value.firstName"
                :class="{_error:v.failed}"
                :disabled="!isEditable"
                rules="required"
                type="text"
                class="form-control"
                id="firstName"
                autocomplete="off"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="middleName">Отчество</label>
            <input
              v-model="value.middleName"
              :disabled="!isEditable"
              type="text"
              class="form-control"
              id="middleName"
              autocomplete="off"
            >
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div class="form-group">
            <label for="phone">Телефон</label>
            <input
              v-model="value.phone"
              :disabled="!isEditable"
              type="text"
              class="form-control"
              id="phone"
              autocomplete="off"
            >
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div class="form-group">
            <label for="email">Email</label>
            <validation-provider name="email" rules="required" v-slot="v">
              <input
                v-model="value.email"
                :class="{_error:v.failed}"
                :disabled="!isEditable"
                id="email"
                type="text"
                class="form-control"
                autocomplete="off"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="row">
          <div class="col-12 col-md-6">
            <div class="form-group">
              <label>Пароль</label>
              <validation-provider name="password"
                                   :rules='{ passwordSymbols: true, passwordLength: { min: 8, max: 20 } }' v-slot="v">
                <div class="input-group">
                  <input
                    v-model="value.password"
                    :class="{_error:v.failed}"
                    class="form-control"
                    type="password"
                    autocomplete="off"
                  >
                </div>
                <span class="error_text">{{ v.errors[0] }}</span>
              </validation-provider>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="form-group">
              <label>Подтверждение пароля</label>
              <validation-provider name="passwordConfirmation"
                                   :rules='{ passwordConfirmation: { password: value.password } }' v-slot="v">
                <div class="input-group">
                  <input
                    v-model="value.passwordConfirmation"
                    :class="{_error:v.failed}"
                    type="password"
                    autocomplete="off"
                    class="form-control"
                  >
                </div>
                <span class="error_text">{{ v.errors[0] }}</span>
              </validation-provider>
            </div>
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
import YoGenderSelect from "@app/components/_ui/Specific/YoGenderSelect.vue";
import {passwordConfirmation, passwordLength, passwordSymbols} from "@app/util/validate/custom-rules";
import YoMultiSelect from "@app/components/_ui/YoMultiSelect.vue";

localize('ru_not', ru_not);
extend('required', required);
extend('passwordLength', passwordLength);
extend('passwordConfirmation', passwordConfirmation);
extend('passwordSymbols', passwordSymbols);

export default {
  name: 'BasicInfo',
  props: {
    value: {
      required: true
    }
  },
  components: {
    YoMultiSelect,
    YoGenderSelect,
    ValidationProvider,
    ValidationObserver
  },
  computed: {
    isEditable() {
      return this.$store.getters['user/hasPermission'](['users.update'])
    },
  },
};
</script>

<style scoped>

</style>
