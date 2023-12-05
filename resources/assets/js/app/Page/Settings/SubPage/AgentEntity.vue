<template>
  <validation-observer ref="validationObserver" class="box" tag="div" id="agentProfileEntity">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b">
      <h2 class="font-medium text-base mr-auto">
        Профиль
      </h2>
    </div>
    <div class="p-5">
      <div class="grid grid-cols-12 gap-2">
        <div class="col-span-12 lg:col-span-12 2xl:col-span-5">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.shortName"
              :has-errors="validation.hasErrors"
              label="Наименование"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 2xl:col-span-7">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.fullName"
              :has-errors="validation.hasErrors"
              label="Полное наименование"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-3">
          <yo-validation v-slot="validation" :rules="{required: true, validInn: true}">
            <yo-inn
              v-model="agent.inn"
              :has-errors="validation.hasErrors"
              label="ИНН"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-3">
          <yo-validation v-slot="validation" :rules="{validBik: true, required: true}">
            <yo-bank-bik
              v-model="agent.bankBik"
              v-on:update:bank="updateBankInfo"
              @input="resetBankInfo"
              :has-errors="validation.hasErrors"
              label="БИК"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-6">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.bankName"
              v-tooltip="'Поле автоматически заполняется после ввода БИК'"
              :has-errors="validation.hasErrors"
              :disabled="true"
              label="Наименование банка"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 md:col-span-4">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-bank-account-number
              v-model="agent.accountNumber"
              :has-errors="validation.hasErrors"
              label="Р/С"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 md:col-span-4">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.bankAccountNumber"
              v-tooltip="'Поле автоматически заполняется после ввода БИК'"
              :has-errors="validation.hasErrors"
              :disabled="true"
              label="Кор. счет"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 md:col-span-4">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-select
              v-model="agent.taxationSystem"
              :list="['ОСН', 'УСН']"
              :has-errors="validation.hasErrors"
              label="Система налогообложения"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 md:col-span-12">
          <yo-input
            v-model="agent.address"
            label="Юридический адрес"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 md:col-span-4">
          <yo-input
            v-model="agent.lastName"
            label="Фамилия руководителя"
            placeholder="Введите фамилию"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 md:col-span-4">
          <yo-input
            v-model="agent.firstName"
            label="Имя"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 md:col-span-4">
          <yo-input
            v-model="agent.middleName"
            label="Отчество"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-4">
          <yo-input
            v-model="agent.position"
            label="Должность руководителя"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-4">
          <yo-input
            v-model="agent.basedOn"
            label="Руководитель действует на основании"
            placeholder="Введите значение"
          />
        </div>
        <div
          v-if="agent.inn && agent.inn.length === 10"
          class="col-span-12 sm:col-span-6 2xl:col-span-4"
        >
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.kpp"
              :has-errors="validation.hasErrors"
              label="КПП"
            />
          </yo-validation>
        </div>
      </div>

    </div>
    <div class="p-5">
      <button type="button" @click="saveMainInfo" class="btn btn-primary">Сохранить</button>
      <button type="button" @click="resetForm" class="btn ml-4">Отмена</button>
    </div>
  </validation-observer>
</template>

<script>
import ApiAgentService from "@/js/api/AgentService";

import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoBankBik from "@app/components/_ui/Specific/YoBankBik.vue";
import {extend, localize, ValidationObserver} from "vee-validate";
import {validBik, validInn} from "@/js/app/util/validate/custom-rules";
import ru_not from "@/js/app/util/validate/messages-empty.json";
import YoInput from "@app/components/_ui/YoInput.vue";
import {required, regex} from "vee-validate/dist/rules";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoInn from "@app/components/_ui/Specific/YoInn.vue";
import YoBankAccountNumber from "@app/components/_ui/Specific/YoBankAccountNumber.vue";

extend("validBik", validBik);
extend("validInn", validInn);
extend("required", required);
extend("regex", regex);
localize("ru_not", ru_not);

export default {
  name: "AgentEntity",
  components: {YoBankAccountNumber, YoInn, YoSelect, YoInput, YoValidation, YoBankBik, ValidationObserver},
  data() {
    return {
      originAgent: {},
      agent: {}
    }
  },
  created() {
    this.loadMainInfo();
  },
  methods: {
    async loadMainInfo() {
      const data = await ApiAgentService.getAuthAgent()
      if (data) {
        this.agent = {...data};
        this.originAgent = {...data};
        this.$emit('update', this.agent);
      }
    },
    async saveMainInfo() {
      const passed = await this.$refs.validationObserver.validate();
      if (!passed) {
        return;
      }

      this.$loader.show();
      try {
        const result = await ApiAgentService.updateAuth(this.agent);
        if (result) {
          this.originAgent = {...this.agent};
          this.$toast.success('Изменения сохранены');
          this.$emit('update', this.agent);
        }
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },
    async resetForm() {
      this.agent = {...this.originAgent};
      this.$emit('update', this.agent);
    },
    updateBankInfo(bankInfo) {
      this.agent.bankName = bankInfo?.name || null;
      this.agent.bankAccountNumber = bankInfo?.ks || null;
    },
    resetBankInfo() {
      this.agent.bankName = '';
      this.agent.bankAccountNumber = '';
    },
  },
}
</script>

<style scoped>

</style>
