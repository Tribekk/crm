<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">Наша организация</div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.organizationId"
          :list="organizations"
          option-key="title"
          value-key="id"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Заказчик</div>
      <div class="col-span-2 mt-2">
        <yo-select
          v-model="deal.customerType"
          :list="customerTypes"
          option-key="title"
          value-key="id"
          @change="selectCustomerType"
        />
      </div>
      <template v-if="deal.customerType === crmDealCustomerTypeEnum.AGENT.id">
        <div class="col-span-1 text-gray-400 mt-2">Агент</div>
        <div class="col-span-2 mt-2">
          <yo-select
            v-model="agentId"
            :list="agents"
            option-key="fio"
            value-key="id"
            @change="selectAgent"
          />
        </div>
      </template>
      <template v-if="deal.customerType === crmDealCustomerTypeEnum.ENTITY.id">
        <div class="col-span-1 text-gray-400 mt-2">ИНН</div>
        <div class="col-span-2 mt-2">
          <yo-inn v-model="entity.inn" @change="searchCompany(entity.inn)"/>
        </div>
        <template v-if="!!entity.inn">
          <div class="col-span-1 text-gray-400">Наименование</div>
          <div class="col-span-2 relative">
            <yo-select
              v-if="companies.length > 1"
              v-model="entity.id"
              :list="companies"
              class="col-span-2"
              option-key="title"
              value-key="id"
              @change="selectCompanyChange"
            />
            <yo-input
              v-else
              v-model="entity.fullName"
            />
          </div>
          <div class="col-span-1 text-gray-400">ОГРН</div>
          <div class="col-span-2">
            <yo-ogrn v-model="entity.ogrn"/>
          </div>
          <div class="col-span-1 text-gray-400">Раб. тел</div>
          <div class="col-span-2">
            <yo-phone
              v-model="entity.contactPhone"
              placeholder="Введите номер телефона"
            />
          </div>
          <div class="col-span-1 text-gray-400">Email</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.contactEmail"
              placeholder="Введите email"
              type="email"
            />
          </div>
          <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
            Расчетный счет
          </div>
          <div class="col-span-1 text-gray-400">БИК</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.bankBik"
              placeholder="БИК банка"
              @change="loadBankByBik"
            />
          </div>
          <div class="col-span-1 text-gray-400">Расчетный счет</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.bankAccountNumber"
              placeholder="Расчетный счет"
            />
          </div>
          <div class="col-span-1 text-gray-400">Банк</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.bankName"
              :disabled="true"
              placeholder="Банк"
            />
          </div>
          <div class="col-span-1 text-gray-400">Корреспондентский счет</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.bankCorrespondentAccount"
              :disabled="true"
              placeholder="Корреспондентский счет"
            />
          </div>
          <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
            Данные подписанта
          </div>
          <div class="col-span-1 text-gray-400">Фамилия</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.directorLastName"
              placeholder="Фамилия"
            />
          </div>
          <div class="col-span-1 text-gray-400">Имя</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.directorFirstName"
              placeholder="Имя"
            />
          </div>
          <div class="col-span-1 text-gray-400">Отчество</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.directorMiddleName"
              placeholder="Отчество"
            />
          </div>
          <div class="col-span-1 text-gray-400">Должность</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.directorPosition"
              placeholder="Должность"
            />
          </div>
          <div class="col-span-1 text-gray-400">Документ, подтверждающий полномочия</div>
          <div class="col-span-2">
            <yo-input
              v-model="entity.directorPowerDocument"
              placeholder="Документ, подтверждающий полномочия"
            />
          </div>
        </template>
      </template>
      <div v-if="!!customer.id" class="col-span-3 text-gray-400 mt-2">
        <div class="alert alert-secondary">
          <b class="mr-1">{{ customer.fullName }}</b>
          <small class="mr-1">ИНН</small> <b class="mr-1">{{ customer.inn }}</b>
          <small class="mr-1">{{ customer.isIp ? 'ОГРНИП' : 'ОГРН' }}</small> <b class="mr-1">{{ customer.ogrn }}</b>
          <small v-if="!customer.isIp" class="mr-1">КПП</small> <b v-if="!customer.isIp" class="mr-1">{{ customer.kpp }}</b>
        </div>
      </div>
    </div>
    <template v-if="!!originalDeal.organizationId">
      <hr/>
      <div v-for="document in documents" class="p-4 mt-2 grid grid-cols-3 gap-2 items-center">
        <div class="col-span-1 font-bold mb-4">
          {{ document.title }}
        </div>
        <div class="col-span-2 text-right mb-4 flex justify-end">
