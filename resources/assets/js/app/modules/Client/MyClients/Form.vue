<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'my-clients-index'}">Мои клиенты</yo-breadcrumb-item>
          <yo-breadcrumb-item
            v-if="uuid"
            :to="{name: 'my-clients-edit', query: { uuid: uuid }}"
          >
            Редактирование
          </yo-breadcrumb-item>
          <yo-breadcrumb-item
            v-else
            :to="{name: 'my-clients-create'}"
          >
            Добавить
          </yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>
    <div class="content-wrapper">
      <div class="content-head">
        <h2 class="content-head_title">
          Мои клиенты - Добавить
        </h2>
      </div>

      <div class="row mb-3">
        <validation-observer
          ref="validationInn" tag="div"
          class="col-3"
        >
          <yo-validation v-slot="validation" :rules="{required: true, validInn: true}">
            <yo-inn
              v-model="fields.principal.inn"
              :has-errors="validation.hasErrors"
              :disable="!!formType"
              label="ИНН"
              placeholder="Введите ИНН"
            />
          </yo-validation>
        </validation-observer>

        <div
          v-if="!formType"
          class="col-3"
        >
          <button
            @click="create()"
            class="btn btn-primary _hide_sm_text mt-6"
          >
            Далее
          </button>
        </div>
      </div>

      <div v-if="created">
        <validation-observer
          ref="validationForm"
          tag="div"
        >
          <basic-info
            :fields="fields.principal"
            :sectionState="sectionsState.basicInfo"
          />
          <applicant-info
            v-if="formType === formTypes.UL"
            :fields="fields.principal"
            :sectionState="sectionsState.applicantInfo"
          />
          <shareholders-info
            v-if="formType === formTypes.UL"
            :fields="fields.shareholders"
            :sectionState="sectionsState.shareholdersInfo"
          />
          <director-info
            v-if="formType === formTypes.UL"
            :fields="fields.director"
            :sectionState="sectionsState.directorInfo"
          />
          <beneficiaries-info
            :fields="fields.beneficiaries"
            :sectionState="sectionsState.beneficiariesInfo"
          />
          <balances
            :fields="fields.balances"
            :sectionState="sectionsState.balances"
            :prefillBalances="prefillBalances"
          />
          <documents
            :uuid="uuid"
            :fields="fields.documents"
            :sectionState="sectionsState.documents"
          />
        </validation-observer>

        <div>
          <button
            @click="save()"
            class="btn"
          >
            Сохранить как черновик
          </button>
          <button
            @click="sent()"
            class="btn ml-3 btn-primary"
          >
            Сохранить
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { SectionsStateEnum } from "@/js/api/Enums/EnumList";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import {extend, localize, ValidationObserver} from "vee-validate";
import YoInn from "@app/components/_ui/Specific/YoInn.vue";
import {validInn } from "@app/util/validate/custom-rules";
import ru_not from "@app/util/validate/messages-empty.json";
import ApplicantInfo from "@app/modules/Client/MyClients/FormSections/ApplicantInfo.vue";
import ShareholdersInfo from "@app/modules/Client/MyClients/FormSections/ShareholdersInfo.vue";
import DirectorInfo from "@app/modules/Client/MyClients/FormSections/DirectorInfo.vue";
import BeneficiariesInfo from "@app/modules/Client/MyClients/FormSections/BeneficiariesInfo.vue";
import BasicInfo from "@app/modules/Client/MyClients/FormSections/BasicInfo.vue";
import Balances from "@app/modules/Client/MyClients/FormSections/Balances.vue";
import Documents from "@app/modules/Client/MyClients/FormSections/Documents.vue";
import ApiMyClientsService from "@/js/api/MyClientsService";

extend("validInn", validInn);
localize("ru_not", ru_not);

export default {
  name: 'Form',

  components: {
    Documents,
    Balances,
    BasicInfo,
    BeneficiariesInfo,
    DirectorInfo,
    ShareholdersInfo,
    ApplicantInfo,
    YoInn,
    YoValidation,
    ValidationObserver
  },

  data() {
    return {
      saving: false,
      formType: null,
      uuid: null,
      created: false,
      fields: {
        principal: {},
        shareholders: [],
        director: {},
        beneficiaries: [],
        balances: {},
        documents: {},
      },
      prefillBalances: null,
      sectionsState: {
        applicantInfo: SectionsStateEnum.DEFAULT,
        shareholdersInfo: SectionsStateEnum.DEFAULT,
        directorInfo: SectionsStateEnum.DEFAULT,
        beneficiariesInfo: SectionsStateEnum.DEFAULT,
        basicInfo: SectionsStateEnum.DEFAULT,
        balances: SectionsStateEnum.DEFAULT,
        documents: SectionsStateEnum.DEFAULT,
      },
      formTypes: {
        IP: 'IP',
        UL: 'LEGAL',
      }
    }
  },

  created() {
    if (this.$route.query.uuid) {
      this.load(this.$route.query.uuid)
    }
  },

  methods: {
    async load(uuid) {
      this.$loader.show();
      const result = await ApiMyClientsService.edit(uuid)

      this.uuid = result.uuid
      this.fields = JSON.parse(result.draft)
      this.formType = result.type

      this.created = true
      this.$loader.hide();
    },
    async create() {
      const passed = await this.$refs.validationInn.validate()
      if (passed) {

        this.formType = this.fields.principal.inn.length === 10 ? this.formTypes.UL : this.formTypes.IP
        const result = await this.save()

        this.uuid = result.uuid
        if (result.prefillBalances) {
          this.prefillBalances = result.prefillBalances
        }
        this.created = true
      }
    },
    async save() {
      this.$loader.show();

      try {
        const result = await ApiMyClientsService.save({
          uuid: this.uuid,
          inn: this.fields.principal.inn,
          full_name: this.fields.principal?.full_name || '',
          type: this.formType,
          draft: JSON.stringify(this.fields),
        })

        this.$loader.hide()
        return result
      } catch (e) {
        this.$router.back()
      } finally {
        this.$loader.hide()
      }

    },
    async sent() {
      const passed = await this.$refs.validationForm.validate()
      if (passed) {
        this.$loader.show()
        try {
          const result = await ApiMyClientsService.sendToDigitalFace({
            uuid: this.uuid,
            inn: this.fields.principal.inn,
            data: this.fields,
          })
          if (result.success) {
            this.$toast.success('Данные успешно сохранены.')
          }
        } catch (e) {
          this.$toast.error('Что-то пошло не так.')
        }

        this.$loader.hide()
      } else {
        this.$toast.warning('Некоторые обязательные поля не заполнены');
      }
    }
  }

};
</script>
