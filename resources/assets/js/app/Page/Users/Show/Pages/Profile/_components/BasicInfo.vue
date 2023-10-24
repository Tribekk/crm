<template>
  <div class="w-100">
    <ValidationObserver ref="editUserForm">
      <div class="row">

        <div class="col-12 col-md-6 ">
          <div class="form-group">
            <label for="lastName">Фамилия</label>
            <validation-provider name="firstName" rules="required" v-slot="v">
              <input
                v-model="user.lastName"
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
        <div class="col-12 col-md-6 ">
          <div class="form-group">
            <label for="firstName">Имя</label>
            <validation-provider name="firstName" rules="required" v-slot="v">
              <input
                v-model="user.firstName"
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
        <div class="col-12 col-md-6 ">
          <div class="form-group">
            <label for="middleName">Отчество</label>
            <validation-provider name="middleName" rules="required" v-slot="v">
              <input
                v-model="user.middleName"
                :class="{_error:v.failed}"
                :disabled="!isEditable"
                rules="required"
                type="text"
                class="form-control"
                id="middleName"
                autocomplete="off"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-12 col-md-3">
          <div class="form-group">
            <label for="gender">Пол</label>
            <validation-provider name="gender" rules="required" v-slot="v">
              <yo-gender-select
                v-model="user.gender"
                :has-errors="v.errors[0]"
                id="gender"
              />
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-12 col-md-3">
          <div class="form-group">
            <label for="phone">Телефон</label>
            <validation-provider name="phone" rules="required" v-slot="v">
              <input
                v-model="user.phone"
                :class="{_error:v.failed}"
                :disabled="!isEditable"
                type="text"
                class="form-control"
                id="phone"
                autocomplete="off"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="col-12 col-md-3">
          <div class="form-group">
            <label for="email">Email</label>
            <validation-provider name="email" rules="required" v-slot="v">
              <input
                v-model="user.email"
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
        <div class="col-12 col-md-3">
          <div class="form-group">
            <label for="timezone">Часовой пояс</label>
            <validation-provider name="timezone" rules="required" v-slot="v">
              <select
                v-model="user.timezone"
                id="timezone"
                name="timezone"
                class="form-control"
              >
                <option
                  v-for="timezone in getTimezones()"
                  :key="timezone.timezone"
                  :value='timezone.timezone'
                >
                  {{ timezone.timezone }} - ({{ timezone.gmt }})
                </option>
              </select>
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>
        </div>
        <div class="row">
          <div class="col-12 col-md-6">
            <div class="form-group">
              <label>Пароль</label>
              <validation-provider name="password" :rules='{ passwordSymbols: true, passwordLength: { min: 8, max: 20 } }' v-slot="v">
                <div class="input-group">
                  <input
                    v-model="user.password"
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
              <validation-provider name="passwordConfirmation" :rules='{ passwordConfirmation: { password: user.password } }' v-slot="v">
                <div class="input-group">
                  <input
                    v-model="user.passwordConfirmation"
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
        <div v-if="isEditable" class="flex gap-2 mt-4">
            <button @click="saveMainInfo" class="btn btn-primary">Сохранить</button>
            <button @click="resetForm" class="btn">Отмена</button>
        </div>
      </div>
    </ValidationObserver>
  </div>
</template>

<script>
import ApiUserService from "@/js/api/UserService";
import { extend, localize } from 'vee-validate';
import { ValidationProvider, ValidationObserver } from 'vee-validate';
import { required } from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import YoGenderSelect from "@app/components/_ui/Specific/YoGenderSelect.vue";
import {passwordConfirmation, passwordLength, passwordSymbols} from "@app/util/validate/custom-rules";

localize('ru_not', ru_not);
extend('required', required);
extend('passwordLength', passwordLength);
extend('passwordConfirmation', passwordConfirmation);
extend('passwordSymbols', passwordSymbols);

export default {
  name: 'BasicInfo',
  props: {
    user: {
      required: true
    }
  },
  components: {
    YoGenderSelect,
    ValidationProvider,
    ValidationObserver
  },
  data() {
    return {
      originUser: {},
    }
  },
  created() {
    this.originUser = {...this.user};
  },
  computed:{
    isEditable(){
      return this.$store.getters['user/hasPermission'](['users.update'])
    }
  },
  methods: {
    getTimezones() {
      let timezones = Intl.supportedValuesOf('timeZone');
      return timezones.map((timezone) => {
        return {
          timezone: timezone,
          gmt: this.getGMT(timezone),
        }
      })
    },

    // получает GMT смещение, не уверен, что работает правильно
    getGMT(timezone) {
      return Intl.DateTimeFormat('ru', {
        timeZoneName: "short",
        timeZone: timezone,
      })
        .formatToParts()
        .find((i) => i.type === "timeZoneName").value;
    },
    async saveMainInfo() {

      const validationPassed = await this.$refs.editUserForm.validate();
      if (!validationPassed) {
        return;
      }

      this.$loader.show();
      try {
        const result = await ApiUserService.update(this.user.id, this.user);
        if (result) {
          this.originuser = {...this.user};
          this.$toast.success('Изменения сохранены');
        }
      } catch(e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();

    },
    async resetForm() {
      this.user = {...this.originuser};
    }
  },
};
</script>

<style scoped>

</style>
