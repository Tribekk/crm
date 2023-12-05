<template>
  <div class="content ">
    <div class="full-width__outer bg-primary">
      <div class="full-width__inner">

        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <router-link
              tabindex="0"
              aria-label="В каталог"
              class="create-bid-dashboard-link"
              :to="{name:'create-bid'}"
            >
              <span
                aria-hidden="true"
                class="create-bid-dashboard-link__back"
              >
                <svg focusable="false" width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path
                  fill-rule="evenodd" clip-rule="evenodd"
                  d="M14.121 8.707a1 1 0 0 0-1.414-1.414L8 12l4.707 4.707a1 1 0 0 0 1.414-1.414L10.828 12l3.293-3.293Z"></path>
                </svg>
              </span>
              <span class="create-bid-dashboard-link__title">В каталог</span>
            </router-link>
            <div class="create-bid-dashboard-card">
              <h1 class="create-bid-dashboard-title">
                Подберите продукт
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Кредитный потенциал можно обновить
                </p>
              </div>
            </div>
          </div>
          <img
            src="https://cms-res-web.online.sberbank.ru/creditability/banners/female-measure.png"
            srcset="https://cms-res-web.online.sberbank.ru/creditability/banners/female-measure_2x.png 2x"
            alt=""
            role="presentation"
            class="create-bid-dashboard-image"
          >
        </div>

      </div>
    </div>


    <div class="content-wrapper">
      <div
        v-if="$store.getters['user/isBlocked']"
        class="alert alert-danger "
      >
        <b>Аккаунт временно заблокирован.</b> В связи с этим вы не можете
        осуществлять подачу заявок.<br/>
        За подробной информацией обратитесь к вашему куратору
      </div>

      <div v-else>
        <ValidationObserver ref="createBidForm">
          <div class="">
            <div class="intro-y box p-6 overflow-hidden">
              <product-selector v-model="bid.contractType"/>
            </div>
          </div>

          <h2 class="font-medium text-2xl mt-6">
            Условия заявки
          </h2>

          <div class="box p-5 mt-6">
            <div class="grid grid-cols-12 gap-x-5">
              <div
                v-if="showEntityInnInput"
                class="col-span-12 md:col-span-4 xl:col-span-3 mt-2"
              >
                <div class="form-group"
                     v-click-outside="collapseUsedEntityList"
                >
                  <label for="entityInn">ИНН организации-заявителя</label>
                  <validation-provider
                    name="entity.inn"
                    :rules="`required|inn_loaded|is_inn|is_not:${bid.customer.inn}`"
                    v-slot="v"
                  >
                    <div class="input-group">
                      <input
                        v-model="bid.entity.inn"
                        @input="entityInnInput"
                        @change="entityInnChange"
                        :disabled="entityLoading"
                        :class="{ _error: v.failed }"
                        id="entityInn"
                        name="inn"
                        pattern="\d*"
                        type="number"
                        class="_hide_arrow form-control"
                        placeholder="ИНН"
                        @focus="usedEntitiesListOpen = true"
                        v-mask="'############'"
                        autocomplete="off"
                      />
                      <loader
                        v-if="entityLoading"
                        background="true"
                        height="30"
                        width="30"
                      />
                      <svg-info
                        v-if="entityLoaded"
                        v-tooltip="{ content: tooltip, html: true }"
                        class="text-gray-400 input-group_icon"
                      />
                    </div>
                    <div
                      v-if="showUsedEntitiesList"
                    >
                      <div
                        class="dropdown__list-wrapper">
                        <div class="dropdown__list">
                          <template>
                            <div
                              v-for="entity in filteredUsedEntities"
                              @click="selectEntity(entity)"
                              :key="entity.title"
                              class="dropdown__list-item">
                              {{ entity.short_name }} - {{ entity.inn }}
                            </div>
                          </template>
                        </div>
                      </div>
                    </div>
                    <span class="error_text">{{ v.errors[0] }}</span>
                    <span v-if="entityLoaded" class="text-green-600">Данные получены</span>
                  </validation-provider>
                </div>
              </div>

              <div
                v-if="showPurchaseInput"
                class="col-span-12 md:col-span-4 xl:col-span-3 mt-2"
              >
                <div class="form-group">
                  <label for="purchaseNumber">№ закупки</label>
                  <validation-provider
                    name="purchase"
                    rules="required"
                    v-slot="v"
                  >
                    <div class="input-group">
                      <input
                        v-model="bid.purchase"
                        @input="purchaseInput"
                        @change="purchaseChange"
                        :disabled="purchaseLoading"
                        :class="{ _error: v.failed }"
                        name="purchase"
                        pattern="\d*"
                        type="number"
                        class="_hide_arrow form-control"
                        id="purchaseNumber"
                        placeholder="Номер закупки"
                      />
                      <loader
                        v-if="purchaseLoading"
                        background="true"
                        height="30"
                        width="30"
                      />
                    </div>
                    <span class="error_text">{{ v.errors[0] }}</span>
                    <span v-if="purchaseNotFound" class="text-yellow-800">
                    Не удалось получить данные
                  </span>
                    <span v-if="purchaseLoaded" class="text-green-600">Данные получены</span>
                  </validation-provider>
                </div>
              </div>

              <div
                v-if="showBidTypeSelector"
                class="col-span-12 md:col-span-4 xl:col-span-3 mt-2"
              >
                <div class="form-group">
                  <label v-if="isCredit">Тип кредита</label>
                  <label v-else>Тип банковской гарантии</label>
                  <validation-provider name="bgType" rules="required" v-slot="v">
                    <!-- Костыль -->
                    <!-- Какая то дичь - перестает работать когда выбрали коммерческая гарантия -->
                    <!-- из-за validation-provider, пока добавил скрытый инпут с такой же  v-model работает -->

                    <input type="hidden" v-model="bid.bgType">
                    <select
                      v-model="bid.bgType"
                      :class="{_error:v.failed}"
                      id="bgType"
                      class="form-select"
                    >
                      <option disabled>Выбрать пункт</option>
                      <option
                        v-for="type in bgTypeListForContractType"
                        :key="type.id"
                        :value="type.id"
                      >
                        {{ type.name }}
                      </option>
                    </select>
                    <span class="error_text">{{ v.errors[0] }}</span>
                  </validation-provider>
                </div>
              </div>

              <div
                v-if="bid.contractType === ContractTypesEnum.KG.id"
                class="col-span-12 md:col-span-4 lg:col-span-3 mt-2"
              >
                <div class="form-group">
                  <label>Сумма контракта, ₽</label>
                  <validation-provider
                    name="finalPrice"
                    rules="required"
                    v-slot="v"
                  >
                    <div class="input-group">
                      <currency-input
                        v-model="bid.finalPrice"
                        :class="{ _error: v.failed }"
                        type="text"
                        pattern="\d*"
                        name="finalPrice"
                        class="form-control"
                        placeholder="Сумма контракта, ₽"
                      />
                      <loader
                        v-if="purchaseLoading"
                        background="true"
                        height="30"
                        width="30"
                      />
                      <svg-accept
                        v-if="purchaseLoaded"
                        class="success_text input-group_icon"
                      />
                    </div>
                    <span class="error_text">{{ v.errors[0] }}</span>
                  </validation-provider>
                </div>
              </div>
              <div
                v-if="!purchaseLoading && purchaseNotFound"
                class="col-span-12 md:col-span-4 lg:col-span-3 mt-2"
              >
                <div class="form-group">
                  <label for="biddingLaw">Закон исполнения торгов</label>
                  <validation-provider
                    name="biddingLaw"
                    rules="required"
                    v-slot="v"
                  >
                    <select
                      v-model="bid.biddingLaw"
                      :class="{ _error: v.failed }"
                      id="biddingLaw"
                      class="form-select"
                    >
                      <option disabled>Выбрать пункт</option>
                      <option
                        v-for="type in FzLawsList"
                        :key="type.name"
                        :value="type.name"
                      >
                        {{ type.name }}
                      </option>
                    </select>
                    <span class="error_text">{{ v.errors[0] }}</span>
                  </validation-provider>
                </div>
              </div>


              <div
                v-if="showExecSumInput"
                class="col-span-12 md:col-span-4 lg:col-span-3 mt-2"
              >
                <div class="form-group">
                  <label>Требуемая сумма, ₽</label>
                  <validation-provider
                    name="execSum"
                    rules="required|min_value:10"
                    v-slot="v"
                  >
                    <currency-input
                      v-model="bid.execSum"
                      :class="{ _error: v.failed }"
                      pattern="\d*"
                      class="form-control"
                      type="text"
                    />
                    <span class="error_text">{{ v.errors[0] }}</span>
                  </validation-provider>
                </div>
              </div>

              <div
                v-if="showDateFinishInput"
                class="col-span-12 md:col-span-4 lg:col-span-3 mt-2"
              >
                <div class="form-group">
                  <label>Дата окончания</label>
                  <validation-provider
                    name="dateFinish"
                    rules="required"
                    v-slot="v"
                  >
                    <yo-date-picker
                      v-model="bid.dateFinish"
                      format="DD.MM.YYYY"
                      name="dateFinish"
                      placeholder="дд.мм.гггг"
                      :minDate="minDate"
                      :customClass="{ _error: v.failed }"
                    />
                    <span class="error_text">{{ v.errors[0] }}</span>
                  </validation-provider>
                </div>
              </div>

              <div
                v-if="showAvansInput"
                class="col-span-12 mt-6"
              >
                <div class="form-group">
                  <validation-provider name="avans" rules="required" v-slot="v">
                    <input
                      v-model="bid.avans"
                      id="avans"
                      :class="{ _error: v.failed }"
                      type="checkbox"
                    >
                    <label for="avans">Наличие аванса</label>
                    <span class="error_text">{{ v.errors[0] }}</span>
                  </validation-provider>
                </div>
              </div>
              <div
                v-if="showOversupply"
                class="col-span-12 mt-4"
              >
                <div class="form-group">
                  <validation-provider
                    name="is_oversupply"
                    rules="required"
                    v-slot="v"
                  >
                    <input
                      v-model="bid.is_oversupply"
                      id="is_oversupply"
                      :class="{ _error: v.failed }"
                      type="checkbox"
                      :disabled="isOversupplyDisabled"
                    >
                    <label for="is_oversupply">Является переобеспечением</label>
                    <div class="error_text">{{ v.errors[0] }}</div>
                  </validation-provider>
                </div>

              </div>
              <div
                v-if="!purchaseLoading && purchaseNotFound"
                class="col-span-12 md:col-span-4 lg:col-span-3 mt-2"
              >
                <div class="form-group">
                  <label for="is_closed">Закрытый конкурс/аукцион</label>
                  <validation-provider
                    name="is_closed"
                    rules="required"
                    v-slot="v"
                  >
                    <select
                      v-model="bid.is_closed"
                      id="is_closed"
                      :class="{ _error: v.failed }"
                      class="form-select"
                    >
                      <option disabled>Выбрать пункт</option>
                      <option :value="true">Да</option>
                      <option :value="false">Нет</option>
                    </select>
                    <span class="error_text">{{ v.errors[0] }}</span>
                  </validation-provider>
                </div>
              </div>
            </div>
            <search-customer
              v-if="bid.contractType === ContractTypesEnum.KG.id"
              @fetched="result => toggleCustomerLoaded(result)"
              :bid="bid"
              :purchaseNotFound="purchaseNotFound"
              class="mt-4"
            />
            <single-customer
              v-else-if="hasCustomerData || (purchaseNotFound && !purchaseLoading)"
              @fetched="result => toggleCustomerLoaded(result)"
              :bid="bid"
              :purchaseNotFound="purchaseNotFound"
              class="mt-4"
            />
            <multiple-customer
              v-if="showMultipleCustomersBlock"
              :bid="bid"
              :customersList="customersList"
              class="mt-4"
            />
          </div>
        </ValidationObserver>
        <div class="row mt-3">
          <div class="col-12">
            <button @click="createBid" class="btn  btn-primary w-100 sm:w-auto">
              Получить предложение
            </button>
          </div>
        </div>
      </div>
      <!--region Модельные окна-->
      <modal-loader-creating-bid ref="modalLoaderCreatingBid"/>
      <modal-multi-bid-creation-success-result
        ref="modalMultiBidCreationSuccessResult"
        :creationResult="creationResult"
      />
      <!--endregion-->
    </div>
  </div>
