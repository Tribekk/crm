<template>
  <modal
    ref="modalCreationResult"
    @hide="goToBidList"
    :header="false"
    :clickOutside="false"
  >
    <template v-slot:body>
      <div>
        <h5
          v-if="loadingOffer"
          class="creation-result"
        >
          Заявка отправлена в банки
        </h5>
        <h5
          v-if="!loadingOffer && !noOffer"
          class="creation-result"
        >
          Ваша заявка одобрена, выберите банк для подачи
        </h5>
        <h6
          v-if="!loadingOffer && noOffer && !noOfferAbandoned"
          class="creation-result"
        >
          Все партнеры первой категории не готовы взять в рассмотрение данного клиента. Предлагаем передать заявку на
          индивидуальное рассмотрение у партнеров не интегрированных с нашей системой
        </h6>
        <h5
          v-if="!loadingOffer && noOffer && noOfferAbandoned"
          class="creation-result"
        >
          К сожалению, банки не готовы сделать вам предложение
        </h5>
        <div class="table  w-100">
          <table class="offer-table">
            <thead>
            <tr>
              <th></th>
              <th v-for="bank in creationResult.banks" :key="'bank-'+bank">
                <div class="bank-item">
                  <div>
                    <svg-bank-slug :bankSlug="bank" height="20" width="20"/>
                    <span class="bank-name"> {{ getBankName(bank) }} </span>
                  </div>
                </div>
              </th>
              <template v-if="!loadingOffer && noOffer && !noOfferAbandoned">
                <th v-for="bank in creationResult.banksAbandoned" :key="'bank-'+bank">
                  <div class="bank-item">
                    <div>
                      <svg-bank-slug :bankSlug="bank" height="20" width="20"/>
                      <span class="bank-name"> {{ getBankName(bank) }} </span>
                    </div>
                  </div>
                </th>
              </template>
            </tr>
            </thead>
            <tbody>
            <template v-if="creationResult.bids.length > 0">
              <tr v-for="bid in creationResult.bids" :key="'bid-'+bid.id">
                <template v-for="(bank, key) in creationResult.banks">
                  <td
                    v-if="key === 0"
                    :key="'bank-'+bid.id +'-bank-' + bank"
                    class="customer-name"
                    data-col-name="customer-name"
                  >
                    {{ bid.customerName }}
                  </td>
                  <td
                    :key="'bank-'+bid.id +'-bank-' + key"
                    :class="{'_active-bank': bank === selectedBank}"
                    data-col-name="bank-offer"
                  >
                    <template v-if="bid.banks[bank].loading">
                      <div class="m-3">
                        <loader
                          :background="true"
                          background-theme="_background_white"
                          height="30"
                          width="30"
                        />
                      </div>
                    </template>
                    <template v-else>
                      <div class="flex justify-content-center mb-2">
                        <bank-logo :bankSlug="bank" height="20" width="20" class="bank-icon"/>
                      </div>
                      <div>
                        <div
                          v-if="bid.banks[bank].commission && bid.banks[bank].commission.basicCommission"
                          class="text-center"
                        >
                          <div v-if="!bid.banks[bank].commission.nettoBankCommission" class="commission nowrap">
                            <div>{{ bid.banks[bank].commission.basicCommission | priceFormat }} ₽</div>
                          </div>
                          <div v-if="bid.banks[bank].commission.nettoBankCommission" class="commission nowrap">
                            <div class="netto-bank-commission">
                              {{ bid.banks[bank].commission.nettoBankCommission | priceFormat }} ₽
                            </div>
                            <div class="final-bank-commission">
                              <div class="final-commission">{{
                                  bid.banks[bank].commission.basicCommission | priceFormat
                                }}
                                ₽
                              </div>
                              <div>(с учетом скидки)</div>
                            </div>
                          </div>
                          <div class="ml-2">
                            <sup
                              v-if="bid.banks[bank].autoOffer"
                              v-tooltip="{content: 'Автопредложение', trigger:'hover click'}"
                              class="bid-badge_item _default"
                            >
                              A
                            </sup>
                          </div>
                        </div>
                        <div v-else>
                          <div
                            v-tooltip="{content: getMessageFormat(bid.banks[bank].messages), trigger:'hover click', html: true}"
                            class="cursor-pointer">
                            <svg-x/>
                            *
                          </div>
                        </div>
                      </div>
                    </template>
                  </td>
                </template>
                <template>
                  <td v-if="!loadingOffer && noOffer && !noOfferAbandoned">
                    без комиссии
                  </td>
                </template>
              </tr>
              <tr class="bank-selection">
                <td></td>
                <td
                  v-for="bank in creationResult.banks"
                  :key="'bank-'+bank"
                  class="text-center"
                >
                  <template>
                    <input
                      v-model="selectedBank"
                      :disabled="bankDeclined(bank) || creating"
                      @change="toggleCorporate(false)"
                      :value="bank"
                      :id="bank"
                      type="radio"
                      name="radio"
                    >
                  </template>
                </td>
                <template v-if="!loadingOffer && noOffer && !noOfferAbandoned">
                  <td
                    v-for="bank in creationResult.banksAbandoned"
                    :key="'bank-'+bank"
                    class="text-center"
                  >
                    <input
                      v-model="selectedBank"
                      :disabled="bankAbandonedDeclined(bank) || creating"
                      @change="toggleCorporate(false)"
                      :value="bank"
                      :id="bank"
                      type="radio"
                      name="radio"
                    >
                  </td>
                </template>
              </tr>
              <!-- Предложение Корпоративной банковской гарантии -->
              <template v-if="!loadingOffer && hasCorporate">
                <tr v-for="bid in creationResult.bids" :key="'bid-corp-'+bid.id">
                  <template v-for="(bank, key) in creationResult.banks">
                    <td
                      v-if="key === 0"
                      :key="'bank-corp-' + bid.id + '-bank-' + bank"
                      class="customer-name"
                      data-col-name="customer-name"
                    >
                      {{ bid.customerName }}
                    </td>
                    <td
                      :key="'bank-corp-' + bid.id +'-bank-' + key"
                      :class="{'_active-bank': bank === selectedBankCorporate}"
                      data-col-name="bank-offer"
                    >
                      <div class="flex justify-content-center mb-2">
                        <bank-logo :bankSlug="bank" height="20" width="20" class="bank-icon"/>
                      </div>
                      <div>
                        <div
                          v-if="getCorporateCommissionByBank(bank) && getCorporateCommissionByBank(bank).basicCommission"
                          class="text-center"
                        >
                          <div v-if="!getCorporateCommissionByBank(bank).nettoBankCommission" class="commission nowrap">
                            <div>{{ getCorporateCommissionByBank(bank).basicCommission | priceFormat }} ₽</div>
                          </div>
                          <div v-if="getCorporateCommissionByBank(bank).nettoBankCommission" class="commission nowrap">
                            <div class="netto-bank-commission">
                              {{ getCorporateCommissionByBank(bank).nettoBankCommission | priceFormat }} ₽
                            </div>
                            <div class="final-bank-commission">
                              <div class="final-commission">
                                {{ getCorporateCommissionByBank(bank).basicCommission | priceFormat }} ₽
                              </div>
                              <div>(с учетом скидки)</div>
                            </div>
                          </div>
                          <div class="ml-2">
                            <sup
                              v-tooltip="{content: bid.banks[bank].corporate.messages, trigger:'hover click'}"
                              class="bid-badge_item _default"
                            >
                              КОРП
                            </sup>
                          </div>
                        </div>
                      </div>
                    </td>
                  </template>
                  <template>
                    <td v-if="!loadingOffer && noOffer && !noOfferAbandoned">
                      без комиссии
                    </td>
                  </template>
                </tr>
                <tr class="bank-selection">
                  <td class="customer-name">
                    Подать для продукта "Корпоративная банковская гарантия"
                  </td>
                  <td
                    v-for="bank in creationResult.banks"
                    :key="'bank-corp-' + bank"
                    class="text-center"
                  >
                    <template v-if="hasCorporateByBank(bank)">
                      <input
                        v-model="selectedBankCorporate"
                        @change="toggleCorporate(true)"
                        :disabled="creating"
                        :value="bank"
                        :id="`corp-${bank}`"
                        type="radio"
                        name="radio"
                      >
                    </template>
                  </td>
                </tr>
              </template>
            </template>
            </tbody>
          </table>
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <div class="col-12 text-center">
        <p
          v-if="!loadingOffer && noOffer && !noOfferAbandoned"
          class="creation-result"
        >
          При заполнении анкеты просьба указать в комментариях в каких банках ранее был получен отказ."
        </p>
        <button
          @click="selectOffer"
          :disabled="(!selectedBank && !selectedBankCorporate) || creating || (noOffer && !hasCorporate)"
          class="btn  btn-primary _loading"
        >
          Выбрать
          <loader v-if="creating" background="true" height="30" width="30"/>
        </button>
        <button
          v-if="!creating && !loadingOffer && noOffer"
          @click="goToBidList"
          class="btn  btn-primary"
        >
          Закрыть
        </button>
      </div>
    </template>
  </modal>
