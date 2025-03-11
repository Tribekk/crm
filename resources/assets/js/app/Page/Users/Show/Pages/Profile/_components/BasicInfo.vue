<template>
  <div class="w-100">
    <ValidationObserver ref="editUserForm">
      <div class="row">
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="lastName">Фамилия</label>
            <validation-provider v-slot="v" name="firstName" rules="required">
              <input
                id="lastName"
                v-model="value.lastName"
                :class="{_error:v.failed}"
                :disabled="!isEditable"
                autocomplete="off"
                class="form-control"
                rules="required"
                type="text"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="firstName">Имя</label>
            <validation-provider v-slot="v" name="firstName" rules="required">
              <input
                id="firstName"
                v-model="value.firstName"
                :class="{_error:v.failed}"
                :disabled="!isEditable"
                autocomplete="off"
                class="form-control"
                rules="required"
                type="text"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="middleName">Отчество</label>
            <input
              id="middleName"
              v-model="value.middleName"
              :disabled="!isEditable"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="phone">Телефон</label>
            <input
              id="phone"
              v-model="value.phone"
              :disabled="!isEditable"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="email">Email</label>
            <validation-provider v-slot="v" name="email" rules="required">
              <input
                id="email"
                v-model="value.email"
                :class="{_error:v.failed}"
                :disabled="!isEditable"
                autocomplete="off"
                class="form-control"
                type="text"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label for="email">Часовой пояс</label>
            <time-zone-select v-model="value.timeZone" :disabled="!isEditable" />
          </div>
        </div>
        <div class="row">
          <div class="col-12 col-md-6">
            <div class="form-group">
              <label>Пароль</label>
              <validation-provider
                v-slot="v"
                :rules='{ passwordSymbols: true, passwordLength: { min: 8, max: 20 } }'
                name="password"
              >
                <div class="input-group">
                  <input
                    v-model="value.password"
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
          <div class="col-12 col-md-6">
            <div class="form-group">
              <label>Подтверждение пароля</label>
              <validation-provider
                v-slot="v"
                :rules='{ passwordConfirmation: { password: value.password } }'
                name="passwordConfirmation"
              >
                <div class="input-group">
                  <input
                    v-model="value.passwordConfirmation"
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
      </div>
    </ValidationObserver>
  </div>
</template>

<script>
import {extend, localize, ValidationObserver, ValidationProvider} from 'vee-validate';
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import {passwordConfirmation, passwordLength, passwordSymbols} from "@app/util/validate/custom-rules";
import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import TimeZoneSelect from "@/js/api/components/TimeZoneSelect.vue";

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
    TimeZoneSelect,
    YoMultiSelect,
    ValidationProvider,
    ValidationObserver
  },
  computed: {
    isEditable() {
      return this.$store.getters['user/hasPermission'](['user.write'])
    },
  },
};
</script>

