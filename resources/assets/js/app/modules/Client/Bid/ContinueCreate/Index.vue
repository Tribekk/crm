<template>
  <div class="content p-0">
    <div class="px-6 hidden sm:block">
      <top-bar :margin-bottom="false">
        <template v-slot:breadcrumbs>
          <yo-breadcrumb>
            <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
            <yo-breadcrumb-item :to="{name: 'bid-list'}">Заявки</yo-breadcrumb-item>
            <yo-breadcrumb-item :to="{name: 'bid-view'}">Выбор предложения</yo-breadcrumb-item>
          </yo-breadcrumb>
        </template>
      </top-bar>
    </div>

    <bid-single-info
      v-if="!isMultibid"
      :bid="creationLog.bid"
      @removeBid="removeBid"
    />
    <bid-group-info
      v-if="isMultibid && creationLog.principal"
      :bid="creationLog"
      @removeGroup="removeGroup"
    />

    <div class="content-wrapper">
      <div>
        <template>
          <bid-single-creation-result
            v-if="!isMultibid"
            :showError="openError"
            :bid="creationLog.bid"
            @selectAbandoned="selectAbandoned"
          />
          <bid-group-creation-result
            v-if="creationLog.attachedBids.length > 0"
            :showError="openError"
            :banks="banks"
            :attachedBids="creationLog.attachedBids"
          />
        </template>
      </div>
      <div v-if="!creationLog && !loading" class="content-wrapper">
        <div class="offer-not-found">
          О нет, к сожалению мы не получили ни одного предложений от банков:(
        </div>
      </div>

      <div
        v-if="selectedBanks.length > 1"
        class="offer-bottom-bar"
      >
          <div class="offer-bottom-bar_title">
            {{ chosenAmountLabel }}
          </div>
          <button
            @click="selectOffers"
            class="btn btn-primary select-all-bank"
          >
            Подать заявку выбранным партнерам
          </button>

      </div>
    </div>

    <modal ref="showError">
      <template v-slot:title>
        Причина отказа
      </template>
      <template v-slot:body>
        <ol class="gradient-list">
          <template v-for="(error, key) in errors">
            <li
              v-if="error"
              :key="'error-' + key"
              class="text-base"
            >
              {{ error }}
            </li>
          </template>
        </ol>
      </template>
      <template v-slot:footer>
        <button @click="$refs.showError.hide()" class="btn  _outline-light">
          Закрыть
        </button>
      </template>
    </modal>
  </div>
</template>

<script>
import ApiBidService from "@/js/api/BidService";
import BidSingleInfo from "@app/modules/Client/Bid/ContinueCreate/_components/Single/BidSingleInfo.vue";
import BidSingleCreationResult from "@app/modules/Client/Bid/ContinueCreate/_components/Single/BidSingleCreationResult.vue";
import BidGroupCreationResult from "@app/modules/Client/Bid/ContinueCreate/_components/Group/BidGroupCreationResult.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import BankService from "@app/service/Bank/BankService";
import { mapState } from "vuex";
import BidGroupInfo from "@app/modules/Client/Bid/ContinueCreate/_components/Group/BidGroupInfo.vue";
import {message} from "@app/util/i18n/numeral-messages";

export default {
  name: "ContinueCreateIndex",
  components: {
    BidGroupInfo,
    Modal,
    BidSingleInfo,
    BidGroupCreationResult,
    BidSingleCreationResult
  },
  props: ["createdBids"],
  data() {
    return {
      banks: null,
      banksAbandoned: null,
      creationLog: {
        bid: {},
        attachedBids: []
      },
      loading: false,
      isMultibid: false,
      isSelect: false,
      bankSelectMobile: null,
      bankService: new BankService(this.$store),
    }
  },
  computed: {
    ...mapState({
      selectedBanks: state => state.continueCreate.selectedBanks
    }),
    bidId() {
      if (this.createdBids) {
        return this.createdBids.bid
          ? this.createdBids.bid.id : this.createdBids.attachedBids[0].id;
      }
      return this.$route.params.id;
    },
    chosenAmountLabel() {
      const amount = this.selectedBanks.length;
      return `${message('chosen_m', amount)}: ${amount} ${message('bank', amount)}`
    },
    abandonedBanksPlainList() {
      return this.banksAbandoned.map(bank => bank.bankSlug);
    },
  },
  async created() {
    document.body.scrollTop = document.documentElement.scrollTop = 0;

    this.loading = true;
    if (this.createdBids) {
      this.continueCreationBid();
    } else {
      await this.loadLog();
    }
    this.loading = false;
    if (this.creationLog.bid.bankSlug) {
      this.$router.push({
        name: "bid-view",
        params: {id: this.creationLog.bid.id}
      });
    }
    this.getMobileBank();
  },
  methods: {
    getMobileBank() {
      if (this.$route.query.bank) {
        this.bankSelectMobile = this.$route.query.bank;
        const id = this.$route.params.id;
        this.selectOffer(this.bankSelectMobile, false, id);
      }
    },
    continueCreationBid() {
      this.banks = this.createdBids.banks;
      this.isMultibid = this.createdBids.isMultibid;
      this.banksAbandoned = this.createdBids.banksAbandoned;

      if (!this.isMultibid) {
        this.creationLog.bid = this.createdBids.bid;
        const offers = Object.values(this.banks).map(bank => {
          return {bankSlug: bank.bankSlug, loading: true};
        });
        this.$set(this.creationLog.bid, "offers", offers);

        const abandoned = this.banksAbandoned.map(bank => {
          return {...bank, ...{loading: false}};
        });
        this.$set(this.creationLog.bid, "abandoned", abandoned);
      } else {
        this.creationLog.attachedBids = this.createdBids.attachedBids;
        this.creationLog.principal = this.createdBids.principal;
        this.creationLog.multibidGroup = this.createdBids.multibidGroup;

        this.createdBids.attachedBids.forEach((bid, index) => {
          this.$set(this.creationLog.attachedBids[index],'offers', {});
          Object.values(this.banks).map(bank => {
            this.$set(this.creationLog.attachedBids[index].offers, bank.bankSlug, {bankSlug: bank.bankSlug, loading: true});
          });
        });

        this.createdBids.attachedBids.forEach((bid, index) => {
          const abandoned = this.banksAbandoned.map(bank => {
            return {...bank, ...{loading: false}};
          });
          this.$set(
            this.creationLog.attachedBids[index],
            "abandoned",
            abandoned
          );
        });
      }

      const bidId = this.createdBids.bid
        ? this.createdBids.bid.id
        : this.createdBids.attachedBids[0].id;

      Object.values(this.banks).forEach(bank => this.uploadBid(bidId, bank.bankSlug));
    },
    creationResultAbandoned(bidId, selectAbandoned) {
      let bank = selectAbandoned.bankSlug || selectAbandoned;
      const abandoned = this.banksAbandoned.map(bankItem => {
        if (bankItem.bankSlug === bank) {
          return {...bankItem, ...{loading: true}};
        }
        return {...bankItem, ...{loading: false}};
      });
      this.$set(this.creationLog.bid, "abandoned", abandoned);
      ApiBidService.upload(bidId, bank, true)
        .then(result => {
          if (this.isMultibid) {
            this.creationLog.attachedBids.forEach((bid, bidIndex) => {
              bid.abandoned.forEach((offer, offerKey) => {
                if (offer.bankSlug === bank) {
                  this.$set(this.creationLog.attachedBids[bidIndex].abandoned[offerKey], "loading", false);
                  this.$set(this.creationLog.attachedBids[bidIndex].abandoned[offerKey], "bidId", result.bids[bidIndex].id);
                  this.$set(this.creationLog.attachedBids[bidIndex].abandoned[offerKey], "rates", result.rates);
                  this.$set(this.creationLog.attachedBids[bidIndex].abandoned[offerKey], "response", result.bids[bidIndex].response);
                }
              });
            });
          } else {
            this.creationLog.bid.abandoned.forEach((offer, key) => {
              if (offer.bankSlug === bank) {
                this.$set(this.creationLog.bid.abandoned[key], "loading", false);
                this.$set(this.creationLog.bid.abandoned[key], "bidId", result.bids[0].id);
                this.$set(this.creationLog.bid.abandoned[key], "rates", result.rates);
                this.$set(this.creationLog.bid.abandoned[key], "response", result.bids[0].response);
                if (this.canSelectAlternativeOffer(result.bids[0].response)) {
                  this.selectOffer(bank, true, result.bids[0].id);
                }
              }
            });
          }
        })
        .catch(error => {
          console.error(error);
          if (this.isMultibid) {
            this.creationLog.bid.abandoned.forEach((offer, key) => {
              if (offer.bankSlug === selectAbandoned) {
                this.$set(this.creationLog.bid.abandoned[key], "loading", false);
              }
            });
          } else {
            this.creationLog.bid.abandoned.forEach((offer, key) => {
              if (offer.bankSlug === selectAbandoned) {
                this.$set(this.creationLog.bid.abandoned[key], "loading", false);
              }
            });
          }
        });
    },
    /**
     * Метод для создания заявки в альтернативном банке
     */
    async preUploadAbandoned(bankSlug) {
      await ApiBidService.upload(this.bidId, bankSlug, true);
    },
    async loadLog() {
      const data = await ApiBidService.getContinueInfo(this.$route.params.id);
      if (data) {
        if (data.bid) {
          this.isMultibid = data.bid.isMultibid;
          this.banks = Object.values(data.bid.offers).map(offer => offer.bankSlug);
          this.banksAbandoned = data.bid.abandoned;
          this.creationLog.bid = data.bid;
          Object.values(this.creationLog.bid.offers).forEach((offer) => {
            this.$set(this.creationLog.bid.offers[offer.bankSlug], "offerRotate", false);

          });
        }
        if (data.attachedBids) {
          this.isMultibid = true;
          this.banks = data.banks;
          this.banksAbandoned = data.attachedBids[0].abandoned;
          this.creationLog.attachedBids = data.attachedBids;
          this.creationLog.principal = data.principal;
          this.creationLog.multibidGroup = data.multibidGroup;
        }
      }
    },
    openError(messages) {
      console.log("showError");
      if (messages) {
        this.errors = messages;
      }
      this.$refs.showError.show();
    },
    selectAbandoned(selectAbandoned) {
      this.creationResultAbandoned(this.bidId, selectAbandoned);
    },
    async selectOffers() {
      this.$loader.show();
      // TODO: YF-401. Это костыль. Тк в альтернативных банках изначально не происходит создание заявок.
      // TODO: YF-401. По сути это правильнее перенести на бэк
      // TODO: start костыль
      const selectedAbandonedBankSlug = this.selectedBanks.find(bankSlug => this.abandonedBanksPlainList.includes(bankSlug));
      if (selectedAbandonedBankSlug) {
        await this.preUploadAbandoned(selectedAbandonedBankSlug);
      }
      // TODO: end костыль
      const data = await ApiBidService.selectOffer(this.$route.params.id, {
        bankSlug: this.selectedBanks,
        abandoned: false
      });
      if (data) {
        this.$loader.hide();
        this.$store.commit('continueCreate/updateSelectedBanks', [])
        this.$router.push({name: 'client-bid-index-new', params: {id: this.$route.params.id}});
      }
    },
    async selectOffer(selectedBank, abandoned, bidId) {
      this.$loader.show();
      const data = await ApiBidService.selectOffer(bidId, {
        bankSlug: selectedBank,
        abandoned: abandoned
      });
      if (data) {
        this.$loader.hide();
        this.$store.commit('continueCreate/updateSelectedBanks', [])
        const desiredIndexPage = this.bankService.getAnketaEntryPage(selectedBank)
        this.$router.push({name: desiredIndexPage, params: {id: bidId}});
      }
    },

    uploadBid(bidId, bankSlug) {
      return ApiBidService.upload(bidId, bankSlug, false)
        .then(result => {
          if (this.isMultibid) {
            this.creationLog.attachedBids.forEach(bid => {
              const resultBid = result.bids.find(resultBid => resultBid.id === bid.id);
              if (!resultBid) {
                return true;
              }

              this.$set(bid.offers[bankSlug], "bidId", resultBid.id);
              this.$set(bid.offers[bankSlug], "anketaDisplayYoFin", result.anketaDisplayYoFin);
              this.$set(bid.offers[bankSlug], "multiFilingMode", result.multiFilingMode);
              this.$set(bid.offers[bankSlug], "rates", result.rates);
              this.$set(bid.offers[bankSlug], "response", resultBid.response);
              this.$set(bid.offers[bankSlug], "loading", false);
            });

          } else {
            const criteria = offer => offer.bankSlug === bankSlug;
            const offer = this.creationLog.bid.offers.find(criteria);

            if (!offer) {
              throw new Error('Не удалось найти offer по заданному критерию');
            }

            this.$set(offer, "bidId", result.bids[0].id);
            this.$set(offer, "anketaDisplayYoFin", result.anketaDisplayYoFin);
            this.$set(offer, "multiFilingMode", result.multiFilingMode);
            this.$set(offer, "rates", result.rates);
            this.$set(offer, "response", result.bids[0].response);
            this.$set(offer, "loading", false);
          }
        })
        .catch(error => {
          console.error(error);
          if (this.isMultibid) {
            this.creationLog.attachedBids.forEach(bid => {
              this.$set(bid.offers[bankSlug], "loading", false);
            });
          } else {
            this.creationLog.bid.offers.forEach((offer, key) => {
              if (offer.bankSlug === bankSlug) {
                this.$set(this.creationLog.bid.offers[key], "loading", false);
              }
            });
          }
        });
    },

    /**
     * Удалить одиночную заявку
     * @param bidId
     * @returns {*}
     */
    removeBid(bidId) {
      return ApiBidService.remove(bidId, false)
        .then(() => {
          this.$router.push({name: "bid-list"});
          this.$toast.success('Заявка удалена')
        })
        .catch(error => {
          console.error(error);
          this.$toast.error('Произошла ошибка при удалении заявки')
        });
    },

    /**
     * Удалить групповую заявку
     * @param groupId
     * @returns {*}
     */
    removeGroup(groupId) {
      console.log(groupId)
      return ApiBidService.removeGroupBid(groupId)
        .then(() => {
          this.$router.push({name: "bid-list"});
          this.$toast.success('Группа удалена')
        })
        .catch(error => {
          console.error(error);
          this.$toast.error('Произошла ошибка при удалении группы')
        });
    },
    canSelectAlternativeOffer(response) {
      if (!response?.commission) {
        return false;
      }
      return Object.values(response.commission).length > 0 || response.shouldHideCommission;
    }
  }
};
</script>

<style lang="scss">
.offer-not-found {
  padding: 30px;
  text-align: center;
  font-size: 1.3rem;
}

.box-bid-info {
  background-color: #F9F9FF;
}

.dark .box-bid-info {
  background-color: #454545;
  color: rgb(var(--color-gray-300));
}

.offer-bottom-bar {
  display: flex;
  align-items: center;
  position: fixed;
  z-index: 100;
  bottom: 0;
  height: 85px;
  left: 0;
  right: 0;
  background: rgb(var(--color-white));
  box-shadow: 0px -5px 20px rgba(51, 51, 51, 0.05);
  justify-content: flex-end;
  padding-right: 20px;

  &_title {
    margin-right: 30px;
    color: rgb(var(--color-gray-500));
    text-transform: capitalize;
  }
}

.dark .offer-bottom-bar {
  background: rgb(var(--color-darkmode-700));
  box-shadow: 0px -5px 20px rgba(255, 255, 255, 0.05);
}

.bg-bid-card {
  background-color: rgb(249 249 255);
}
.bid-card_data {
  min-height: 160px;
  display: flex;
  flex-direction: column;
}

.dark .bg-bid-card {
  background-color: rgb(var(--color-darkmode-700));
}

.bid-card {
  min-height: 300px;
  border-radius: 16px;
  border-width: 2px;

  &:hover {

    border-color: rgb(var(--color-primary));
  }
}

@media (max-width: 480px) {
  .bid-card {
    min-height: auto;
  }
  .bid-card_data {
    min-height: 80px;
  }

  .content{
    margin-bottom: 100px;
  }

  .offer-bottom-bar {
    bottom: 100px;
    background: none;
    background: rgb(var(--color-white)/.7);
    padding: 5px 10px;
    box-shadow: 0px -5px 20px rgba(51, 51, 51, 0.05);

    &_title {
      display: none;
    }
    .select-all-bank{
      width: 100%;
    }
  }

  .bid-card {

  }
}
</style>