</template>

<script>
import ApiBidService from "@/js/api/BidService";
import ApiEntityService from "@/js/api/EntityService";
import ApiPurchaseService from "@/js/api/Purchase/PurchaseService";
import { FZ_LAWS } from "@app/util/constants";
import { BgTypesEnum } from "@/js/api/Enums/BgTypesEnum";
import { extend, localize } from "vee-validate";
import { ValidationProvider, ValidationObserver } from "vee-validate";
import { required } from "vee-validate/dist/rules";
import ru_not from "@app/util/validate/messages-empty.json";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import SvgAccept from "@app/components/svg/SvgAccept.vue";
import ModalMultiBidCreationSuccessResult
  from "@app/modules/Client/Bid/Create/Components/ModalMultiBidCreationSuccessResult.vue";
import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";
import ProductSelector from "@app/components/Business/ProductSelector/ProductSelector.vue";
import ModalLoaderCreatingBid from "@app/modules/Client/Bid/Create/Components/ModalLoaderCreatingBid.vue";
import SearchCustomer from "@app/modules/Client/Bid/Create/SearchCustomer.vue";
import SingleCustomer from "@app/modules/Client/Bid/Create/SingleCustomer.vue";
import MultipleCustomer from "@app/modules/Client/Bid/Create/MultipleCustomer.vue";
import { textOrNumber } from "@app/util/AdaptiveInputType";
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import _ from 'lodash';

