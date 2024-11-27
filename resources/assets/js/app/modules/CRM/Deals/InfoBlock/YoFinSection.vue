<template>
  <div class="p-4 mt-2">
    <div v-if="isNewDeal" class="alert alert-secondary">
      Необходимо сохранить сделку
    </div>
    <div v-else>
      <div v-if="dealBids.length === 0" class="alert alert-secondary">
        Для данного лида не было создано ни одной заявки
      </div>
      <div v-else>
        <div class="text-xl text-gray-400 col-span-3 mt-6 mb-2">
          Список заявок
        </div>
        <div v-for="dealBid in dealBids" class="flex gap-3 flex-col mt-4">
          <div class="flex flex-col border p-2 comment-block">
            <div class="flex justify-space-between gap-3">
              <a
                :href="dealBid.link"
                target="_blank"
                class="flex gap-4 text-black text-decoration-none"
                v-tooltip="{content: 'Перейти в заявку'}"
              >
                <b class="text-decoration-underline">Заявка №{{ dealBid.bid_id }}</b>
                <div class="text-gray-400">₽ {{ dealBid.sum | priceFilter }}</div>
              </a>
              <div class="text-gray-400">до {{ dealBid.dateFinish | dateFormat }}</div>
            </div>
            <div class="flex justify-end gap-3 mt-2">
              <a
                :href="`https://zakupki.gov.ru/epz/order/notice/ea20/view/common-info.html?regNumber=${dealBid.purchase}`"
                target="_blank"
                class="flex gap-4 text-black text-decoration-underline cursor-pointer"
                v-tooltip="{content: 'Перейти в закупку'}"
              >
                Закупка №{{ dealBid.purchase }}
              </a>
            </div>
            <div class="flex mt-4">
              <a
                :href="dealBid.link"
                target="_blank"
                class="flex text-black text-decoration-none"
                v-tooltip="{content: 'Перейти в заявку'}"
              >
                <div class="badge badge-pimary">
                  {{ dealBid.product | contractType }}
                </div>
                <div class="badge badge-secondary">
                  {{ dealBid.type | bgType }}
                </div>
              </a>
            </div>
            <template v-if="Object.values(dealBid.banks).length > 0">
              <div class="mt-4 border-t pt-2">
                <div
                  v-for="(statuses, slug) in dealBid.banks"
                  class="cursor-pointer"
                >
                  <div
                    class="flex p-2 gap-2 items-center bank-item"
                    :class="{current: isCurrentBank(dealBid.bid_id, slug)}"
                    v-tooltip="{content: getBankName(slug) + ': подробнее'}"
                    @click="moreExpand(dealBid.bid_id, slug, statuses)"
                  >
                    <bank-logo :bank-slug="slug"/>
                    <div class="ml-2 text-sm">
                      <div class="text-gray-400">
                        {{ statuses[statuses.length - 1].created_at | dateTimeFormat }}
                      </div>
                      <div>
                        {{ statuses[statuses.length - 1].status_label }}
                      </div>
                    </div>
                  </div>
                  <div v-if="isCurrentBank(dealBid.bid_id, slug)" class="ml-4 pl-4 gap-4">
                    <div class="timeline gap-4 mt-4">
                      <div
                        v-for="(status, i) in bankStatusesMore.statuses"
                        class="timeline-item flex items-start gap-4"
                        :class="{'timeline-item-current': i === (bankStatusesMore.statuses.length - 1) }"
                      >
                        <i class="timeline-item-icon pi pi-check"></i>
                        <div>
                          <div class="text-sm text-gray-400">
                            {{ status.created_at | dateTimeFormat }}
                          </div>
                          <div>
                            {{ status.status_label }}
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="flex justify-end gap-4">
                      <button @click="moreCollapse" class="btn btn-sm btn-link text-decoration-underline">
                        Свернуть
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </template>
          </div>
        </div>
      </div>
      <div class="text-xl text-gray-400 col-span-3 mt-6 mb-2">
        Создание новой заявки
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Продукт</div>
      <div class="col-span-2">
        <yo-select
          v-model="bid.product"
          :list="productList"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Тип заявки</div>
      <div class="col-span-2">
        <yo-select
          v-model="bid.type"
          :list="typeList"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Закупка</div>
      <div class="col-span-2">
        <yo-input
          v-model="bid.purchase"
          placeholder="Номер закупки"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Сумма заявки</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="bid.sum"
          placeholder="Введите сумму заявки"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Дата окончания</div>
      <div class="col-span-2">
        <yo-date
          v-model="bid.finishDate"
          placeholder="Дата окончания"
        />
      </div>
      <div class="flex items-center justify-end w-100 mb-4 mt-2">
        <button @click="create" class="btn btn-primary btn-sm inline-block items-center flex">
          <i class="pi pi-plus-circle mr-2"/>
          Создать заявку
        </button>
      </div>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";
