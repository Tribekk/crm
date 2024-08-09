<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'broker-welcome'}">Базы</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'broker-companies'}">Организации</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper content_lg-width">
      <h2 class="text-xl font-medium">
        {{ companyName }}
      </h2>
      <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12 lg:col-span-8 2xl:col-span-9">
          <div class="box mb-5">
            <div class="px-5 py-5 sm:py-3 border-b">
              <div class="grid grid-cols-12 gap-4">
                <div class="col-span-12 lg:col-span-4">
                  <small>ИНН</small> <b>{{ companyData.main.inn }}</b>
                </div>
                <div v-if="!isIp" class="col-span-12 lg:col-span-4">
                  <small>КПП</small> <b>{{ companyData.main.kpp }}</b>
                </div>
                <div v-if="isIp" class="col-span-12 lg:col-span-4">
                  <small>ОГРНИП</small> <b>{{ companyData.main.ogrn }}</b>
                </div>
                <div v-else class="col-span-12 lg:col-span-4">
                  <small>ОГРН</small> <b>{{ companyData.main.ogrn }}</b>
                </div>
              </div>
            </div>
          </div>

          <router-view :loading="loading" :company="companyData"/>

        </div>

        <div class="col-span-12 lg:col-span-4 2xl:col-span-3 flex lg:block flex-col">
          <div class="box flex flex-col">
            <div class="flex flex-col p-3">
              <router-link
                :to="{name:'broker-company-data'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.main, 'cursor-default': loading.main}"
              >
                <svg-briefcase class="w-5 h-5 mr-2"/>
                Главная
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.main" class="mt-1 loader" width="16" height="16" />
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-balance'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.balance, 'cursor-default': loading.balance}"
              >
                <svg-finance class="w-5 h-5 mr-2"/>
                Финансы
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.balance" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ balancesCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-tax'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.tax, 'cursor-default': loading.tax}"
              >
                <svg-finance class="w-5 h-5 mr-2"/>
                Налоги
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.tax" class="mt-1 loader" width="16" height="16" />
                  <span v-else :class="taxCountStyle">
                    {{ taxCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-founders'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                  :class="{'text-gray-300': loading.founders, 'cursor-default': loading.founders}"
              >
                <svg-user class="w-5 h-5 mr-2"/>
                Учредители
                <div class=" ml-2 mb-1">
                  <svg-refresh v-if="loading.founders" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ foundersCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-licenses'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.licenses, 'cursor-default': loading.licenses}"
              >
                <svg-document class="w-5 h-5 mr-2"/>
                Лицензии
                <div class=" ml-2 mb-1">
                  <svg-refresh v-if="loading.licenses" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ licensesCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-okved'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.main, 'cursor-default': loading.main}"
              >
                <svg-document class="w-5 h-5 mr-2"/>
                Виды деятельности
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.main" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ additionalOkvedCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-contacts'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.contacts, 'cursor-default': loading.contacts}"
              >
                <svg-phone class="w-5 h-5 mr-2"/>
                Контакты
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.contacts" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ contactsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-directors'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.directors, 'cursor-default': loading.directors}"
              >
                <svg-user class="w-5 h-5 mr-2"/>
                Исполнительный орган
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.directors" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ directorsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-contracts'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.contracts, 'cursor-default': loading.contracts}"
              >
                <svg-document-text class="w-5 h-5 mr-2"/>
                Контракты
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.contracts" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ contractsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-bank-registry'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.bankRegistry, 'cursor-default': loading.bankRegistry}"
              >
                <svg-document-text class="w-5 h-5 mr-2"/>
                Реестр БГ и кредитов
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.bankRegistry" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ bankRegistryCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-msp-supports'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.mspSupports, 'cursor-default': loading.mspSupports}"
              >
                <svg-document-text class="w-5 h-5 mr-2"/>
                Поддержка МСП
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.mspSupports" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ supportsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-rnp'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.rnp, 'cursor-default': loading.rnp}"
              >
                <svg-bulb class="w-5 h-5 mr-2"/>
                РНП
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.rnp" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ rnpRegistryCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-legal-cases'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.legalCases, 'cursor-default': loading.legalCases}"
              >
                <svg-document-text class="w-5 h-5 mr-2"/>
                Арбитражные дела
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.legalCases" class="mt-1 loader" width="16" height="16" />
                  <span v-else :class="legalCasesStyle">
                    {{ legalCasesCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-account-suspensions'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.accountSuspensions, 'cursor-default': loading.accountSuspensions}"
              >
                <svg-document-text class="w-5 h-5 mr-2"/>
                Приостановки по счетам
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.accountSuspensions" class="mt-1 loader" width="16" height="16" />
                  <span v-else :class="accountSuspensionsStyle">
                    {{ accountSuspensionsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-federal-messages'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.federalMessages, 'cursor-default': loading.federalMessages}"
              >
                <svg-document-text class="w-5 h-5 mr-2"/>
                Сообщения Федресурса
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.federalMessages" class="mt-1 loader" width="16" height="16" />
                  <span v-else :class="federalMessagesStyle">
                    {{ federalMessagesCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-events'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit items-center"
                :class="{'text-gray-300': loading.events, 'cursor-default': loading.events}"
              >
                <svg-list class="w-5 h-5 mr-2"/>
                <div class="mt-1">История изменений</div>
                <div class="ml-2 mb-1 mt-1">
                  <svg-refresh v-if="loading.events" class="mt-1 loader" width="16" height="16" />
                  <span v-else class="badge badge-primary item-count">
                    {{ eventsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                v-if="companyData.seller.wildberries"
                :to="{name:'broker-company-seller'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.sellers, 'cursor-default': loading.sellers}"
              >
                <svg-wallet class="w-5 h-5 mr-2"/>
                Селлер
                <div class="ml-2 mb-1 mt-1">
                  <svg-refresh v-if="loading.sellers" class="mt-1 loader" width="16" height="16" />
                </div>
              </router-link>
              <router-link
                :to="{name:'broker-company-scoring'}"
                :activeClass="'box-active-menu-item'"
                class="flex items-center px-3 py-2 rounded-md font-normal text-inherit"
                :class="{'text-gray-300': loading.scoring, 'cursor-default': loading.scoring}"
              >
                <svg-check class="w-5 h-5 mr-2"/>
                Скоринг
                <div class="ml-2 mb-1">
                  <svg-refresh v-if="loading.scoring" class="mt-1 loader" width="16" height="16" />
                  <span v-else :class="scoringCountStyle">
                    {{ scoringCount }}
                  </span>
                </div>
              </router-link>
            </div>
          </div>

          <div v-if="isAgent || isSubAgent" class="mt-4">
            <button @click="createBid" class="button-shaking btn btn-success text-2xl font-medium">
              Создать заявку
            </button>
          </div>

          <div class="box mt-4 p-5">
            <div class="flex gap-2">
              <h2 class="text-6xl font-bold">
                {{ companyData.agentCount }}
              </h2>
              <div class="ml-2 text-xl text-gray-700">
                Количество агентов, работающих с клиентом на YoFIN
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import SvgBriefcase from "@/components/svg/SvgBriefcase.vue";
import SvgFinance from "@/components/svg/SvgFinance.vue";
import SvgUser from "@/components/svg/SvgUser.vue";
import SvgDocument from "@/components/svg/SvgDocument.vue";
import SvgPhone from "@/components/svg/SvgPhone.vue";
import SvgDocumentText from "@/components/svg/SvgDocumentText.vue";
import SvgBulb from "@/components/svg/SvgBulb.vue";
import SvgWallet from "@/components/svg/SvgWallet.vue";
import SvgCheck from "@/components/svg/SvgCheck.vue";
import {mapGetters} from "vuex";
import SvgList from "@/components/svg/SvgList.vue";
import SvgRefresh from "@/components/svg/SvgRefresh.vue";

export default {
  name: 'Company',
  components: {
    SvgRefresh,
    SvgList,
    SvgCheck, SvgWallet, SvgBulb, SvgDocumentText, SvgPhone, SvgDocument, SvgUser, SvgFinance, SvgBriefcase},
  computed: {
    ...mapGetters("user", [
      "isAgent",
      "isSubAgent",
    ]),
    companyId() {
      return this.$route.params.id;
    },
    companyName() {
      if (this.companyData.main.short_name && this.companyData.main.short_name !== '-') {
        return this.companyData.main.short_name;
      }
      return this.companyData.main.full_name;
    },
    isIp() {
      return String(this.companyData.main.inn).length === 12;
    },
    balancesCount() {
      const count = this.companyData.balances.length;
      return count > 100 ? '99+' : count;
    },
    taxCount() {
      const taxes = this.companyData.taxes[0] ?? {};
      let count = 0;
      Object.keys(taxes).forEach((key) => {
        if (key === 'date_doc' || key === 'date_state' || key === 'inn') {
          return;
        }
        if (taxes[key] && taxes[key] > 0) count++
      })
      return count > 100 ? '99+' : count;
    },
    taxCountStyle() {
      console.log(this.companyData.scoring);
      const taxArrearsCheck = (this.companyData.scoring).find(check => check.name === 'TaxArrearsCheck');
      if (!taxArrearsCheck) {
        return 'badge badge-primary item-count';
      }
      switch (taxArrearsCheck.status) {
        case 3:
          return 'badge badge-success item-count';
        case 2:
          return 'badge badge-warning item-count';
        case 1:
          return 'badge badge-danger item-count';
      }
      return 'badge badge-primary item-count';
    },
    foundersCount() {
      const count = this.companyData.founders.length;
      return count > 100 ? '99+' : count;
    },
    licensesCount() {
      const count = (this.companyData.licenses ?? []).length;
      return count > 100 ? '99+' : count;
    },
    additionalOkvedCount() {
      const count = (this.companyData.main.additional_okved ?? []).length;
      return count > 100 ? '99+' : count;
    },
    contactsCount() {
      const count = (this.companyData.contacts?.all?.length ?? 0)
        + (this.companyData.contacts?.founders?.length ?? 0)
        + (this.companyData.contacts?.directors?.length ?? 0);
      return count > 100 ? '99+' : count;
    },
    directorsCount() {
      const count = this.companyData.directors.length;
      return count > 100 ? '99+' : count;
    },
    contractsCount() {
      const count = this.companyData.contracts.length;
      return count > 100 ? '99+' : count;
    },
    bankRegistryCount() {
      const count = this.companyData.bankRegistry.length;
      return count > 100 ? '99+' : count;
    },
    supportsCount() {
      const count = this.companyData.supports.length;
      return count > 100 ? '99+' : count;
    },
    rnpRegistryCount() {
      const count = this.companyData.rnpRegistry.length;
      return count > 100 ? '99+' : count;
    },
    legalCasesCount() {
      const count = this.companyData.legalCases.length;
      return count > 100 ? '99+' : count;
    },
    legalCasesStyle() {
      const cases = this.companyData.legalCases.filter(item => item.is_defendant).filter(item => {
        let date = new Date(item.date);
        let finishDate = new Date(date.getFullYear(), (date.getMonth() + 36), date.getDate());
        return new Date() <= finishDate;
      });
      const sum = cases.reduce((sum, item) => sum + parseInt(item.sum, 10), 0);
      if (sum > 2000) {
        return 'badge badge-danger item-count';
      }
      if (cases.length > 3) {
        return 'badge badge-warning item-count';
      }
      return 'badge badge-primary item-count';
    },
    accountSuspensionsCount() {
      const count = this.companyData.accountSuspensions.length;
      return count > 100 ? '99+' : count;
    },
    accountSuspensionsStyle() {
      return this.accountSuspensionsCount === 0
        ? 'badge badge-primary item-count'
        : 'badge badge-danger item-count';
    },
    federalMessagesCount() {
      const count = this.companyData.messages.length;
      return count > 100 ? '99+' : count;
    },
    federalMessagesStyle() {
      let style = 'badge badge-primary item-count';
      let messages = this.companyData.messages.filter(message => {
        let date = new Date(message.date_publish);
        let finishDate = new Date(date.getFullYear(), date.getMonth(), date.getDate() + 30);
        return new Date() <= finishDate;
      });
      if (messages.length > 0) {
        style = 'badge badge-warning item-count';
      }
      messages = messages.filter(message => {
        return message.title === 'Намерение должника обратиться в суд с заявлением о банкротстве';
      });
      if (messages.length > 0) {
        style = 'badge badge-danger item-count';
      }
      return style;
    },
    eventsCount() {
      const count = this.companyData.events.length;
      return count > 100 ? '99+' : count;
    },
    scoringCount() {
      const count = this.companyData.scoring.length ?? 0;
      return count > 100 ? '99+' : count;
    },
    scoringCountStyle() {
      if ((this.companyData.scoring.length ?? 0) === 0) {
        return 'badge badge-primary item-count';
      }
      if (this.companyData.scoring.find(c => c.status === 1)) {
        return 'badge badge-danger item-count';
      }
      if (this.companyData.scoring.find(c => c.status === 2)) {
        return 'badge badge-warning item-count';
      }
      return 'badge badge-success item-count';
    },
  },
  data() {
    return {
      companyData: {
        main: {},
        balances: [],
        bankRegistry: [],
        contacts: [],
        contracts: [],
        directors: [],
        founders: [],
        licenses: [],
        supports: [],
        rnpRegistry: [],
        seller: {},
        taxes: [],
        taxArrears: [],
        employees: [],
        cbrBlackList: [],
        sanctions: {},
        legalCases: [],
        accountSuspensions: [],
        messages: [],
        events: [],
        scoring: [],
        agentCount: 0,
      },
      loading: {
        main: true,
        balance: true,
        tax: true,
        founders: true,
        licenses: true,
        contacts: true,
        directors: true,
        contracts: true,
        bankRegistry: true,
        mspSupports: true,
        rnp: true,
        legalCases: true,
        accountSuspensions: true,
        federalMessages: true,
        events: true,
        sellers: true,
        scoring: true,
      },
    };
  },
  created() {
    this.loadCompany();
    this.loadBalance();
    this.loadBankRegistry();
    this.loadContacts();
    this.loadContracts();
    this.loadDirectors();
    this.loadFounders();
    this.loadLicenses();
    this.loadSupports();
    this.loadRnpRegistry();
    this.loadScoring();
    this.loadTax();
    this.loadTaxArrears();
    this.loadSeller();
    this.loadEmployees();
    this.loadCbrBlackList();
    this.loadLegalCases();
    this.loadAccountSuspensions();
    this.loadFederalMessages();
    this.loadSanctions();
    this.loadAgentCount();
    this.loadEvents();

  },
  methods: {
    async loadCompany() {
      const result = await BrokerCompanyService.get(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.main = {...result};
      this.loading.main = false;
    },

    async loadBalance() {
      const result = await BrokerCompanyService.balance(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.balances = result ? result.sort(function (a, b) {
        if (a.year === b.year) {
          return a.quarter - b.quarter;
        }
        return a.year - b.year;
      }) : [];
      this.loading.balance = false;
    },

    async loadBankRegistry() {
      const result = await BrokerCompanyService.bankRegistry(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.bankRegistry = result ? result.filter(item => !!item.bank_name).sort(function (a, b) {
        if (a.release_date === b.release_date) {
          return 0;
        }
        return parseISO(a.release_date) > parseISO(b.release_date) ? -1 : 1;
      }) : [];
      this.loading.bankRegistry = false;
    },

    async loadContacts() {
      const result = await BrokerCompanyService.contacts(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.contacts = result ? result : [];
      this.loading.contacts = false;
    },

    async loadContracts() {
      const result = await BrokerCompanyService.contracts(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.contracts = result ? result : [];
      this.loading.contracts = false;
    },

    async loadDirectors() {
      const result = await BrokerCompanyService.directors(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.directors = result ? result : [];
      this.loading.directors = false;
    },

    async loadFounders() {
      const result = await BrokerCompanyService.founders(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.founders = result ? result : [];
      this.loading.founders = false;
    },

    async loadLicenses() {
      const result = await BrokerCompanyService.licenses(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.licenses = result ? result : [];
      this.loading.licenses = false;
    },

    async loadSupports() {
      const result = await BrokerCompanyService.mspSupports(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.supports = result ? result : [];
      this.loading.mspSupports = false;
    },

    async loadRnpRegistry() {
      const result = await BrokerCompanyService.rnp(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.rnpRegistry = result ? result : [];
      this.loading.rnp = false;
    },

    async loadScoring() {
      let result = await BrokerCompanyService.getScoring(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.scoring = result ? result : [];
      this.loading.scoring = false;
    },

    async loadSeller() {
      let result = await BrokerCompanyService.getSellerInfo(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.seller = result ? {...result} : {};
      this.loading.sellers = false;
    },

    async loadTax() {
      const result = await BrokerCompanyService.tax(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.taxes = result ? result : [];
      this.loading.tax = false;
    },

    async loadTaxArrears() {
      const result = await BrokerCompanyService.taxArrears(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.taxArrears = result ? result : [];
    },

    async loadEmployees() {
      const result = await BrokerCompanyService.employee(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.employees = result ? result : [];
    },

    async loadSanctions() {
      const result = await BrokerCompanyService.sanction(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.sanctions = result ? {...result} : {};
    },

    async loadCbrBlackList() {
      let result = await BrokerCompanyService.cbrBlackList(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.cbrBlackList = result ? result : [];
    },

    async loadLegalCases() {
      let result = await BrokerCompanyService.legalCases(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.legalCases = result ? result : [];
      this.loading.legalCases = false;
    },

    async loadAccountSuspensions() {
      let result = await BrokerCompanyService.accountSuspensions(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.accountSuspensions = result ? result : [];
      this.loading.accountSuspensions = false;
    },

    async loadFederalMessages() {
      let result = await BrokerCompanyService.federalMessages(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.messages = result ? result : [];
      this.loading.federalMessages = false;
    },

    async loadEvents() {
      let result = await BrokerCompanyService.events(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.events = result ? result : [];
      this.loading.events = false;
    },

    async loadAgentCount() {
      let result = await BrokerCompanyService.getAgentCount(this.companyId).catch(error => this.$toast.error(error));
      this.companyData.agentCount = result.count ?? 0;
    },

    createBid() {
      this.$router.push({
        name: 'create-bid',
        query: {
          principalInn: this.companyData.main.inn,
          ref: 'checking'
        },
      });
    },
  },
  filters: {
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>

<style scoped lang="scss">
.loader {
  animation-name: rotation;
  animation-duration: 3s;
  animation-iteration-count: infinite;
  animation-timing-function: linear;
  animation-direction: reverse;
}
.item-count {
  display: inline-block;
  width: 24px;
  height: 24px;
  padding: 0;
  text-align: center;
  line-height: 26px;
  border-radius: 100%;
  font-size: 65%;
  vertical-align: middle;
}

.button-shaking {
  width: 100%;
  padding: 32px 0;
  transition: all 0.3s ease-in-out 0s;
  animation: tilt-shaking;
  animation-duration: 5s;
  animation-delay: 10s;
  animation-iteration-count: infinite;
}

.button-shaking:hover, .button-shaking:focus {
  transition: all 0.3s ease-in-out 0s;
  transform: translateY(4px);
  animation: none;
}

@keyframes tilt-shaking {
  0% {
    transform: rotate(0deg);
  }
  1% {
    transform: rotate(2deg);
  }
  2% {
    transform: rotate(0);
  }
  3% {
    transform: rotate(-2deg);
  }
  4% {
    transform: rotate(0deg);
  }
  5% {
    transform: rotate(2deg);
  }
  6% {
    transform: rotate(0);
  }
  7% {
    transform: rotate(-2deg);
  }
  8% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(0deg);
  }
}
</style>
