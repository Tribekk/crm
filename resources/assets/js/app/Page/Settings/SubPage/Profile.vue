<template>
  <div id="agentProfileSetting" class="box">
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
            <validation-provider v-slot="v" name="lastName" rules="required">
              <input
                id="lastName"
                v-model="user.lastName"
                :class="{_error:v.failed}"
                class="form-control"
                type="text"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>

          </div>
          <div class="col-span-12 lg:col-span-4">

            <label class="form-label" for="firstName">Имя</label>
            <validation-provider v-slot="v" name="firstName" rules="required">
              <input
                id="firstName"
                v-model="user.firstName"
                :class="{_error:v.failed}"
                class="form-control"
                type="text"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>

          <div class="col-span-12 lg:col-span-4">
            <label class="form-label" for="middleName">Отчество</label>
            <input
              id="middleName"
              v-model="user.middleName"
              class="form-control"
              type="text"
            >
          </div>
          <div class="col-span-12 lg:col-span-6">
            <label class="form-label" for="gender">Пол</label>
            <yo-gender-select
              id="gender"
              v-model="user.gender"
            />
          </div>
          <div class="col-span-12 lg:col-span-6">
            <label class="form-label" for="email">
              Email
            </label>
            <validation-provider v-slot="v" name="email" rules="required">
              <input
                id="email"
                v-model="user.email"
                :class="{_error:v.failed}"
                class="form-control"
                type="email"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>
          </div>

          <div class="col-span-12 lg:col-span-6">
            <yo-multi-select
              v-model="timezone"
              :options="timezones"
              label="Часовой пояс"
              option-key="title"
              value-key="timezone"
              @input="timezoneOnChange"
            />
          </div>

        </div>
        <div class="grid grid-cols-12 mt-3">
          <div class="col-span-12 text-right">
            <button class="btn btn-primary mr-2" @click="saveField">Сохранить</button>
            <button class="btn _light" @click="$emit('cancel')">Отмена</button>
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
        checked
        class="switch warning_background"
        type="checkbox"
        @change="changeTheme">
    </div>

  </div>
</template>

<script>

import {retrieveTheme, THEME_DARK, turnTheme} from "@app/util/ThemeProvider";
import {extend, localize, ValidationObserver, ValidationProvider} from "vee-validate";
import AuthUserService from "@/js/api/Base/AuthUserService";
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import YoGenderSelect from "@app/components/_ui/Specific/YoGenderSelect.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoMultiSelect from "@app/components/_ui/YoMultiSelect.vue";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: "Profile",
  components: {
    YoMultiSelect,
    YoSelect,
    YoGenderSelect,
    ValidationProvider,
    ValidationObserver
  },
  data() {
    return {
      timezone: null,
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
  computed: {
    timezones() {
      let timezones = Intl.supportedValuesOf('timeZone');
      return timezones.map((timezone) => {
        return {
          timezone: timezone,
          gmt: this.getGMT(timezone),
          title: `${timezone} - (${this.getGMT(timezone)})`,
        }
      })
    },
  },
  created() {
    this.theme = retrieveTheme() === THEME_DARK;
    this.user.lastName = this.$store.getters["user/lastName"];
    this.user.firstName = this.$store.getters["user/firstName"];
    this.user.middleName = this.$store.getters["user/middleName"];
    this.user.gender = this.$store.getters["user/gender"];
    this.user.email = this.$store.getters["user/email"];
    this.user.timezone = this.$store.getters["user/timezone"];
    this.timezone = this.timezones.find(i => i.timezone === this.user.timezone);
  },
  methods: {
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
    },
    timezoneOnChange(timezone) {
      this.user.timezone = timezone.timezone;
    },
  },
}
</script>

<style scoped>

</style>
