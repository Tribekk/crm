<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400 flex items-center">Наша организация</div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.organizationId"
          :list="accessibleOrganizations"
          option-key="title"
          value-key="id"
          :disabled="!deal.profileType || !isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Заказчик</div>
      <div class="col-span-2 mt-2">
        <yo-select
          v-model="deal.customerType"
          :list="customerTypes"
          option-key="title"
          value-key="id"
          @change="selectCustomerType"
          :disabled="!isEditable"
        />
      </div>
      <template v-if="deal.customerType === crmDealCustomerTypeEnum.AGENT.id">
        <div class="col-span-1 text-gray-400 flex items-center">Агент</div>
        <div class="col-span-2 mt-2">
          <yo-select
            v-model="entityId"
            :list="agentEntities"
            option-key="shortName"
            value-key="id"
            @change="selectAgentEntity"
            :disabled="!isEditable"
          />
        </div>
      </template>
      <template v-if="deal.customerType === crmDealCustomerTypeEnum.ENTITY.id">
        <div class="col-span-1 text-gray-400 flex items-center">ИНН</div>
        <div class="col-span-2 mt-2">
          <inn-input v-model="deal.customer.inn" @change="searchCompany(deal.customer.inn)" :disabled="!isEditable"/>
        </div>
        <template v-if="!!deal.customer.inn">
          <div class="col-span-1 text-gray-400 flex items-center">Наименование</div>
          <div class="col-span-2 relative">
            <yo-select
              v-if="companies.length > 1"
              v-model="deal.customer.id"
              :list="companies"
              class="col-span-2"
              option-key="title"
              value-key="id"
              @change="selectCompanyChange"
              :disabled="!isEditable"
            />
            <yo-input
              v-else
              v-model="deal.customer.fullName"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">КПП</div>
          <div class="col-span-2">
            <kpp-input v-model="deal.customer.kpp" :disabled="!isEditable"/>
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">ОГРН</div>
          <div class="col-span-2">
            <ogrn-input v-model="deal.customer.ogrn" :disabled="!isEditable"/>
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Раб. тел</div>
          <div class="col-span-2">
            <phone-input
              v-model="deal.customer.contactPhone"
              placeholder="Введите номер телефона"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Email</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.contactEmail"
              placeholder="Введите email"
              type="email"
              :disabled="!isEditable"
            />
          </div>
          <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
            Расчетный счет
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">БИК</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.bankBik"
              placeholder="БИК банка"
              @change="loadBankByBik"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Расчетный счет</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.bankAccountNumber"
              placeholder="Расчетный счет"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Банк</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.bankName"
              :disabled="true"
              placeholder="Банк"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Корреспондентский счет</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.bankCorrespondentAccount"
              :disabled="true"
              placeholder="Корреспондентский счет"
            />
          </div>
          <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
            Данные подписанта
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Фамилия</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.director.lastName"
              placeholder="Фамилия"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Имя</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.director.firstName"
              placeholder="Имя"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Отчество</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.director.middleName"
              placeholder="Отчество"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Должность</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.director.position"
              placeholder="Должность"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400 flex items-center">Документ, подтверждающий полномочия</div>
          <div class="col-span-2">
            <yo-input
              v-model="deal.customer.director.powerDocument"
              placeholder="Документ, подтверждающий полномочия"
              :disabled="!isEditable"
            />
          </div>
        </template>
      </template>
      <div v-if="!!(deal.customer?.id ?? null)" class="col-span-3 text-gray-400 mt-2">
        <div class="alert alert-secondary">
          <b class="mr-1">{{ deal.customer.fullName }}</b>
          <small class="mr-1">ИНН</small> <b class="mr-1">{{ deal.customer.inn }}</b>
          <small class="mr-1">{{ isIp(deal.customer.inn) ? 'ОГРНИП' : 'ОГРН' }}</small> <b
          class="mr-1">{{ deal.customer.ogrn }}</b>
          <small v-if="!deal.customer.isIp" class="mr-1">КПП</small> <b v-if="!isIp(deal.customer.inn)"
                                                                        class="mr-1">{{ deal.customer.kpp }}</b>
        </div>
      </div>
      <div class="col-span-3">
        <textarea
          v-model="deal.accountingComment"
          class="form-control w-full"
          rows="2"
          placeholder="Комментарий"
        >
        </textarea>
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Пакет документов</div>
      <div class="col-span-2 mt-2">
        <yo-select
          v-model="deal.accountingPackage"
          :list="documentPackages"
          option-key="title"
          value-key="value"
          @change="selectDocumentPackage"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Банки выдачи
      </div>
      <div class="col-span-2">
        <textarea
          v-model="deal.issuedBank"
          :disabled="!isEditable"
          class="form-control mt-2 w-full"
          row="2"
        />
      </div>
    </div>
    <template v-if="!!originalDeal.organizationId">
      <hr/>
      <div
        v-for="document in documents"
        class="p-4 mt-2 grid grid-cols-3 gap-2 items-center"
        v-if="isEditable || document.documents.length !== 0"
      >
        <div class="col-span-1 font-bold mb-4">
          {{ document.title }}
        </div>
        <div class="col-span-2 text-right mb-4 flex justify-end">
          <!--          <yo-file-->
          <!--            classList="btn btn-sm mr-1"-->
          <!--            label="загрузить"-->
          <!--            @input="(file) => upload(document.document_id, file)"-->
          <!--          />-->
          <button v-if="isEditable" v-tooltip="'Генерировать все'" class="btn btn-sm mr-1"
                  @click="generateByDocument(document)">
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
                {{ item.title }}
              </span>
            </div>
            <div class="col-span-1 text-right">
              <button v-tooltip="'Скачать документ'" class="btn btn-sm mr-1" @click="download(item)">
                <i class="pi pi-download"/>
              </button>
              <button v-if="!item.generator && isEditable" v-tooltip="'Удалить документ'" class="btn btn-sm mr-1"
                      @click="remove(item)">
                <i class="pi pi-trash"/>
              </button>
              <button v-if="!!item.generator && isEditable" v-tooltip="'Заново генерировать по шаблону'"
                      class="btn btn-sm mr-1"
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
import YoSelect from "@/js/api/components/YoSelect.vue";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";
import CrmDocumentService from "@/js/api/CRM/CrmDocumentService";
import {dateFormat, dateTimeFilterAwesome} from "@/js/api/filters/filters";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import YoFile from "@app/components/_ui/YoFile.vue";
import {isIp} from "@app/util/helper";
import {CrmDealCustomerTypeEnum} from "@/js/api/Enums/EnumList";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import KppInput from "@app/components/KppInput.vue";
import ApiAgentService from "@/js/api/AgentService";
import ApiListService from "@/js/api/List/ListService";

