<template>
  <div id="agentProfileSetting" class="box mt-4">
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
            <button class="btn btn-secondary mr-2" @click="notificationTest">Проверить работу уведомлений</button>
            <button class="btn btn-primary mr-2" @click="saveField">Сохранить</button>
            <button class="btn _light" @click="$emit('cancel')">Отмена</button>
          </div>
        </div>
      </ValidationObserver>
    </div>

  </div>
</template>

<script>

import {extend, localize, ValidationObserver, ValidationProvider} from "vee-validate";
import AuthUserService from "@/js/api/Base/AuthUserService";
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: "Profile",
  components: {
    YoMultiSelect,
    YoSelect,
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
        timezone: null,
      },
      changePassword: false,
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
    this.user.lastName = this.$store.getters["user/lastName"];
    this.user.firstName = this.$store.getters["user/firstName"];
    this.user.middleName = this.$store.getters["user/middleName"];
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
    notificationTest() {
      console.log('Notification Test')
      navigator.serviceWorker.getRegistration().then((registration) => {
        registration.showNotification('Проверка уведомлений', {
          icon: '/images/logo/logo.png',
          body: `Всё работает, ${this.user.firstName} ${this.user.middleName} 🤗`,
          tag: 'notification-test',
        }).then(() => {
          console.log('Проверка уведомлений: открыли уведомление')
        });
      });
    },
  },
}
</script>

<style scoped>

</style>
