<template>
  <div>
    <!-- Расчет заработной платы МОП -->
    <div class="box">
      <div class="flex items-center px-5 py-5 sm:py-3 border-b">
        <h2 class="font-medium text-base mr-auto">
          Расчет заработной платы МОП
        </h2>
      </div>
      <div class="p-5">
        <div class="grid grid-cols-12 gap-2">
          <div class="col-span-12 lg:col-span-12 2xl:col-span-4">
            <yo-input
              v-model="settings.PERSONNEL_SALARY_MIN"
              label="Минимальный оклад"
              @change="save('PERSONNEL_SALARY_MIN', settings.PERSONNEL_SALARY_MIN)"
            />
          </div>
          <div class="col-span-12 lg:col-span-12 2xl:col-span-4">
            <yo-input
              v-model="settings.PERSONNEL_SALARY_STEP"
              label="Шаг увелечения оклада"
              @change="save('PERSONNEL_SALARY_STEP', settings.PERSONNEL_SALARY_STEP)"
            />
          </div>
          <div class="col-span-12 lg:col-span-12 2xl:col-span-4">
            <yo-input
              v-model="settings.PERSONNEL_SALARY_MAX"
              label="Максимальный оклад"
              @change="save('PERSONNEL_SALARY_MAX', settings.PERSONNEL_SALARY_MAX)"
            />
          </div>
          <div class="col-span-12 lg:col-span-12 2xl:col-span-12">
            <yo-input
              v-model="settings.PERSONNEL_SALARY_INCOME"
              label="Значение дохода, при достижении которого идет увеличение оклада"
              @change="save('PERSONNEL_SALARY_INCOME', settings.PERSONNEL_SALARY_INCOME)"
            />
          </div>
          <div class="col-span-12 lg:col-span-12 2xl:col-span-12">
            <yo-input
              v-model="settings.PERSONNEL_SALARY_MONTH"
              label="Количество месяцев, в течении которых расчитывается средний доход"
              @change="save('PERSONNEL_SALARY_MONTH', settings.PERSONNEL_SALARY_MONTH)"
            />
          </div>
          <div class="col-span-12 lg:col-span-12 2xl:col-span-12">
            <yo-input
              v-model="settings.PERSONNEL_SALARY_INCOME_LIMIT"
              label="Значение дохода, которое сбрасывает оклад на минимум"
              @change="save('PERSONNEL_SALARY_INCOME_LIMIT', settings.PERSONNEL_SALARY_INCOME_LIMIT)"
            />
          </div>
        </div>
      </div>
    </div>
    <!-- Интеграция YoFin API -->
    <div class="box mt-4">
      <div class="flex items-center px-5 py-5 sm:py-3 border-b">
        <h2 class="font-medium text-base mr-auto">
          Интеграция YoFin API
        </h2>
      </div>
      <div class="p-5">
        <div class="grid grid-cols-12 gap-2">
          <div class="col-span-12 lg:col-span-12 2xl:col-span-6">
            <yo-input
              v-model="settings.YOFIN_API_URL"
              label="URL"
              @change="save('YOFIN_API_URL', settings.YOFIN_API_URL)"
            />
          </div>
          <div class="col-span-12 lg:col-span-12 2xl:col-span-6">
            <yo-input
              v-model="settings.YOFIN_API_TOKEN"
              label="Ключ доступа"
              @change="save('YOFIN_API_TOKEN', settings.YOFIN_API_TOKEN)"
            />
          </div>
        </div>
      </div>
    </div>
    <!-- Интеграция AMO CRM -->
    <div class="box mt-4">
      <div class="flex items-center px-5 py-5 sm:py-3 border-b">
        <h2 class="font-medium text-base mr-auto">
          Интеграция AMO CRM
        </h2>
      </div>
      <div class="p-5">
        <div class="grid grid-cols-12 gap-2">
          <div class="col-span-12 lg:col-span-12 2xl:col-span-6">
            <yo-input
              v-model="settings.AMO_CRM_URL"
              label="URL"
              @change="save('AMO_CRM_URL', settings.AMO_CRM_URL)"
            />
          </div>
          <div class="col-span-12 lg:col-span-12 2xl:col-span-6">
            <yo-input
              v-model="settings.AMO_CRM_TOKEN"
              label="Ключ доступа"
              @change="save('AMO_CRM_TOKEN', settings.AMO_CRM_TOKEN)"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import BasicInfo from "@app/Page/Users/Show/Pages/Profile/_components/BasicInfo.vue";
import AdditionalInfo from "@app/Page/Users/Show/Pages/Profile/_components/AdditionalInfo.vue";
import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import SettingService from "@/js/api/Setting/SettingService";

export default {
  name: 'Index',
  components: {YoMultiSelect, AdditionalInfo, BasicInfo},
  data() {
    return {
      settings: {
        YOFIN_API_URL: null,
        YOFIN_API_TOKEN: null,
        AMO_CRM_URL: null,
        AMO_CRM_TOKEN: null,
      },
    };
  },
  mounted() {
    this.getSettings();
  },
  methods: {
    async getSettings() {
      const response = await SettingService.getSettings();
      this.settings = {...this.settings, ...response};
    },
    async save(name, value) {
      await SettingService.updateSetting(name, value);
    },
  },
};
</script>