import YoFile from "@app/components/_ui/YoFile.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {ContractTypesEnum} from "@/js/api/Enums/ContractTypesEnum";
import {BgTypesEnum} from "@/js/api/Enums/BgTypesEnum";
import _ from "lodash";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {priceFilter} from "@app/util/filters";
import {format, parseISO} from "date-fns";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import {getBankName} from "@/js/api/Enums/BankSlugEnum";
import {Centrifuge} from "centrifuge";

export default {
  name: "YoFinSection",
  components: {BankLogo, YoSelect, YoDatePicker, YoFile},
  data() {
    return {
      bid: {
        product: 0,
        type: 0,
        sum: null,
        finishDate: null,
        purchase: null,
      },
      contractTypesEnum: ContractTypesEnum,
      bgTypesEnum: BgTypesEnum,
      productList: _.map(Object.values(ContractTypesEnum), item => ({label: item.fullTitle, value: item.id})),
      bankStatusesMore: null,
    };
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-';
      return format(parseISO(v), 'dd.MM.yyyy');
    },
    dateTimeFormat(v) {
      if (!v) return '-';
      return format(parseISO(v), 'dd.MM.yyyy HH:ii:ss');
    },
    contractType(v) {
      if (v === undefined) return '-';
      return Object.values(ContractTypesEnum).find(a => a.id === v).fullTitle;
    },
    bgType(v) {
      if (v === undefined) return '-';
      return Object.values(BgTypesEnum).find(a => a.value === v).name;
    },
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      dealBids: 'deal/dealBids',
    }),
    dealId() {
      return this.$route.params.id
    },
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
    typeList() {
      if (this.bid.product === undefined) {
        return [];
      }
      return Object.values(BgTypesEnum).filter(t => t.contract_types.includes(this.bid.product)).map(type => {
        return {label: type.name, value: type.value}
      });
    },
  },
  methods: {
    ...mapActions({
      loadBids: 'deal/loadBids',
      createBid: 'deal/createBid',
      loadDealHistory: 'deal/loadDealHistory',
    }),
    getBankName,
    async create() {
      this.$loader.show();
      await this.createBid({
        ...this.bid, dealId: this.dealId
      })
      this.$toast.success('Заявка создана на YoFin. Перейдите в заявку, что бы выбрать банки для подачи');
      this.$loader.hide();
      this.loadBids();
      this.loadDealHistory();
    },
    moreExpand(bidId, bank, statuses) {
      if (this.bankStatusesMore && this.bankStatusesMore.bank === bank) {
        this.moreCollapse();
        return;
      }
      this.bankStatusesMore = {
        bidId,
        bank,
        statuses
      };
    },
    isCurrentBank(bidId, bank) {
      return this.bankStatusesMore
        && this.bankStatusesMore.bidId === bidId
        && this.bankStatusesMore.bank === bank;
    },
    moreCollapse() {
      this.bankStatusesMore = null;
    },
    centrifuge() {
      const endpoint = `${import.meta.env.VITE_APP_BROADCAST_HOST || 'ws://localhost:8000'}/connection/websocket`
      const centrifuge = new Centrifuge(endpoint, {
        token: this.deal.token_public
      })
      const privateChannel = centrifuge.newSubscription(`yobox:deal-${this.dealId}`, {
        token: this.deal.token_private
      })
      privateChannel.subscribe()
      privateChannel.on('publication', ({ data }) => {
        this.$store.dispatch('broadcastProcess', data);
      });
      centrifuge.connect();
    },
  },
  watch: {
    dealId: {
      immediate: true,
      handler(dealId) {
        if (!this.isNewDeal && dealId) {
          this.loadBids();
          this.bid.sum = this.deal.execSum;
          this.centrifuge();
        }
      }
    },
    dealBids: {
      deep: true,
      handler() {
        if (this.bankStatusesMore === null) {
          return;
        }
        const bid = this.dealBids.find(bid => bid.id === this.bankStatusesMore.bidId);
        if (!bid) {
          return;
        }
        this.bankStatusesMore = {
          bidId: this.bankStatusesMore.bidId,
          bank: this.bankStatusesMore.bank,
          statuses: bid.banks[this.bankStatusesMore.bank]
        };
      }
    },
  }
}
</script>

<style scoped lang="scss">
.bank-item {
  &.current {
    background: rgb(var(--color-gray-200));
  }
}
</style>