import { format } from "date-fns";
import SvgInfo from "@app/components/svg/SvgInfo";
import { BidTypeEnum } from "@/js/api/Enums/EnumList";
import { mask } from "vue-the-mask";
import vClickOutside from "v-click-outside";


localize("ru_not", ru_not);
extend("required", required);
extend("inn_loaded", {
  validate() {
    return true;
  }
});
extend("is_inn", {
  validate: (value) => {
    return value.length === 10 || value.length === 12
  },
  message: 'ИНН должен содержать 10 или 12 символов'
});
extend("is_not", (value, args) => {
  if (args[0] === "undefined") {
    return true;
  }
  return args[0] === value ? "ИНН не должен совпадать с бенифициаром" : true;
});

export default {
  name: "CreateBidNew",
  directives: {
    mask,
    clickOutside: vClickOutside.directive,
  },
  components: {
    SvgInfo,
    YoDatePicker,
    SearchCustomer,
    ModalLoaderCreatingBid,
    ProductSelector,
    ModalMultiBidCreationSuccessResult,
    SvgAccept,
    MultipleCustomer,
    SingleCustomer,
    Loader,
    ValidationProvider,
    ValidationObserver,
  },
  data() {
    return {
      entityLoading: false,
      entityLoaded: false,
      customerLoaded: false,
      purchaseLoading: false,
      /** Данные о закупке загружены */
      purchaseLoaded: false,
      /** Не удалось найти информацию по закупке */
      purchaseNotFound: false,
      /** Результат создания заявки */
      creationResult: {},
      customersList: [],
      bid: {
        entity: {
          inn: null,
          kpp: null,
          ogrn: null
        },
        avans: false,
        purchase: null,
        contractType: 0,
        bgType: null,
        datePublish: null,
        object: null,
        multibidType: null,
        finalPrice: null,
        /** Информация об заказчиках */
        customers: [],
        customer: {},
        lots: null,
        objects: null,
        biddingLaw: null,
        is_oversupply: false,
        is_closed: false
      },
      ContractTypesEnum,
      minDate: null,
      contractsTypeList: Object.values(ContractTypesEnum),
      isOversupplyDisabled: false,
      /** Поле 'контракт заключен' в закупке из внешнего источника */
      contractConcluded: false,
      usedPrincipalsList: [],
      usedEntitiesListOpen: false,
    };
  },
  created() {
    if (this.isClient) {
      this.bid.entity = this.$store.state.user.entity;
    } else {
      const query = this.$route.query;
      if (query?.principalInn) {
        this.bid.entity.inn = query?.principalInn || null;
        this.entityInnChange();
      }
    }
    this.minDate = format(new Date(), "yyyy-MM-dd");
    ApiBidService.getUsedPrincipalsList()
      .then((list) => {
        this.usedPrincipalsList = list
      });
  },
  computed: {
    isTender() {
      return this.bid.bgType === BgTypesEnum.TENDER.id;
    },
    tooltip() {
      if (this.bid.entity.inn.toString().length === 12) {
        return (this.bid.entity.shortName ? `<div><b>Краткое наименование:</b> ${ this.bid.entity.shortName }</div>` : '')
          + (this.bid.entity.ogrn ? `<div><b>ОГРНИП:</b> ${ this.bid.entity.ogrn }</div>` : '');
      }
      return (this.bid.entity.shortName ? `<div><b>Краткое наименование:</b> ${ this.bid.entity.shortName }</div>` : '')
        + (this.bid.entity.ogrn ? `<div><b>ОГРН:</b> ${ this.bid.entity.ogrn }</div>` : '')
        + (this.bid.entity.kpp ? `<div><b>КПП:</b> ${ this.bid.entity.kpp }</div>` : '');
    },
    textOrNumber,

    /** Получить список типов БГ для текущего типа контракта */
    bgTypeListForContractType() {
      return Object.values(BgTypesEnum).filter(type => {
        return (
          type.contract_types.indexOf(parseInt(this.bid.contractType)) !== -1
        );
      });
    },
    /** Получить список ФЗ */
    FzLawsList() {
      return Object.values(FZ_LAWS);
    },

    /** Данные заказчика получены */
    hasCustomerData() {
      return this.bid.customer.fullName;
    },

    /** Относится ли тип продукта к кредитным*/
    isCredit() {
      const creditProductIds = [
        ContractTypesEnum.CREDIT_BANK.id,
        ContractTypesEnum.CREDIT_FOR_FUNDS_REFILL.id,
        ContractTypesEnum.CORPORATE_CREDIT.id,
        ContractTypesEnum.LEASING.id,
      ];
      return creditProductIds.includes(this.bid.contractType);
    },

    showBidTypeSelector() {
      return this.bid.contractType === ContractTypesEnum.PUBLIC.id
        || this.bid.contractType === ContractTypesEnum.CORPORATE.id
        || this.bid.contractType === ContractTypesEnum.KG.id
        || this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id;
    },

    showPurchaseInput() {
      return this.shouldHavePurchase;
    },

    /**
     * Есть ли у выбранного типа контракта закупка
     *
     * @returns {boolean}
     */
    shouldHavePurchase() {
      const excludeList = [
        ContractTypesEnum.CREDIT_FOR_FUNDS_REFILL.id,
        ContractTypesEnum.KG.id,
        ContractTypesEnum.LEASING.id,
      ];

      if (excludeList.includes(this.bid.contractType)) {
        return false;
      }

      if (this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id) {
        return this.bid.bgType === BgTypesEnum.CREDIT_FOR_CONTRACT.id
      }

      return true;
    },

    showExecSumInput() {
      if ([
        ContractTypesEnum.CREDIT_FOR_FUNDS_REFILL.id,
        ContractTypesEnum.LEASING.id,
      ].includes(this.bid.contractType)) {
        return true;
      }

      return this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id
        && this.bid.bgType !== BgTypesEnum.CREDIT_FOR_CONTRACT.id;
    },

    showDateFinishInput() {
      if ([
        ContractTypesEnum.CREDIT_FOR_FUNDS_REFILL.id,
        ContractTypesEnum.LEASING.id,
      ].includes(this.bid.contractType)) {
        return true;
      }

      return this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id
        && this.bid.bgType !== BgTypesEnum.CREDIT_FOR_CONTRACT.id;
    },

    showAvansInput() {
      if (this.bid.contractType === ContractTypesEnum.PUBLIC.id || this.bid.contractType === ContractTypesEnum.KG.id) {
        return ![BidTypeEnum.TENDER.id, BidTypeEnum.PROVISION.id].includes(this.bid.bgType);
      }

      const excludeList = [
        ContractTypesEnum.CREDIT_FOR_FUNDS_REFILL.id,
        ContractTypesEnum.CORPORATE_CREDIT.id,
        ContractTypesEnum.LEASING.id,
      ];

      if (!excludeList.includes(this.bid.contractType)) {
        return true;
      }

      if (this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id) {
        return this.bid.bgType === BgTypesEnum.CREDIT_FOR_CONTRACT.id
      }

      return false;
    },

    showMultipleCustomersBlock() {
      if (this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id) {
        return this.bid.bgType === BgTypesEnum.CREDIT_FOR_CONTRACT.id
          && this.isMultiBid;
      }
      return this.isMultiBid;
    },

    /**
     * Отображать флаг "Является переобеспечением"
     */
    showOversupply() {
      return (this.bid.contractType === ContractTypesEnum.PUBLIC.id
          || this.bid.contractType === ContractTypesEnum.CORPORATE.id)
        && this.bid.bgType !== BgTypesEnum.PROVISION.id;
    },

    isMultiBid() {
      return this.customersList.length > 1;
    },

    /**
     * Ключ суммы который нужно использовать для получения требуемой суммы заявки (из данных закупки)
     * @returns {string}
     */
    sumKey() {
      if (this.bid.bgType === BgTypesEnum.TENDER.id) {
        return 'partSum';
      }
      return 'execSum';
    },

    hasSomeCustomers() {
      return !_.isEmpty(this.bid.customer) || !_.isEmpty(this.bid.customers);
    },

    customersAmount() {
      if (!_.isEmpty(this.bid.customers)) {
        return this.bid.customers.length;
      }
      if (!_.isEmpty(this.bid.customer)) {
        return 1;
      }
      return 0;
    },

    // Пользователь - прямой клиент
    isClient() {
      return this.$store.getters['user/isClient'];
    },

    showEntityInnInput() {
      return !this.isClient;
    },

    filteredUsedEntities() {
      if (!this.bid.entity.inn) {
        return this.usedPrincipalsList
      }
      return this.usedPrincipalsList.filter((entity) => entity.inn.includes(this.bid.entity.inn) && entity.inn !== this.bid.entity.inn)
    },
    showUsedEntitiesList() {
      return this.usedEntitiesListOpen && this.filteredUsedEntities.length > 0
    }
  },
  methods: {
    /**
     * Загрузка данные заявителя по ИНН
     */
    async entityInnChange() {
      if (this.bid.entity.inn > 12) {
        this.bid.entity.inn = this.bid.entity.inn.slice(0, 12)
      }
      this.entityLoaded = false;
      this.entityLoading = true;
      ApiEntityService.getEntityShortInfo(this.bid.entity.inn)
        .then(result => {
          this.bid.entity = result;
          this.entityLoaded = true;
        })
        .catch(() => {
          this.entityLoaded = false;
        })
        .finally(() => {
          this.entityLoading = false;
        });
    },

    /**
     * Загрузка информации о закупке
     */
    async purchaseChange() {
      this.bid.object = null;
      this.bid.providerIdentType = null;
      this.bid.customer = {};
      this.bid.customers = [];
      this.customersList = [];
      this.bid.lots = null;
      this.bid.objects = null;
      this.bid.biddingLaw = null;
      this.bid.multibidType = null;
      this.bid.is_oversupply = false;
      this.isOversupplyDisabled = false;
      this.contractConcluded = false;

      this.purchaseLoaded = false;
      this.purchaseNotFound = false;
      this.customerLoaded = false;

      if (this.checkGosContract()) {
        this.purchaseLoading = true;
        const data = await ApiPurchaseService.getPurchase(this.bid.purchase);
        this.$store.commit('setPurchaseData', data);
        try {
          if (data) {
            this.purchaseLoaded = true;
            this.bid.purchase = data.purchase;
            this.bid.purchaseCode = data.purchaseCode;
            this.bid.object = data.object;
            this.customersList = data.customers;
            if (data.customers.length > 1) {
              this.bid.customers = [_.cloneDeep(data.customers[0])];
              this.bid.multibidType = "customer";
            } else {
              this.bid.customer = _.cloneDeep(data.customers[0]);
            }
            this.customerLoaded = true;

            this.bid.lots = data.lots;
            this.bid.objects = data.objects;

            this.bid.biddingLaw = data.fz;

            this.contractConcluded = data.contractConcluded;
            this.bid.is_oversupply = data.contractConcluded;

            // для бг при возврате аванса не ставить переобеспечение
            if (
              (
                this.bid.contractType === ContractTypesEnum.PUBLIC.id
                || this.bid.contractType === ContractTypesEnum.CORPORATE.id
              )
              && this.bid.bgType === BgTypesEnum.AVANS.id
            ) {
              this.bid.is_oversupply = false
              this.isOversupplyDisabled = false;
            }

            if (this.bid.is_oversupply) {
              this.isOversupplyDisabled = true;
            } else {
              this.bid.is_oversupply = false;
              this.isOversupplyDisabled = false;
            }
          } else {
            this.purchaseNotFound = true;
          }
        } catch (e) {
          this.purchaseNotFound = true;
          console.warn(e);
        }
        this.purchaseLoading = false;
      }
    },

    /**
     * Проверка введённых данных и проверки , что данный соответствуют ссылке или номеру только для гос.закупок
     */
    checkGosContract() {
      // Если номер закупки
      if (/^[0-9]+$/.test(String(this.bid.purchase).toLowerCase())) {
        return true;
      }
      // Не номер закупки , а ссылка на закупку , проверим саму ссылку на соответствие гос закупке
      if (/\.gov\./.test(String(this.bid.purchase).toLowerCase())) {
        return true;
      }
      this.$toast.error(
        'Вы вносите ссылку не являющуюся гос.закупокой, внесите номер закупки с портала <a href="http://zakupki.gov.ru" target="__blank">zakupki.gov.ru</a>'
      );
      return false;
    },

    /**
     * Создание заявки
     */
    async createBid() {
      const success = await this.$refs.createBidForm.validate();
      if (!success) {
        return;
      }
      if (!this.entityLoaded && !this.$store.getters["user/isClient"]) {
        this.$toast.error("Не удалось получить данные по клиенту! Попробуйте ввести ИНН заново");
        return;
      }

      if (!this.customerLoaded && this.shouldHavePurchase) {
        this.$toast.error("Не удалось получить данные по заказчику! Попробуйте ввести ИНН заново");
        return;
      }

      this.$refs.modalLoaderCreatingBid.show();

      ApiBidService.create(this.bid)
        .then(result => {
          this.$refs.modalLoaderCreatingBid.hide();
          this.$router.push({
            name: "continue-create-bid",
            params: {id: result.bidId, createdBids: result}
          });

          //this.$refs.modalMultiBidCreationSuccessResult.show();s
        })
        .catch(result => {
          this.$refs.modalLoaderCreatingBid.hide();
          if (result.status === 500) {
            this.$toast.error("Возникла непредвиденная ошибка");
            this.$loader.hide();
            return;
          }
          if (result.status === 403) {
            this.$toast.warning("Вы не можете создавать заявки");
            this.$loader.hide();
            this.$router.push({name: "bid-list"});
            return;
          }
          if (result.status === 400) {
            this.$refs.createBidForm.setErrors(result.data.errors);
            this.$loader.hide();
            return;
          }
        })
        .finally(() => {
          this.$loader.hide();
        });
    },
    goToBidList() {
      this.$router.push({name: 'bid-list'});
    },

    resetBidInfo() {
      this.resetCustomerInfo();

      this.bid.execSum = null;
      this.bid.dateFinish = null;
      this.bid.multibidType = null;
      this.contractConcluded = false;
    },

    resetCustomerInfo() {
      this.bid.customer = {};
      this.bid.customers = [];
      this.bid.purchase = null;

      this.purchaseLoaded = false;
      this.purchaseLoading = false;
      this.purchaseNotFound = false;
      this.customersList = [];
    },

    handleSum() {
      if (this.hasSomeCustomers) {
        if (this.isMultiBid) {
          this.bid.customers.forEach(currentCustomer => {
            const customer = this.customersList.find(customer => currentCustomer.inn === customer.inn);
            if (customer && !_.isNil(customer[this.sumKey])) {
              currentCustomer.execSum = customer[this.sumKey];
            }
          });
        } else {
          const customer = this.customersList.find(customer => this.bid.customer.inn === customer.inn);
          if (customer && !_.isNil(customer[this.sumKey])) {
            this.bid.customer.execSum = customer[this.sumKey];
          }
        }
      }
    },

    toggleCustomerLoaded({customerLoaded}) {
      this.customerLoaded = customerLoaded;
    },

    selectEntity(entity) {
      this.bid.entity.inn = entity.inn
      this.entityInnChange()
      this.usedEntitiesListOpen = false
    },
    collapseUsedEntityList() {
      this.usedEntitiesListOpen = false;
    },
    purchaseInput() {
      this.purchaseNotFound = false;
      this.purchaseLoaded = false;
    },
    entityInnInput() {
      this.entityLoaded = false;
    },
  },
  watch: {
    'bid.contractType': {
      immediate: true,
      handler() {
        if (this.bid.contractType === ContractTypesEnum.CREDIT_BANK.id) {
          this.bid.bgType = BgTypesEnum.CREDIT_NON_RENEWABLE.id
        } else if (
          this.bid.contractType === ContractTypesEnum.CREDIT_FOR_FUNDS_REFILL.id
          || this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id
          || this.bid.contractType === ContractTypesEnum.LEASING.id
          || this.bid.contractType === ContractTypesEnum.CRAUD_CREDIT.id
        ) {
          this.bid.bgType = BgTypesEnum.CREDIT_ONCE.id
        } else {
          this.bid.bgType = this.bgTypeListForContractType[0].id;
        }
        this.resetBidInfo();
      }
    },

    'bid.bgType'(bidType) {

      this.handleSum();

      // при выборе тендерной гарантии и гарантийных обязательств выставляем аванс в false
      if (
        this.bid.bgType === BgTypesEnum.TENDER.id
        || this.bid.bgType === BgTypesEnum.PROVISION.id
      ) {
        this.bid.avans = false
      }

      if (this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id) {
        // Требуется reset данных по заявке при смене типа заявки для продукта Корпоративный кредит
        this.resetBidInfo();
      }

      // для бг при возврате аванса нужно убирать дизейбл с переобеспечения и включать на других типах, если контракт заключен
      if (
        this.bid.contractType === ContractTypesEnum.PUBLIC.id
        || this.bid.contractType === ContractTypesEnum.CORPORATE.id
      ) {
        if (this.bid.bgType === BgTypesEnum.AVANS.id) {
          this.isOversupplyDisabled = false
        } else {
          if (this.contractConcluded) {
            this.bid.is_oversupply = true
            this.isOversupplyDisabled = true
          }
        }
      }

      this.bid.avans = bidType === BidTypeEnum.AVANS.getId();
    },

    'customersAmount'(amount) {
      if (amount === 0) {
        return;
      }
      this.handleSum();
    },

  }
};
</script>