<!--          <yo-file-->
<!--            classList="btn btn-sm mr-1"-->
<!--            label="загрузить"-->
<!--            @input="(file) => upload(document.document_id, file)"-->
<!--          />-->
          <button v-tooltip="'Генерировать все'" class="btn btn-sm mr-1" @click="generateByDocument(document)">
            <i class="pi pi-refresh"/>
          </button>
        </div>
        <div v-for="item in document.documents" class="col-span-3">
          <div class="grid grid-cols-3 items-center">
            <div class="col-span-2">
              <span
                v-tooltip="'Скачать документ'"
                class="text-decoration-underline cursor-pointer"
                @click.prevent="download(item)"
              >
                {{ item.title }} №{{ item.number }} от {{ item.date | dateFormat }}
              </span>
            </div>
            <div class="col-span-1 text-right">
              <button v-tooltip="'Скачать документ'" class="btn btn-sm mr-1" @click="download(item)">
                <i class="pi pi-download"/>
              </button>
              <button v-if="!item.generator" v-tooltip="'Удалить документ'" class="btn btn-sm mr-1"
                      @click="remove(item)">
                <i class="pi pi-trash"/>
              </button>
              <button v-if="!!item.generator" v-tooltip="'Заново генерировать по шаблону'" class="btn btn-sm mr-1"
                      @click="generate(item)">
                <i class="pi pi-refresh"/>
              </button>
            </div>
            <div class="col-span-3 text-sm text-gray-400">
              {{ item.generator ? 'сгенерирован' : 'загружен' }}
              {{ item.updated_at | dateTimeFilterAwesome }}
            </div>
            <div v-if="!!item.generator" class="col-span-3 text-sm text-gray-400">
              по шаблону "{{ item.generator }}"
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";
import CrmDocumentService from "@/js/api/CRM/CrmDocumentService";
import {dateFormat, dateTimeFilterAwesome} from "@app/util/filters";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import YoFile from "@app/components/_ui/YoFile.vue";
import {isIp} from "@app/util/helper";
import {CrmDealCustomerTypeEnum} from "@/js/api/Enums/EnumList";
import ApiUserService from "@/js/api/UserService";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import YoOgrn from "@app/components/_ui/Specific/YoOgrn.vue";

