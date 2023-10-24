<template>
  <div class="box mt-6">
    <div class="offers-block hidden sm:block">
      <table
        v-if="attachedBids.length > 0"
        class="table table-offers max-sm:table-adaptive offer-list"
      >
        <thead>
        <tr>
          <th class="customer-name"></th>
          <th v-for="bank in banks" :key="bank.bankSlug" class="bank-column">
            <div class="bank-logo w-100 h-16">
              <yo-radio
                v-model="selectedBank"
                :val="bank.bankSlug"
                :disabled="bankDeclined(bank.bankSlug) || creating"
                :id="bank.bankSlug"
              />
              <svg-full-bank-slug :bank-slug="bank.bankSlug" class="ml-6"/>
            </div>
            <div class="box bg-bid-card flex p-2 my-4">
              <div class="flex flex-col flex-1 items-center justify-center">
                <div class="text-sm font-light text-gray-500">
                  КВ
                </div>
                <div class="font-bold text-base">
                  {{ bank.rates.rewardPercent }} %
                </div>
              </div>
              <div class="flex flex-col flex-1 items-center justify-center">
                <div class="text-sm font-light text-gray-500">
                  КВ с превышения
                </div>
                <div class="font-bold text-base">
                  {{ bank.rates.excess }} %
                </div>
              </div>
            </div>

          </th>
        </tr>
        </thead>
        <tbody>

        <template v-for="bid in attachedBids">

          <tr :key="'bid-'+bid.id">
            <td data-col-name="customer-name" class="customer-name">
              {{ bid.customer.fullName }}
            </td>
            <td
              v-for="bank in banks"
              :key="'bid-'+bid.id + '-bank-'+bank.bankSlug"
              :class="{'_active-bank' : selectedBank === bank.bankSlug}"
              data-col-name="offer-result"
            >
              <template v-if="bid.offers[bank.bankSlug].response">
                <div class="offer-bank">
                  <svg-full-bank-slug :bank-slug="bid.offers[bank.bankSlug].bankSlug"/>
                </div>
                <div
                  v-if="bid.offers[bank.bankSlug].response.shouldHideCommission"
                  class="text-center mt-2"
                >
                  <div class="text-sm font-light text-gray-500">
                    Индивидуальный расчёт комиссии
                  </div>
                </div>
                <div
                  v-else-if="bid.offers[bank.bankSlug].response.commission && Object.values(bid.offers[bank.bankSlug].response.commission).length>0"
                  class="flex"
                >
                  <div class="flex flex-col flex-1 items-center justify-center">
                    <div class="text-sm font-light text-gray-500">
                      Тариф
                    </div>
                    <div class="font-bold text-base">
                      <b v-if="isMinTariffType(bid.offers[bank.bankSlug])">
                        минимальный
                      </b>
                      <b v-else>
                        {{ getOfferRatePercent(bid.offers[bank.bankSlug]) | priceFormat }}
                      </b>
                    </div>
                  </div>

                  <div class="flex flex-col flex-1 items-center justify-center">
                    <div class="text-sm font-light text-gray-500">
                      Комиссия
                    </div>
                    <div class="font-bold text-base">
                      <template
                        v-if="bid.offers[bank.bankSlug].response.commission.desiredCommission"
                      >
                        <b>{{ bid.offers[bank.bankSlug].response.commission.desiredCommission | priceFormat }}</b>
                      </template>
                      <template v-else>
                        <b>{{ bid.offers[bank.bankSlug].response.commission.basicCommission | priceFormat }}</b>
                      </template>
                      <span class="symbol">₽</span>
                    </div>
                  </div>
                </div>
                <div
                  v-else
                  class="text-center mt-2"
                >
                  <div class="text-base font-normal text-danger">
                    Отказ
                  </div>
                  <div class="text-sm font-light text-gray-500">
                    В данный момент банк не готов рассмотреть заявку
                  </div>
                  <div
                    @click="showError(bid.offers[bank.bankSlug].response.messages)"
                    class="text-base mt-2"
                  >
                    Причины
                  </div>
                </div>
              </template>
              <div v-if="bid.offers[bank.bankSlug].loading">
                <div
                  class="box mx-4 py-4 px-8 text-center box-bid-info dark:bg flex flex-col items-center justify-center text-gray-600"
                >
                  Проводится анализ, ждём ответа от банка...
                  <div class="mt-3 h-8 w-8 relative">
                    <loader :background="false" :backgroundTheme="'_background_none'"/>
                  </div>
                </div>
              </div>
            </td>
          </tr>
        </template>
        <tr v-if="isAdmin && hasUploadErrors">
          <td></td>
          <td v-for="bank in banks" :key="bank" class="offer-item">
            <template v-if="bankHasUploadErrors(bank.bankSlug)">
              <button
                @click="() => reUpload(bank.bankSlug)"
                class="btn  _outline-secondary _rounded _sm"
              >
                Подать повторно
              </button>
            </template>
          </td>
        </tr>
        </tbody>
      </table>
    </div>

    <div class="offers-block sm:hidden">
      <div
        v-if="attachedBids.length > 0"
      >

        <div v-for="bank in banks" :key="'bank-'+bank.bankSlug" class="box p-5 mb-6">
          <div class="bank-logo w-100 h-16 flex items-center">
            <input
              v-model="selectedBank"
              :disabled="bankDeclined(bank.bankSlug) || creating"
              :value="bank.bankSlug"
              :id="bank"
              type="radio"
              name="radio"
              class="mr-6"
            >
            <svg-full-bank-slug :bank-slug="bank.bankSlug"/>
          </div>
          <div class="box bg-bid-card flex p-2 my-4">
            <div class="flex flex-col flex-1 items-center justify-center">
              <div class="text-sm font-light text-gray-500">
                КВ
              </div>
              <div class="font-bold text-base">
                {{ bank.rates.rewardPercent }} %
              </div>
            </div>
            <div class="flex flex-col flex-1 items-center justify-center">
              <div class="text-sm font-light text-gray-500">
                КВ с превышения
              </div>
              <div class="font-bold text-base">
                {{ bank.rates.excess }} %
              </div>
            </div>
          </div>
          <div v-for="(bid, key) in attachedBids" :key="'bid'+key" class="mb-6">
            <div class="text-sm">
              {{ bid.customer.fullName }}
            </div>

            <div
              :class="{'_active-bank' : selectedBank === bank.bankSlug}"
            >
              <template v-if="bid.offers[bank.bankSlug].response">
                <div
                  v-if="bid.offers[bank.bankSlug].response.shouldHideCommission"
                  class="text-center mt-2"
                >
                  <div class="text-sm font-light text-gray-500">
                    Индивидуальный расчёт комиссии
                  </div>
                </div>
                <div
                  v-else-if="bid.offers[bank.bankSlug].response.commission && Object.values(bid.offers[bank.bankSlug].response.commission).length>0"
                  class="flex offer-alert"
                >
                  <div class="flex flex-col flex-1 items-center justify-center">
                    <div class="text-sm font-light text-gray-500">
                      Тариф
                    </div>
                    <div class="font-bold text-base">
                      <b v-if="isMinTariffType(bid.offers[bank.bankSlug])">
                        минимальный
                      </b>
                      <b v-else>
                        {{ getOfferRatePercent(bid.offers[bank.bankSlug]) | priceFormat }}
                      </b>
                    </div>
                  </div>

                  <div class="flex flex-col flex-1 items-center justify-center">
                    <div class="text-sm font-light text-gray-500">
                      Комиссия
                    </div>
                    <div class="font-bold text-base">
                      <b>{{ bid.offers[bank.bankSlug].response.commission.desiredCommission | priceFormat }}</b>
                      <span class="symbol">₽</span>
                    </div>
                  </div>

                </div>
                <div
                  v-else
                  class="text-center mt-2"
                >
                  <div class="text-base font-normal text-danger">
                    Отказ
                  </div>
                  <div class="text-sm font-light text-gray-500">
                    В данный момент банк не готов рассмотреть заявку
                  </div>
                  <div
                    @click="showError(bid.offers[bank.bankSlug].response.messages)"
                    class="text-base mt-2"
                  >
                    Причины
                  </div>
                </div>
              </template>
              <div v-if="bid.offers[bank.bankSlug].loading">
                <div
                  class="box mx-4 py-4 px-8 text-center box-bid-info dark:bg flex flex-col items-center justify-center text-gray-600"
                >
                  Проводится анализ, ждём ответа от банка...
                  <div class="mt-3 h-8 w-8 relative">
                    <loader :background="false" :backgroundTheme="'_background_none'"/>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="m-3 mt-6">
      <button
        @click="selectOffer"
        :disabled="!selectedBank || creating"
        class="btn btn-primary btn-lg _loading w-full sm:w-auto"
      >
        Выбрать
        <loader
          v-if="creating"
          background="true"
          height="30"
          width="30"
        />
      </button>
    </div>

  </div>