<style lang="scss" scoped>
@import "create-bid";

.create-bid-dashboard {
  position: relative;
  padding-bottom: 32px;
}

.create-bid-dashboard-content {
  position: relative;
  z-index: 1;
  width: 550px;
}

@media (min-width: 736px) and (max-width: 1359.98px) {
  .create-bid-dashboard-content {
    width: 415px;
  }
}
.create-bid-dashboard-card{
  margin-top: 4px;
  margin-bottom: 24px;
  display:flex;
  flex-direction: column;
}

@media (max-width: 735.98px) {
  .create-bid-dashboard-content {
    width: 100%;
  }
}

.create-bid-dashboard-link {
  display: inline-flex;
  align-items: center;
  padding: 0px;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0px;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0px;
    padding: 0px;
    color: rgb(38, 38, 38);
  }

  &__back {
    text-decoration: none;
    display: inline-block;
    position: relative;
    overflow: hidden;
    box-sizing: content-box;
    vertical-align: text-top;
    flex: 0 0 auto;
    width: 20px;
    height: 20px;
    margin-right: 8px;
  }
}

.create-bid-dashboard-title {
  text-align: left;
  margin: 0px;
  padding: 0px;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 34px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

.create-bid-dashboard-description {
  margin-top: 12px;
}

.create-bid-dashboard-image {
  position: absolute;
  bottom: 0px;
  right: 0px;
  max-height: 280px;
  height: 100%;
  transform: translateX(calc(60% - 150px));
}

@media (max-width: 735.98px) {
  .create-bid-dashboard-image {
    display: none;
  }
}


@media (min-width: 736px) and (max-width: 1359.98px) {

  .create-bid-dashboard-image {
    height: 95%;
    transform: translateX(50%);
  }
}
</style>
