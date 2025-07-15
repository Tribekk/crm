<template>
  <div class="content">
    <div class="page-head-card">
      <return-route route="broker-winners"/>
      <h1 class="dashboard-title">
        {{ companyName }}
      </h1>
    </div>
    <div>
      <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12 xl:col-span-4 flex lg:block flex-col">
          <div class="box flex flex-col">
            <div class="xl:flex flex-col p-3">
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.main, 'cursor-default': loading.main}"
                :to="{name:'broker-company-data'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-home mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Главная</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.main" class="pi pi-refresh"/>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.balance, 'cursor-default': loading.balance}"
                :to="{name:'broker-company-balance'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-money-bill mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Финансы</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.balance" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ balancesCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.tax, 'cursor-default': loading.tax}"
                :to="{name:'broker-company-tax'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-wallet mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Налоги</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.tax" class="pi pi-refresh"/>
                  <span v-else :class="taxCountStyle">
                    {{ taxCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.founders, 'cursor-default': loading.founders}"
                :to="{name:'broker-company-founders'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-users mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Учредители</div>
                <div class=" ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.founders" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ foundersCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.licenses, 'cursor-default': loading.licenses}"
                :to="{name:'broker-company-licenses'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-briefcase mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Лицензии</div>
                <div class=" ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.licenses" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ licensesCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.main, 'cursor-default': loading.main}"
                :to="{name:'broker-company-okved'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-building mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Виды деятельности</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.main" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ additionalOkvedCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.contacts, 'cursor-default': loading.contacts}"
                :to="{name:'broker-company-contacts'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-id-card mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Контакты</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.contacts" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ contactsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.directors, 'cursor-default': loading.directors}"
                :to="{name:'broker-company-directors'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-user mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Исполнительный орган</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.directors" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ directorsCount }}
                  </span>
                </div>
              </router-link>