</template>

<script>
import { priceFilter, daysFilter } from "@app/util/filters";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import { BankSlugsEnum } from "@/js/api/Enums/BankSlugEnum";
import ApiBidService from "@/js/api/BidService";
import SvgX from "@app/components/svg/SvgX.vue";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";

export default {
  name: "ModalMultiBidCreationSuccessResult",
  props: {
    creationResult: {
      type: Object
    }
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
    daysFormat(v) {
      return daysFilter(v)
    }
  },
  data() {
    return {
      creating: false,
      selectedBank: null,
      selectedBankCorporate: null,
      ContractTypesEnum,
    }
  },
  components: {BankLogo, Loader, SvgX, Modal},
  methods: {
    show() {
      this.$refs.modalCreationResult.show();
    },
    bankDeclined(bankSlug) {
      if (this.creationResult.bids[0].banks[bankSlug].loading) {
        return true;
      }
      let commissions = this.creationResult.bids.filter(bid => {
        return !!bid.banks[bankSlug].success
      });
      return commissions.length === 0;
    },
    bankAbandonedDeclined(bankSlug) {
      if (this.creationResult.bids[0].banksAbandoned[bankSlug].loading) {
        return true
      }
      let commissions = this.creationResult.bids.filter(bid => {
        return !!bid.banksAbandoned[bankSlug].success
      });
      return commissions.length === 0;
    },

    getAlternative(bankSlug) {
      if (this.creationResult.bids[0].banks[bankSlug].loading) {
        return null;
      }
      let item = this.creationResult.bids.find(bid => {
        return bid.banks[bankSlug].corporate && !!bid.banks[bankSlug].corporate.success;
      });
      return item ? item.banks[bankSlug].corporate : null;
    },
    bidInfo(bidId) {
      const result = [];
      this.creationResult.results.forEach(bank => {
        if (!bank.bids) return;
        let bid = bank.bids.find(bid => bid.bidId === bidId)
        if (bid) {
          result.push(bid)
        }
      })
      return result;
    },
    goToBidList() {
      this.$router.push({name: 'bid-list'});
    },
    async selectOffer() {
      this.creating = true;
      const bidId = this.creationResult.bids[0].bidId;
      const data = this.selectedBankCorporate ? await ApiBidService.selectOffer(bidId, {bankSlug: this.selectedBankCorporate, contractType: ContractTypesEnum.CORPORATE.id})
        : await ApiBidService.selectOffer(bidId, {bankSlug: this.selectedBank});
      if (data) {
        this.$router.push({name: 'bid-view', params: {id: bidId}});
      }
      this.creating = false;
    },
    getBankName(slug) {
      if (!slug) return 'YoFin';
      return Object.values(BankSlugsEnum).find(item => item.slug === slug).title
    },
    getMessageFormat(messages) {
      if (!messages) return ''
      return messages.join('<br>');
    },

    /** Предложена ли Корпоративная банковская гарантия от банка */
    hasCorporateByBank(bankSlug) {
      if (this.creationResult.bids[0].banks[bankSlug].loading) {
        return false;
      }
      const commission = this.creationResult.bids.filter(bid => {
        return bid.banks[bankSlug].corporate && !!bid.banks[bankSlug].corporate.success;
      });
      return commission.length !== 0;
    },

    /** Комиссия по корпоративной заявке */
    getCorporateCommissionByBank(bankSlug) {
      if (this.creationResult.bids[0].banks[bankSlug].loading) {
        return false;
      }
      const bid = this.creationResult.bids.find(bid => {
        return bid.banks[bankSlug].corporate && !!bid.banks[bankSlug].corporate.success && bid.banks[bankSlug].corporate.commission;
      });
      return bid ? bid.banks[bankSlug].corporate.commission : null;
    },
    /** Переключатель "Корпоративная банковская гарантия" */
    toggleCorporate(value) {
      if (value) {
        this.selectedBank = null;
      } else {
        this.selectedBankCorporate = null;
      }
    },
  },
  computed: {
    loadingOffer() {
      if (!this.creationResult.bids[0]) return true;

      const loading = Object.values(this.creationResult.bids[0].banks).filter(bank => {
        return bank.loading
      });
      return loading.length > 0;
    },

    loadingOfferAbandoned() {
      if (!this.creationResult.bids[0]) return true;
      const loading = Object.values(this.creationResult.bids[0].banksAbandoned).filter(bank => {
        return bank.loading
      });
      return loading.length > 0;
    },
    noOffer() {
      let offer = this.creationResult.banks.filter(bank => {
        return !this.bankDeclined(bank);
      });
      return offer.length === 0;
    },
    noOfferAbandoned() {
      let offer = this.creationResult.banksAbandoned.filter(bank => {
        return !this.bankAbandonedDeclined(bank);
      })
      return offer.length === 0;
    },

    /** Предложена ли хотя бы одна Корпоративная банковская гарантия */
    hasCorporate() {
      const corporate = Object.values(this.creationResult.bids).filter(bid => {
        const banks = Object.values(bid.banks).filter(bank => !!bank.corporate && bank.corporate.success === true);
        return banks.length !== 0;
      });
      return !this.loadingOffer && this.noOffer && corporate.length !== 0;
    },

  },
  watch: {
    creationResult() {
      if (this.creationResult.recommendedBank) {
        this.selectedBank = this.creationResult.recommendedBank;
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.creation-result {
  font-weight: 400;
  margin-bottom: 10px;
}

.bank-item {
  text-align: center;
  height: 100%;
  padding-top: 10px;

  .bank-name {
    font-size: 16px;
    font-weight: 600;
  }
}

._active-bank {
  background-color: rgb(var(--color-yellow-800));
}

.customer-name {
  width: 250px;
  font-size: 12px;
}

.bank-icon {
  display: none;
}

.offer-table {
  tbody {
    tr {
      td[data-col-name="customer-name"]:before {
        content: 'Заказчик';
      }

      td[data-col-name="bank-offer"] {
        position: relative;
        text-align: center;
      }
    }
  }
}

.netto-bank-commission {
  font-size: 12px;
}

.final-bank-commission {
  font-size: 12px;

  .final-commission {
    font-size: 16px;
    font-weight: 600;
  }
}

@media (max-width: 480px) {
  .bank-icon {
    display: block;
  }
}

@media (max-width: 1200px) {

  .bank-selection {
    td:not(:first-child) {
      flex-basis: 33%;
    }
  }
  .offer-table {
    tbody {
      tr {
        td[data-col-name="customer-name"] {
          flex-basis: 100%;
          order: 1;
        }

        td[data-col-name="bank-offer"] {
          flex-basis: 33%;
          order: 1;
        }
      }
    }
  }
}
</style>