export default {
  name: "AccountingDocumentsSection",
  components: {
    YoOgrn,
    YoFile,
    YoSelect
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      originalDeal: 'deal/originalDeal',
    }),
  },
  filters: {
    dateFormat,
    dateTimeFilterAwesome
  },
  created() {
    this.loadOrganizations();
    this.loadDocuments();
    this.loadAgent();
    this.selectCustomerType();
  },
  data() {
    return {
      organizations: [],
      documents: [],
      customer: {
        id: null
      },
      crmDealCustomerTypeEnum: CrmDealCustomerTypeEnum,
      customerTypes: Object.values(CrmDealCustomerTypeEnum),
      agents: [],
      agentId: null,
      companies: [],
      entity: { inn: null },
    }
  },
  methods: {
    dateFormat,
    async loadOrganizations() {
      this.organizations = await ApiOrganizationService.all() ?? [];
    },
    async loadDocuments() {
      this.documents = await CrmDocumentService.getAccountDocuments(this.deal.id) ?? [];
    },
    async loadAgent() {
      const response = await ApiUserService.getAgentUsers() ?? [];
      this.agents = response.filter(a => !!a.entity);
    },
    selectCustomerType() {
      this.customer = { id: null };
      if (this.deal.customerType === CrmDealCustomerTypeEnum.CLIENT.id) {
        this.customer = {
          id: this.originalDeal.company.entity.id,
          fullName: this.originalDeal.company.entity.fullName,
          inn: this.originalDeal.company.entity.inn,
          kpp: this.originalDeal.company.entity.kpp,
          ogrn: this.originalDeal.company.entity.ogrn,
          isIp: isIp(this.originalDeal.company.entity.inn),
        };
        return;
      }
      if (this.deal.customerType === CrmDealCustomerTypeEnum.AGENT.id && this.agentId) {
        this.selectAgent();
      }
    },
    selectAgent() {
      const agent = this.agents.find(a => a.id === this.agentId);
      this.customer = { ...agent.entity };
    },
    async searchCompany(inn) {
      this.companies = [];
      this.clearCompany();
      if (!inn) {
        return
      }
      this.$loader.show();
      this.companies = await BrokerCompanyService.find(inn);
      this.$loader.hide();
      if (this.companies.length === 0) {
        return
      }
      this.setOrganization(this.companies[0]);
    },
    setOrganization(company) {
      this.entity = {
        ...this.entity,
        brokerId: company.id,
        title: company.short_name ?? company.full_name,
        ogrn: company.ogrn,
        kpp: company.kpp,
        fullName: company.full_name ?? company.short_name,
        shortName: company.short_name ?? company.full_name,
        address: company.address?.str ?? null,
      }
      this.searchDirector();
    },
    async searchDirector() {
      if (!this.entity.brokerId) return
      this.$loader.show();
      const directors = await BrokerCompanyService.directors(this.entity.brokerId);
      this.entity = {
        ...this.entity,
        directorFirstName: directors[0]?.person?.first_name ?? null,
        directorLastName: directors[0]?.person?.last_name ?? null,
        directorMiddleName: directors[0]?.person?.middle_name ?? null,
        directorInn: directors[0]?.person?.inn ?? null,
        directorPosition: directors[0]?.position ?? null,
        directorPowerDocument: 'Устав',
      }
      this.$loader.hide();
    },
    loadBankByBik() {
      this.entity = {
        ...this.entity,
        bankName: null,
        bankCorrespondentAccount: null,
      }
      this.$loader.show();
      this.$server.get('/bik/load?bik=' + this.entity.bankBik).then(response => {
        this.entity = {
          ...this.entity,
          bankName: response.data.data.name,
          bankCorrespondentAccount: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
    clearCompany() {
      this.entity = {
        inn: this.entity.inn,
      };
    },
    selectCompanyChange() {
      const company = this.companies.find(c => c.id === this.entity.brokerId);
      this.setOrganization(company);
    },
    async upload(id, file) {
      this.$loader.show();
      await CrmDocumentService.uploadAccountDocument(this.deal.id, id, file);
      this.$loader.hide();
      this.loadDocuments();
    },
    async generate(document) {
      ConfirmModal.show({
        title: 'Генерация документа',
        message: `Вы уверены, что хотите заново сгенерировать документ "${document.filename}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          ConfirmModal.hide();
          this.$loader.show();
          await CrmDocumentService.generateAccountDocument(this.deal.id, document.id);
          this.$loader.hide();
          this.loadDocuments();
        }
      });
    },
    async generateByDocument(document) {
      ConfirmModal.show({
        title: `${document.title}`,
        message: `Вы уверены, что хотите заново сгенерировать документ "${document.title}" для всех шаблонов?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          ConfirmModal.hide();
          this.$loader.show();
          await CrmDocumentService.generateAccountDocumentByDocument(this.deal.id, document.document_id);
          this.$loader.hide();
          this.loadDocuments();
        }
      });
    },
    download(document) {
      CrmDocumentService.downloadAccountDocument(this.deal.id, document);
    },
    async remove(document) {
      ConfirmModal.show({
        title: 'Удаление документа',
        message: `Вы уверены, что хотите удалить документ "${document.filename}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          ConfirmModal.hide();
          this.$loader.show();
          await CrmDocumentService.deleteAccountDocument(this.deal.id, document);
          this.$loader.hide();
          this.loadDocuments();
        }
      });
    },
  },
  watch: {
    'deal.id': function () {
      this.loadDocuments();
    }
  },
}
</script>