<!--              <router-link-->
<!--                :activeClass="'box-active-menu-item'"-->
<!--                :class="{'text-gray-300': loading.contracts, 'cursor-default': loading.contracts}"-->
<!--                :to="{name:'broker-company-contracts'}"-->
<!--                class="px-3 py-2 text-black nowrap"-->
<!--              >-->
<!--                <i class="pi pi-file mr-2 inline-block vertical-align-middle"/>-->
<!--                <div class="mt-1 inline-block vertical-align-middle">Контракты</div>-->
<!--                <div class="ml-2  inline-block vertical-align-middle">-->
<!--                  <i v-if="loading.contracts" class="pi pi-refresh"/>-->
<!--                  <span v-else class="badge badge-secondary  item-count">-->
<!--                    {{ contractsCount }}-->
<!--                  </span>-->
<!--                </div>-->
<!--              </router-link>-->
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.bankRegistry, 'cursor-default': loading.bankRegistry}"
                :to="{name:'broker-company-bank-registry'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-info-circle mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Реестр БГ и кредитов</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.bankRegistry" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ bankRegistryCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.mspSupports, 'cursor-default': loading.mspSupports}"
                :to="{name:'broker-company-msp-supports'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-heart mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Поддержка МСП</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.mspSupports" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ supportsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.rnp, 'cursor-default': loading.rnp}"
                :to="{name:'broker-company-rnp'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-thumbs-down mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">РНП</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.rnp" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ rnpRegistryCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.legalCases, 'cursor-default': loading.legalCases}"
                :to="{name:'broker-company-legal-cases'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-verified mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Арбитражные дела</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.legalCases" class="pi pi-refresh"/>
                  <span v-else :class="legalCasesStyle">
                    {{ legalCasesCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.accountSuspensions, 'cursor-default': loading.accountSuspensions}"
                :to="{name:'broker-company-account-suspensions'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-times-circle mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Приостановки по счетам</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.accountSuspensions" class="pi pi-refresh"/>
                  <span v-else :class="accountSuspensionsStyle">
                    {{ accountSuspensionsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.federalMessages, 'cursor-default': loading.federalMessages}"
                :to="{name:'broker-company-federal-messages'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-paperclip mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Сообщения Федресурса</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.federalMessages" class="pi pi-refresh"/>
                  <span v-else :class="federalMessagesStyle">
                    {{ federalMessagesCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.events, 'cursor-default': loading.events}"
                :to="{name:'broker-company-events'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-book mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">История изменений</div>
                <div class="ml-2  mt-1 inline-block vertical-align-middle">
                  <i v-if="loading.events" class="pi pi-refresh"/>
                  <span v-else class="badge badge-secondary  item-count">
                    {{ eventsCount }}
                  </span>
                </div>
              </router-link>
              <router-link
                v-if="companyData.seller.wildberries"
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.sellers, 'cursor-default': loading.sellers}"
                :to="{name:'broker-company-seller'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-credit-card mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Селлер</div>
                <div class="ml-2  mt-1 inline-block vertical-align-middle">
                  <i v-if="loading.sellers" class="pi pi-refresh"/>
                </div>
              </router-link>
              <router-link
                :activeClass="'box-active-menu-item'"
                :class="{'text-gray-300': loading.scoring, 'cursor-default': loading.scoring}"
                :to="{name:'broker-company-scoring'}"
                class="px-3 py-2 text-black nowrap"
              >
                <i class="pi pi-shield mr-2 inline-block vertical-align-middle"/>
                <div class="mt-1 inline-block vertical-align-middle">Скоринг</div>
                <div class="ml-2  inline-block vertical-align-middle">
                  <i v-if="loading.scoring" class="pi pi-refresh"/>
                  <span v-else :class="scoringCountStyle">
                    {{ scoringCount }}
                  </span>
                </div>
              </router-link>
            </div>
          </div>
          <div class="mt-4 text-right">
            <button
              class="btn btn-primary text-2xl font-medium"
              @click="createDeal"
            >
              Создать сделку
            </button>
          </div>
        </div>
        <div class="col-span-12 xl:col-span-8">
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
          <router-view :company="companyData" :loading="loading"/>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import ReturnRoute from "@app/components/ReturnRoute.vue";

export default {
  name: 'Company',
  components: {
    ReturnRoute,
  },
  computed: {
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
      const taxArrearsCheck = (this.companyData.scoring).find(check => check.name === 'TaxArrearsCheck');
      if (!taxArrearsCheck) {
        return 'badge badge-secondary  item-count';
      }
      switch (taxArrearsCheck.status) {
        case 3:
          return 'badge badge-success item-count';
        case 2:
          return 'badge badge-warning item-count';
        case 1:
          return 'badge badge-danger item-count';
      }
      return 'badge badge-secondary  item-count';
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
      return 'badge badge-secondary  item-count';
    },
    accountSuspensionsCount() {
      const count = this.companyData.accountSuspensions.length;
      return count > 100 ? '99+' : count;
    },
    accountSuspensionsStyle() {
      return this.accountSuspensionsCount === 0
        ? 'badge badge-secondary  item-count'
        : 'badge badge-danger item-count';
    },
    federalMessagesCount() {
      const count = this.companyData.messages.length;
      return count > 100 ? '99+' : count;
    },
    federalMessagesStyle() {
      let style = 'badge badge-secondary  item-count';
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
        return 'badge badge-secondary  item-count';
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
    createDeal() {
      this.$loader.show()
      this.$server.get('/company/broker/' + this.companyId).then(response => {
        const entity = {
            address: response.data?.data?.address?.str ?? null,
            brokerId: response.data?.data?.brokerId ?? null,
            director: response.data?.data?.director ?? {},
            founders: response.data?.data?.founders ?? [],
            fullName: response.data?.data?.fullName ?? null,
            shortName: response.data?.data?.shortName ?? null,
            inn: response.data?.data?.inn ?? null,
            kpp: response.data?.data?.kpp ?? null,
            ogrn: response.data?.data?.ogrn ?? null,
            registrationDate: response.data?.data?.registrationDate ?? null,
        };
        this.$router.push({
          name: 'crm-deal-create',
          params: {company: {entity}}
        })
      }).finally(() => this.$loader.hide());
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

<style lang="scss" scoped>
.dashboard-title {
  text-align: left;
  margin: 0;
  padding: 0;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 26px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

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

@media (max-width: 1280px) {
  .button-shaking {
    padding: 8px 16px;
    width: auto;
  }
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
