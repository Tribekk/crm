<template>
  <div class="box" id="agentProfileSetting">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b">
      <h2 class="font-medium text-base mr-auto">
        Профиль
      </h2>
    </div>

    <div class="p-5">
      <ValidationObserver ref="changeInfoForm">
        <div class="grid grid-cols-12 gap-2">
          <div class="col-span-12 lg:col-span-4">

            <label class="form-label" for="lastName">Фамилия</label>
            <validation-provider name="lastName" rules="required" v-slot="v">
              <input
                v-model="user.lastName"
                :class="{_error:v.failed}"
                class="form-control"
                type="text"
                id="lastName"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>

          </div>
          <div class="col-span-12 lg:col-span-4">

            <label class="form-label" for="firstName">Имя</label>
            <validation-provider name="firstName" rules="required" v-slot="v">
              <input
                v-model="user.firstName"
                :class="{_error:v.failed}"
                class="form-control"
                type="text"
                id="firstName"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>

          <div class="col-span-12 lg:col-span-4">
            <label class="form-label" for="middleName">Отчество</label>
            <validation-provider name="middleName" rules="required" v-slot="v">
              <input
                v-model="user.middleName"
                :class="{_error:v.failed}"
                class="form-control"
                type="text"
                id="middleName"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>

          </div>
          <div class="col-span-12 lg:col-span-6">

            <label class="form-label" for="gender">Пол</label>
            <validation-provider name="gender" rules="required" v-slot="v">
              <yo-gender-select
                v-model="user.gender"
                :class="{_error:v.failed}"
                id="gender"
              />
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>

          </div>
          <div class="col-span-12 lg:col-span-6">

            <label class="form-label" for="email">
              Email
            </label>
            <validation-provider name="email" rules="required" v-slot="v">
              <input
                v-model="user.email"
                :class="{_error:v.failed}"
                type="email"
                class="form-control"
                id="email"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>

          </div>

          <div class="col-span-12 lg:col-span-6">

            <label class="form-label" for="timezone">
              Часовой пояс
            </label>
            <validation-provider name="timezone" rules="required" v-slot="v">
              <select
                v-model="user.timezone"
                name="timezone"
                id="timezone"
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
        <div class="grid grid-cols-12 mt-3">
          <div class="col-span-12 text-right">
            <button @click="saveField" class="btn btn-primary mr-2">Сохранить</button>
            <button @click="$emit('cancel')" class="btn _light">Отмена</button>
          </div>
        </div>
      </ValidationObserver>
    </div>

    <div class="p-5 border-t flex items-center">
      <div class="mr-auto">
        Тёмная тема
      </div>
      <input
        v-model="theme"
        @change="changeTheme"
        type="checkbox"
        class="switch warning_background"
        checked>
    </div>

  </div>
</template>

<script>

import {retrieveTheme, THEME_DARK, turnTheme} from "@app/util/ThemeProvider";
import {ValidationObserver, ValidationProvider} from "vee-validate";
import AuthUserService from "@/js/api/Base/AuthUserService";
import {extend, localize} from 'vee-validate';
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import YoGenderSelect from "@app/components/_ui/Specific/YoGenderSelect.vue";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: "Profile",
  components: {
    YoGenderSelect,
    ValidationProvider,
    ValidationObserver
  },
  data() {
    return {
      user: {
        lastName: '',
        firstName: '',
        middleName: '',
        email: '',
        gender: '',
        timezone: null,
      },
      changePassword: false,
      theme: null,
    }
  },
  created() {
    this.theme = retrieveTheme() === THEME_DARK;
    this.user.lastName = this.$store.getters["user/lastName"];
    this.user.firstName = this.$store.getters["user/firstName"];
    this.user.middleName = this.$store.getters["user/middleName"];
    this.user.gender = this.$store.getters["user/gender"];
    this.user.email = this.$store.getters["user/email"];
    this.user.timezone = this.$store.getters["user/timezone"];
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
      }).formatToParts().find((i) => i.type === "timeZoneName").value;
    },
    changeTheme() {
      turnTheme();
    },
    async saveField() {
      const success = await this.$refs.changeInfoForm.validate();
      if (!success) {
        return;
      }
      const result = await AuthUserService.update({...this.user})

      if (result.status === 400) {
        this.$refs.changefioForm.setErrors(result.data.errors);
        return;
      }
      this.$toast.success('Данные сохранены!');
      this.$emit('cancel')
    }
  },
}
</script>

<style scoped>

</style>