export default {
  name: "AccountingDocumentsSection",
  components: {
    KppInput,
    YoFile,
    YoSelect
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      originalDeal: 'deal/originalDeal',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
    accessibleOrganizations() {
      return this.organizations.filter(organization => {
        return organization.profileTypes.includes(this.deal.profileType);
      });
    },
  },
  filters: {
    dateFormat,
    dateTimeFilterAwesome
  },
  async created() {
    await this.loadOrganizations();
    await this.loadDocuments();
    await this.loadAgent();
    await ApiListService.documentPackages().then(list => this.documentPackages = list)
    this.selectCustomerType();
  },
  data() {
    return {
      organizations: [],
      documents: [],
      crmDealCustomerTypeEnum: CrmDealCustomerTypeEnum,
      customerTypes: Object.values(CrmDealCustomerTypeEnum),
      agentEntities: [],
      entityId: null,
      companies: [],
      documentPackages: [],
    }
  },
  methods: {
    isIp,
    dateFormat,
    async loadOrganizations() {
      this.organizations = await ApiOrganizationService.all() ?? [];
    },
    async loadDocuments() {
      this.documents = await CrmDocumentService.getAccountDocuments(this.deal.id) ?? [];
    },
    async loadAgent() {
      this.agentEntities = await ApiAgentService.entities() ?? [];
    },
    selectCustomerType() {
      if (this.deal.customerType === CrmDealCustomerTypeEnum.CLIENT.id) {
        this.deal.customer = {
          ...this.deal.company.entity
        };
      } else if (this.deal.customerType === CrmDealCustomerTypeEnum.AGENT.id) {
        if (!this.entityId && !!(this.deal.customer.id ?? null)) {
          const entity = this.agentEntities.find(a => a.id === this.deal.customer.id);
          this.entityId = entity?.id ?? null;
        }
        if (this.entityId) this.selectAgentEntity();
        else this.deal.customer = {id: null};
      } else {
        this.deal.customer = {
          id: null,
          inn: null,
          director: {},
          ...this.deal.customer
        };
      }
    },
    selectAgentEntity() {
      const entity = this.agentEntities.find(a => a.id === this.entityId);
      this.deal.customer = {...entity};
    },
    selectDocumentPackage() {

    },
    // TODO: INN UPDATE
    async searchCompany(inn) {
      this.companies = [];
      this.clearCompany();
      if (!inn) {
        return
      }
      this.$loader.show()
      this.companies = await BrokerCompanyService.find(inn);
      this.$loader.hide()
      if (this.companies.length === 0) {
        return
      }
      this.setOrganization(this.companies[0]);
    },
    setOrganization(company) {
      this.deal.customer = {
        ...this.deal.customer,
        brokerId: company.id,
        title: company.short_name ?? company.full_name,
        ogrn: company.ogrn,
        kpp: company.kpp,
        fullName: company.full_name ?? company.short_name,
        shortName: company.short_name ?? company.full_name,
        address: company.address ?? null,
        director: {}
      }
      this.searchDirector();
    },
    async searchDirector() {
      if (!this.deal.customer.brokerId) return
      this.$loader.show()
      const directors = await BrokerCompanyService.directors(this.deal.customer.brokerId);
      this.deal.customer = {
        ...this.deal.customer,
        director: {
          firstName: directors[0]?.person?.first_name ?? null,
          lastName: directors[0]?.person?.last_name ?? null,
          middleName: directors[0]?.person?.middle_name ?? null,
          inn: directors[0]?.person?.inn ?? null,
          position: directors[0]?.position ?? null,
          powerDocument: 'Устав',
        },
      }
      this.$loader.hide()
    },
    loadBankByBik() {
      this.deal.customer = {
        ...this.deal.customer,
        bankName: null,
        bankCorrespondentAccount: null,
      }
      this.$loader.show()
      this.$server.get('/bank/search/' + this.deal.customer.bankBik).then(response => {
        this.deal.customer = {
          ...this.deal.customer,
          bankName: response.data.data.name,
          bankCorrespondentAccount: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
    clearCompany() {
      this.deal.customer = {
        id: null,
        inn: this.deal.customer.inn,
        director: {}
      };
    },
    selectCompanyChange() {
      const company = this.companies.find(c => c.id === this.deal.customer.brokerId);
      this.setOrganization(company);
    },
    async upload(id, file) {
      this.$loader.show()
      await CrmDocumentService.uploadAccountDocument(this.deal.id, id, file);
      this.$loader.hide()
      this.loadDocuments();
    },
    async generate(document) {
      ConfirmModal.show({
        title: 'Генерация документа',
        message: `Вы уверены, что хотите заново сгенерировать документ "${document.filename}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          ConfirmModal.hide();
          this.$loader.show()
          await CrmDocumentService.generateAccountDocument(this.deal.id, document.id);
          this.$loader.hide()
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
          this.$loader.show()
          await CrmDocumentService.generateAccountDocumentByDocument(this.deal.id, document.document_id);
          this.$loader.hide()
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
          this.$loader.show()
          await CrmDocumentService.deleteAccountDocument(this.deal.id, document);
          this.$loader.hide()
          this.loadDocuments();
        }
      });
    },
  },
  watch: {
    'deal.id': function () {
      this.loadDocuments();
      if (!this.deal.profileType) {
        this.deal.organizationId = null;
      }
    },
    'deal.profileType': function () {
      this.deal.organizationId = null;
    },
  },
}
</script>