</template>

<script>

import SvgFullBankSlug from "@app/components/svg/banks/BankFullLogo.vue";
import { priceFilter } from "@app/util/filters";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import ApiBidService from "@/js/api/BidService";
import BankService from "@app/service/Bank/BankService";
import YoRadio from "@app/components/_ui/YoRadio.vue";

export default {
  name: "BidGroupCreationResult",
  components: {YoRadio, Loader, SvgFullBankSlug},
  props: {
    attachedBids: {
      type: Array
    },
    banks: {
      type: Array
    },
    rate: {
      type: Object
    },
    showError: {
      type: Function
    }
  },
  data() {
    return {
      selectedBank: null,
      creating: false,
      bankService: new BankService(this.$store),
    }
  },
  computed: {
    hasUploadErrors() {
      return this.attachedBids.some(function (bid) {
        return Object.values(bid.offers).some(offer => offer?.response?.code === 500);
      });
    },
    isAdmin() {
      return this.$store.getters["user/isAdmin"];
    },
    customers() {
      return this.attachedBids.map(bid => {
        return bid.customer.fullName
      });
    },
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
  },
  created() {
  },
  methods: {

    bankDeclined(bankSlug) {
      let declined = true;
      this.attachedBids.forEach(bid => {
        if (!bid.offers) {
          return;
        }
        Object.values(bid.offers).forEach(offer => {
          if (offer.bankSlug === bankSlug) {
            if (offer.response?.commission?.basicCommission || offer.response?.shouldHideCommission) {
              declined = false;
              return false;
            }
          }
        })
      })
      return declined
    },

    async selectOffer() {
      this.creating = true;
      this.$loader.show();
      const bidId = this.attachedBids[0].id;
      const data = await ApiBidService.selectOffer(bidId, {bankSlug: this.selectedBank});

      if (data) {
        this.$loader.hide();

        const desiredIndexPage = this.bankService.getAnketaEntryPage(this.selectedBank)
        this.$router.push({name: desiredIndexPage, params: {id: bidId}});
      }
      this.creating = false;
    },

    reUpload(bankSlug) {
      const bidId = this.$route.params.id;
      this.$emit('reUpload', {bidId, bankSlug});
    },

    bankHasUploadErrors(bankSlug) {
      return this.attachedBids.some(function (bid) {
        const criteria = offer => offer?.response?.code === 500
          && bankSlug === offer.bankSlug

        return Object.values(bid.offers).some(criteria);
      });
    },
    isMinTariffType(offer) {
      return offer.response.commission.tariffType === 'MIN'
    },
    getOfferRatePercent(offer) {
      const effectiveRatePercent = offer.response.commission.effectiveRatePercent;
      if (this.isCreditType) {
        return offer.response.commission.rateValue || effectiveRatePercent;
      }
      return effectiveRatePercent;
    },
  }
}
</script>

