<template>
  <div class="content ">
    <div class="page-head-card full-width__outer bg-mint ">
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
                Корпоративная банковская гарантия
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Лучшие условия для участников закупок
                </p>
              </div>
            </div>
          </div>
          <img
              src="@/images/illustrations/big-product.png"
              alt=""
              role="presentation"
              class="create-bid-dashboard-image"
          >

        </div>

      </div>
    </div>

    <ValidationObserver ref="createBidForm">

      <div class="box p-5 mt-6">
        <div class="grid grid-cols-12 gap-6">
          <div
              class="col-span-12 md:col-span-4 xl:col-span-3"
          >
            <div class="form-group">
              <label for="entityInn">ИНН Клиента</label>
              <validation-provider
                  v-slot="v"
                  :rules="{required: true, is_inn: true, inn_valid: true, is_not: [bid.customer.inn]}"
                  ref="validationProvider"
                  name="entity.inn"
              >
                <div class="input-group">
                  <input
                      v-model="bid.entity.inn"
                      @change="entityInnChange"
                      :disabled="isDataLoading"
                      :class="{ _error: v.failed }"
                      id="entityInn"
                      name="inn"
                      pattern="\d*"
                      type="text"
                      class="_hide_arrow form-control"
                      placeholder="ИНН"
                      v-mask="'############'"
                      autocomplete="off"
                  />
                  <loader
                      v-if="isDataLoading"
                      :background="true"
                      height="30"
                      width="30"
                  />
                  <svg-success
                      v-if="isDataLoaded && !v.errors[0]"
                      v-tooltip="{ content: tooltip, html: true }"
                      class="text-gray-400 input-group_icon text-success"
                  />
                </div>
                <span v-if="v.errors[0]" class="error_text">{{ v.errors[0] }}</span>
              </validation-provider>
            </div>
          </div>

          <div class="col-span-12 md:col-span-4 xl:col-span-3">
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
                  <svg-success
                      v-if="purchaseLoaded"
                      v-tooltip="{ content: tooltip, html: true }"
                      class="text-gray-400 input-group_icon text-success"
                  />
                </div>
                <span class="error_text">{{ v.errors[0] }}</span>
                <span v-if="purchaseNotFound" class="text-yellow-800">
                    Не удалось получить данные
                  </span>
              </validation-provider>
            </div>
          </div>

          <div class="col-span-12 md:col-span-4 xl:col-span-3">
            <div class="form-group">
              <label>Тип банковской гарантии</label>
              <validation-provider name="bgType" rules="required" v-slot="v">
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

        </div>

      </div>

      <template v-if="isDataLoaded">
        <h2 class="font-medium text-2xl mt-6">
          Клиент
        </h2>
        <div class="box p-5 mt-6">
          <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 md:col-span-6 xl:col-span-5">
              <div class="form-group">
                <label for="entityInn">Наименование</label>
                <div class="text-xl">
                  {{ bid.entity.shortName }}
                </div>
                <div
                    v-if="bid.entity.status.dissolved"
                    v-tooltip="{ content: bid.entity.status.statusString}"
                    class="text-danger flex items-center my-2"
                >
                  <svg-info class="mr-2"/>
                  Организация ликвидирована
                </div>
                <div
                    v-if="bid.entity.status.dissolving || bid.entity.status.bankrupting || bid.entity.status.reorganizing"
                    class="text-warning flex items-center my-2"
                >
                  <svg-info class="mr-2"/>
                  {{ bid.entity.status.statusString }}
                </div>
              </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-5">
              <div class="form-group">
                <label for="entityInn">ИНН / КПП</label>
                <div class="text-base">
                  {{ bid.entity.inn }} / {{ bid.entity.kpp }}
                </div>
              </div>
              <div class="form-group mt-2">
                <label for="entityInn">Руководитель</label>
                <div class="text-base">
                  {{ bid.entity.headFio }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </template>

      <template v-if="!purchaseNotFound && hasCustomerData">
        <h2 class="font-medium text-2xl mt-6">
          Заказчик
        </h2>
        <div class="box p-5 mt-6">
          <div class="grid grid-cols-12 gap-x-5 mt-5">
            <div class="col-span-12 mt-2 mb-6 form-group">
              <label>
                Наименование
              </label>
              <div>
                {{ bid.customer.shortName || bid.customer.fullName }}
              </div>
            </div>

            <div v-if="bid.object" class="col-span-12 mt-2 mb-6 form-group">
              <label>
                Предмет контракта
              </label>
              <div>
                {{ bid.object }}
              </div>
            </div>

            <div
                v-if="bid.bgType !== bgTypes.TENDER.id"
                class="col-span-12 md:col-span-4"
            >
              <div class="form-group">
                <label>Предложенная цена контракта, ₽</label>
                <validation-provider name="customer.finalPrice" rules="required|min_value:1" v-slot="v">
                  <currency-input
                      v-model="bid.customer.finalPrice"
                      :class="{_error:v.failed}"
                      pattern="\d*"
                      type="text"
                      :disabled="finalPriceInputDisabled"
                      class="form-control"
                  />
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
            <div class="col-span-12 md:col-span-4">
              <div class="form-group">
                <label>Требуемая сумма, ₽</label>
                <validation-provider
                    name="execSum"
                    :rules="{required: true, min_value:10, exec_sum_max_value: bid.bgType !== bgTypes.TENDER.id ? bid.customer.finalPrice : false}"
                    v-slot="v"
                >
                  <currency-input
                      v-model="bid.customer.execSum"
                      :class="{_error:v.failed}"
                      pattern="\d*"
                      type="text"
                      class="form-control"
                  />
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
            <div class="col-span-12 md:col-span-4">
              <div class="form-group">
                <label>Дата окончания</label>
                <validation-provider name="dateFinish" rules="required" v-slot="v">
                  <yo-date-picker
                      v-model="bid.dateFinish"
                      format="DD.MM.YYYY"
                      name="dateFinish"
                      placeholder="дд.мм.гггг"
                      :minDate="minDate"
                      :customClass="{_error:v.failed}"
                  />
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
          </div>
        </div>
      </template>

      <template v-if="purchaseNotFound && !purchaseLoading">
        <h2 class="font-medium text-2xl mt-6">
          Заказчик
        </h2>
        <div class="box p-5 mt-6">
          <div class="grid grid-cols-12 gap-x-5 gap-3">
            <div
                v-if="bid.customer.shortName || bid.customer.fullName "
                class="col-span-12 mb-3 form-group"
            >
              <label>
                Наименование
              </label>
              <div>
                {{ bid.customer.shortName || bid.customer.fullName }}
              </div>
            </div>

            <div class="col-span-12 md:col-span-4">
              <div class="form-group">
                <label for="customerInn">ИНН</label>
                <validation-provider name="customer.inn" rules="required" v-slot="v">
                  <div class="input-group">
                    <input
                        v-model="bid.customer.inn"
                        @change="customerInnChange"
                        :disabled="customerLoading"
                        name="inn"
                        pattern="\d*"
                        type="number"
                        class="form-control"
                        id="customerInn"
                        placeholder="ИНН заказчика"
                        :class="{_error:v.failed}"
                    >
                    <loader v-if="customerLoading" background="true" height="30" width="30"/>
                    <svg-accept v-if="customerLoaded" class="success_text input-group_icon"/>
                    <span class="error_text">{{ v.errors[0] }}</span>
                  </div>
                </validation-provider>
              </div>
            </div>
            <div v-if="purchaseNotFound" class="col-span-12 md:col-span-4">
              <div class="form-group">
                <label>Начальная цена контракта, ₽</label>
                <validation-provider name="customer.startPrice" rules="required" v-slot="v">
                  <currency-input
                      v-model="bid.customer.startPrice"
                      :class="{_error:v.failed}"
                      pattern="\d*"
                      type="text"
                      class="form-control"
                  />
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
            <div
                v-if="bid.bgType !== bgTypes.TENDER.id"
                class="col-span-12 md:col-span-4"
            >
              <div class="form-group">
                <label>Предложенная цена контракта, ₽</label>
                <validation-provider name="customer.finalPrice" rules="required|min_value:1" v-slot="v">
                  <currency-input
                      v-model="bid.customer.finalPrice"
                      :class="{_error:v.failed}"
                      pattern="\d*"
                      type="text"
                      :disabled="finalPriceInputDisabled"
                      class="form-control"
                  />
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
            <div class="col-span-12 md:col-span-4">
              <div class="form-group">
                <label>Требуемая сумма, ₽</label>
                <validation-provider
                    name="execSum"
                    :rules="{required: true, min_value:10, exec_sum_max_value: bid.bgType !== bgTypes.TENDER.id ? bid.customer.finalPrice : false}"
                    v-slot="v"
                >
                  <currency-input
                      v-model="bid.customer.execSum"
                      :class="{_error:v.failed}"
                      pattern="\d*"
                      type="text"
                      class="form-control"
                  />
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
            <div class="col-span-12 md:col-span-4">
              <div class="form-group">
                <label>Дата окончания</label>
                <validation-provider name="dateFinish" rules="required" v-slot="v">
                  <yo-date-picker
                      v-model="bid.dateFinish"
                      format="DD.MM.YYYY"
                      name="dateFinish"
                      placeholder="дд.мм.гггг"
                      :minDate="minDate"
                      :customClass="{_error:v.failed}"
                  />
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
            <div class="col-span-12">
              <yo-checkbox
                  v-if="purchaseNotFound"
                  v-model="auctionNotHeld"
                  @input="auctionHoldStateChange"
                  class="auction-not-held-control"
                  label="Торги еще не проведены"
              />
            </div>
          </div>
        </div>
      </template>
    </ValidationObserver>
    <button @click="createBid" class="btn btn-primary mt-4 btn-lg">
      Получить предложение
    </button>

    <modal-loader-creating-bid ref="modalLoaderCreatingBid"/>
  </div>
</template>

<script>
import _ from 'lodash';
import { ValidationProvider, ValidationObserver } from "vee-validate";
import { required, min_value } from "vee-validate/dist/rules";
import { isUl, isIp } from "@app/util/helper";
import ru_not from "@app/util/validate/messages-empty.json";
import { extend, localize } from "vee-validate";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import { mask } from "vue-the-mask";
import { BgTypesEnum } from "@/js/api/Enums/BgTypesEnum";
import ApiEntityService from "@/js/api/EntityService";
import SvgSuccess from "@app/components/svg/SvgSuccess.vue";
import ApiPurchaseService from "@/js/api/Purchase/PurchaseService";
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";
import SvgAccept from "@app/components/svg/SvgAccept.vue";
import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";
import { format } from "date-fns";
import ModalLoaderCreatingBid from "@app/modules/Client/Bid/Create/Components/ModalLoaderCreatingBid.vue";
import ApiBidService from "@/js/api/BidService";

localize("ru_not", ru_not);
extend("required", required);
extend('min_value', min_value);
extend("is_inn", {
  validate: (value) => {
    return value.length === 10 || value.length === 12
  },
  message: 'ИНН должен содержать 10 или 12 символов'
});
extend('exec_sum_max_value', {
  validate: (value, finalPrice) => {
    return value <= finalPrice
  },
  message: 'Требуемая сумма не может быть больше цены контракта'
});
extend("is_not", (value, args) => {
  if (args[0] === "undefined") {
    return true;
  }
  return args[0] === value ? "ИНН не должен совпадать с бенифициаром" : true;
});

extend("inn_valid", {
  validate: async (value, args) => {
    const promise = args[0];
    if (promise) {
      return await promise;
    }
    return true;
  },
  message: 'Не удалось получить данные',
});
export default {
  name: "CreateBg",
  components: {
    ModalLoaderCreatingBid,
    SvgAccept, YoCheckbox, YoDatePicker,
    SvgSuccess,
    ValidationProvider,
    ValidationObserver,
    SvgInfo,
    Loader
  },
  directives: {
    mask,
  },
  data() {
    return {
      isDataLoaded: false,
      isDataLoading: false,
      purchaseNotFound: false,
      contractConcluded: false,
      isOversupplyDisabled: false,
      purchaseLoaded: false,
      purchaseLoading: false,
      customerLoaded: false,
      customerLoading: false,
      auctionNotHeld: false,
      minDate: null,
      bid: {
        contractType: 17,
        execSum: null,
        purchase: null,
        biddingLaw: null,
        bgType: null,
        is_oversupply: false,
        objects: [],
        lots: [],
        entity: {
          inn: null
        },
        customer: {
          inn: null
        }
      }
    }
  },
  created() {
    this.minDate = format(new Date(), "yyyy-MM-dd");
  },
  computed: {
    finalPriceInputDisabled() {
      return this.auctionNotHeld;
    },
    bgTypes() {
      return BgTypesEnum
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

    /** Получить список типов БГ для текущего типа контракта */
    bgTypeListForContractType() {
      return Object.values(BgTypesEnum).filter(type => {
        return (
            type.contract_types.indexOf(parseInt(this.bid.contractType)) !== -1
        );
      });
    },

    /** Данные заказчика получены */
    hasCustomerData() {
      return this.bid.customer.fullName;
    },

    /**
     * Есть ли у выбранного типа контракта закупка
     *
     * @returns {boolean}
     */
    shouldHavePurchase() {
      return this.bid.contractType === ContractTypesEnum.KG.id;
    },
  },
  methods: {
    /**
     * Загрузка данные заявителя по ИНН
     */
    async entityInnChange() {
      this.isDataLoaded = false;
      if (!(isUl(this.bid.entity.inn) || isIp(this.bid.entity.inn))) {
        return;
      }

      this.isDataLoading = true;

      this.promise = ApiEntityService.getEntityShortInfo(this.bid.entity.inn)
          .then(result => {
            this.bid.entity = result;
            this.isDataLoaded = true;
            this.entityLoaded = true;
            return true;
          })
          .catch(() => {
            return false;
          })
          .finally(() => {
            this.isDataLoading = false;
          });

      return this.promise;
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
     * Проверка введённых данных и проверки, что данный соответствуют ссылке или номеру только для гос.закупок
     */
    checkGosContract() {
      // Если номер закупки
      if (/^[0-9]+$/.test(String(this.bid.purchase).toLowerCase())) {
        return true;
      }
      // Не номер закупки , а ссылка на закупку, проверим саму ссылку на соответствие гос закупке
      if (/\.gov\./.test(String(this.bid.purchase).toLowerCase())) {
        return true;
      }
      this.$toast.error(
          'Вы вносите ссылку не являющуюся гос.закупокой, внесите номер закупки с портала <a href="http://zakupki.gov.ru" target="__blank">zakupki.gov.ru</a>'
      );
      return false;
    },

    /**
     * Загрузка данные заявителя по ИНН
     */
    async customerInnChange() {
      this.customerLoaded = false;
      this.customerLoading = true;
      ApiEntityService.getEntityShortInfo(this.bid.customer.inn)
          .then(result => {
            this.bid.customer = result
            this.customerLoaded = true;
          })
          .catch(() => {
            this.customerLoaded = false;
          })
          .finally(() => {
            this.customerLoading = false;
          })
    },

    auctionHoldStateChange(auctionNotHeld) {
      if (auctionNotHeld) {
        this.bid.customer.finalPrice = parseFloat(this.bid.customer.startPrice);
      }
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
            if (result.process === 'CONSIDERATION') {
              this.$router.push({
                name: "client-bid-card",
                params: {id: result.bidId},
                query: {new: true}
              });
            } else {
              this.$router.push({
                name: "continue-create-bid",
                params: {id: result.bidId, createdBids: result}
              });
            }
          })
          .catch(result => {
            this.$refs.modalLoaderCreatingBid.hide();
            /*if (result.status === 500) {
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
            }*/
          })
          .finally(() => {
            this.$loader.hide();
          });
    },

    goToBidList() {
      this.$router.push({name: 'bid-list'});
    },
  }
};
</script>

<style lang="scss" scoped>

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

.create-bid-dashboard-card {
  margin-top: 4px;
  margin-bottom: 24px;
  display: flex;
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

.product-card {
  padding: 20px;
  height: 100%;
  min-height: 164px;
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(38, 38, 38, 0.08);
  background: rgb(255, 255, 255);
  border-radius: 12px;
  box-shadow: rgba(38, 38, 38, 0.04) 0px 1px 2px, rgba(38, 38, 38, 0.16) 0px 2px 4px;

  &__title {
    font-size: 19px;
    font-family: SBSansDisplay, SBSans, Arial, Helvetica, sans-serif;
    line-height: 24px;
    letter-spacing: -0.3px;
    text-align: left;
    margin: 0px;
    padding: 0px;
    font-weight: 600;
    color: rgb(38, 38, 38);
  }

  &__description {
    padding: 0px;
    margin: 12px 0px;
    color: rgba(38, 38, 38, 0.7);
    font-family: SBSans, Arial, Helvetica, sans-serif;
    text-align: left;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
  }

  &__content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    width: 194px;
  }

  &__image {
    position: absolute;
    top: 30px;
    right: 32px;
    height: 110px;
  }

  &__feature {
    text-align: left;
    font-weight: 400;
    font-size: 13px;
    line-height: 16px;
    letter-spacing: -0.3px;
    color: rgb(255, 255, 255);
    margin: 0px;
    padding: 4px 8px;
    background-color: rgb(var(--color-primary));
    border-radius: 10px;
  }
}

@media (min-width: 1360px) {
  .product-card__title {
    font-size: 22px;
    line-height: 28px;
  }
}
</style>
