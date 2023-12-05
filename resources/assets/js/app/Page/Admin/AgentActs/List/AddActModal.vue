<template>
  <modal ref="addActModal" :click-outside="false">
    <template v-slot:title>
      Добавить акт
    </template>
    <template v-slot:body>

      <validation-observer ref="validationObserver" v-slot="{invalid}">

        <div class="grid grid-cols-12 gap-2">
          <div class="col-span-4">
            <yo-validation
              v-slot="validation"
              :rules="{required: true, min_value: 1}"
            >
              <yo-currency-input
                v-model="act.commission"
                :has-errors="validation.hasErrors"
                label="КВ, ₽"
              />
            </yo-validation>
          </div>

          <div class="col-span-4">
            <yo-validation
              v-slot="validation"
              :rules="{required: true, min_value: 1}"
            >
              <yo-currency-input
                v-model="act.sum"
                :has-errors="validation.hasErrors"
                label="Сумма БГ, ₽"
              />
            </yo-validation>
          </div>

          <div class="col-span-4">
            <yo-validation
              v-slot="validation"
              :rules="{required: true, min_value: 1}"
            >
              <yo-currency-input
                v-model="act.count"
                :has-errors="validation.hasErrors"
                :precision="0"
                label="Кол-во заявок, шт"
              />
            </yo-validation>
          </div>

        </div>

        <div class="grid grid-cols-12 gap-2 mt-3">
          <div class="col-span-12">
            <yo-validation
              v-slot="validation"
              :rules="{required: true}"
            >
              <yo-multi-select
                v-model="act.agent"
                @search-change="fillAgentList"
                :options="agentList"
                :loading="isAgentListLoading"
                :has-errors="validation.hasErrors"
                id="act-agent-id"
                label="Агент"
                option-key="name"
                value-key="id"
                placeholder="Выберите агента"
              />
            </yo-validation>
          </div>

          <div class="col-span-4">
            <yo-validation
              v-slot="validation"
              :rules="{required: true}"
            >
              <yo-select
                v-model="act.agreementTarget"
                :list="BankAgreementTargetEnum.array()"
                :has-errors="validation.hasErrors"
                label="Организация"
                value-key="id"
                option-key="title"
              />
            </yo-validation>
          </div>

          <div class="col-span-4">
            <yo-validation
              v-slot="validation"
              :rules="{required: true}"
            >
              <yo-select
                v-model="act.year"
                :list="years"
                :has-errors="validation.hasErrors"
                label="Год"
              />
            </yo-validation>
          </div>

          <div class="col-span-4">
            <yo-validation
              v-slot="validation"
              :rules="{required: true}"
            >
              <yo-select
                v-model="act.month"
                :list="localeMonthList()"
                :has-errors="validation.hasErrors"
                label="Месяц"
                value-key="id"
                option-key="title"
              />
            </yo-validation>
          </div>

        </div>

        <div class="grid grid-cols-12 gap-2 mt-3">

          <div class="col-span-4">
            <yo-validation
              v-slot="validation"
              :rules="{required: true}"
            >
              <label>Документ</label>
              <yo-file
                v-model="actFile"
                :class-list="['w-100']"
                :has-errors="validation.hasErrors"
                label="Загрузить акт"
                accept=".doc,.docx"
              />
            </yo-validation>
          </div>

          <div class="col-span-8 flex items-center">
            <span v-if="actFile?.name" class="mt-4">
              {{ actFile.name }}
            </span>
          </div>

        </div>

        <div class="mt-3 text-right">
          <button
            @click="createAct"
            :disabled="invalid"
            class="btn btn-primary"
          >
            Создать
          </button>
          <button
            @click="hide"
            class="btn"
          >
            Отмена
          </button>
        </div>

      </validation-observer>
    </template>
  </modal>
</template>

<script>
import { extend, localize } from 'vee-validate';
import {  ValidationObserver } from 'vee-validate';
import { required,min_value } from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import {handleRequestException, localeMonthList} from "@app/util/helper";

import {BankAgreementTargetEnum} from "@/js/api/Enums/EnumList";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoCurrencyInput from "@app/components/_ui/YoCurrencyInput.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoMultiSelect from "@app/components/_ui/YoMultiSelect.vue";
import ApiAgentService from "@/js/api/AgentService";
import YoFile from "@app/components/_ui/YoFile.vue";
import ApiAgentActsService from "@/js/api/Admin/AgentActsService";

localize('ru_not', ru_not);
extend('required', required);
extend('min_value', min_value);

export default {
  name: "AddActModal",
  components: {YoFile, YoMultiSelect, YoSelect, YoCurrencyInput, YoValidation, Modal, ValidationObserver},

  computed: {

    currentMonth() {
      return new Date().getMonth() + 1;
    },

    currentYear() {
      return new Date().getFullYear();
    },

    months() {
      const result = [];

      for (const month of localeMonthList()) {
        if (this.modelValue === this.currentYear) {
          if (month.id > this.currentMonth) {
            break;
          }
        }
        result.push(month);
      }

      return result;
    },

    years() {
      const result = [];
      for (let year = this.startYear; year <= this.currentYear; year++) {
        result.push(year);
      }
      return result;
    },

  },

  data() {
    return {
      localeMonthList,
      BankAgreementTargetEnum,
      startYear: 2020,
      act: {
        year: new Date().getFullYear(),
        month: (new Date().getMonth()) + 1,
        commission: 0,
        sum: 0,
        count: 0,
        agreementTarget: BankAgreementTargetEnum.INTEGRATOR.getId(),
        agent: null,
      },
      isAgentListLoading: false,
      agentList: [],
      actFile: null,
    }
  },

  created() {
    this.fillAgentList('');
  },

  methods: {

    show() {
      this.$refs.addActModal.show();
      this.actFile = null;
    },

    hide() {
      this.$refs.addActModal.hide();
    },

    async fillAgentList(string) {
      this.isAgentListLoading = true;

      try {
        const agentList = await ApiAgentService.searchAgentByName(string)
        if (agentList.length) {
          this.agentList = agentList
        } else {
          this.agentList = ['-']
        }
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }

      this.isAgentListLoading = false;
    },

    getCreateButtonTooltip(isFormValid) {
      if (!isFormValid) {
        return 'Заполните поля';
      }
      return '';
    },

    async createAct() {
      const formData = new FormData();
      formData.set('year', this.act.year);
      formData.set('month', this.act.month);
      formData.set('sum', this.act.sum);
      formData.set('commission', this.act.commission);
      formData.set('count', this.act.count);
      formData.set('agreementTarget', this.act.agreementTarget);
      formData.set('agentId', this.act.agent?.id);
      formData.set('actFile', this.actFile);

      this.$loader.show();
      try {
        await ApiAgentActsService.createAct(formData);
        this.$toast.success('Успешно');
        this.$emit('created');
        this.hide();
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      this.$loader.hide();
    },

  },

}
</script>
<style lang="scss" scoped>
//.modal .modal-wrapper .modal-content .modal-body__scroll[data-v-798825a9]
::v-deep.modal {
  .modal-wrapper {
    .modal-content {
      .modal-body__scroll,
      .modal-body.modal-body__scroll {
        overflow-y: inherit;
      }
    }
  }
}

// --yo-ring-color: rgb(var(--color-primary));
</style>