<style lang="scss" scoped>

.bank-column {
  min-width: 270px;
  width: 270px;

  .bank-logo {
    display: flex;
    align-items: center;
  }
}

.offer-list {
  tr {
    td {
      margin: 0 10px;
    }
  }

  .offer-item {
    text-align: center;
  }
}

._active-bank {
  background-color: rgb(var(--color-yellow-800));
}

.customer-name {
  display: table-cell;
  font-size: 12px;
  min-width: 320px;
  width: 320px;
  position: sticky;
  left: 0;
  z-index: 1;
  background-color: rgb(var(--color-white));
}

.offers-block {
  overflow-x: auto;
}

.table-offers {
  border-collapse: collapse;
  table-layout: fixed;

  thead {
    th:not(:last-child) {
      border-right: 1px solid rgb(var(--color-gray-200));
    }

    th {
      border-bottom: 1px solid rgb(var(--color-gray-200));
    }
  }

  tbody {
    tr {
      cursor: pointer;

      &:not(:last-child) {
        border-bottom: 1px solid rgb(var(--color-gray-200));
      }

      &:last-child {
        border-bottom: none;
      }

      td:not(:last-child) {
        border-right: 1px solid rgb(var(--color-gray-200));
      }

      td[data-col-name="customer-name"]:before {
        content: 'Заказчик';
      }

    }

  }
}

@media (min-width: 480px) {
  .table-offers tbody tr .offer-bank {
    display: none;
  }
}

.offer-alert {
  padding: 1.25rem;
  border-radius: 10px;
  margin-top: 10px;
  background-color: rgb(var(--color-green-400)/.1);
  margin-bottom: 10px;
}


</style>
