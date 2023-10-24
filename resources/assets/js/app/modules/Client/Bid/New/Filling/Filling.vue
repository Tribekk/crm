<template>
  <div>
    <div v-if="activeLog" class="row">
      <div v-if="activeLog.bid.isMultiBid" class="col-12 mt-2">
        <div class="row">
          <div class="col-12 col-md-4"><b>Группа</b></div>
          <div class="col-12 col-md-8">{{ activeLog.bid.multiBidGroup }}</div>
        </div>
      </div>

      <table class="table table-report max-md:table-adaptive table-filing-logs">
        <thead>
        <tr>
          <th>Банк</th>
          <th>Статус</th>
          <th v-if="$store.getters['user/hasPermission'](['bids.change-bank'])"></th>
        </tr>
        </thead>
        <tbody>
        <template
          v-for="(log,key) in activeLog.bid.offers"
        >
          <tr @click="$set(log,'show', !log.show)" :key="log.bankSlug" class="cursor-pointer">
            <td data-col-name="bank">
              <div class="flex items-center" :slug="log.bankSlug">
                <svg-full-bank-slug :bank-slug="log.bankSlug" class="w-2/3"/>
              </div>
              <div class="mt-2 flex items-center">
                <div v-if="log.response.autoOffer" class="mr-3 text-warning">
                  <svg-lightning
                    v-tooltip="'Автопредложение'"
                    height="24" width="24"
                  />
                </div>
                <div>
                  ID:
                  {{ log.response.external_id || 'Не определен' }}
                </div>
              </div>
            </td>
            <td data-col-name="status">{{ filingStatusesTitle(log.status) }}</td>
            <td
              v-if="$store.getters['user/hasPermission'](['bids.change-bank'])"
              data-col-name="action"
            >
              <button
                v-if="log.response.external_id"
                @click="changeBank(log.id)"
                class="btn  btn-outline-primary"
              >
                Выбрать
              </button>
              <button
                v-if="!log.response.external_id"
                @click="repeatCreation(log.id)"
                class="btn  btn-outline-primary"
              >
                Повторить
              </button>
            </td>
          </tr>
          <tr v-if="log.show" :key="'full'+log.bankSlug">
            <td colspan="4">
              <div v-if="!log.response.external_id" class="row mb-2">
                <h5>Указать ID</h5>
                <div class="col-12 col-md-6 mt-2">
                  <input
                    v-model="log.response.new_external_id"
                    class="form-control"
                    type="text"
                  >
                </div>
                <div class="col-12 col-md-6 mt-2">
                  <button @click="updateExternalId(key)" class="btn  btn-primary ">
                    Сохранить
                  </button>
                </div>
              </div>
              <div
                v-if="log.response.commission && Object.values(log.response.commission).length>0"
                class="row mt-2"
              >
                <div class="col-12 mt-2">
                  <div class="row">
                    <div class="col-12 col-md-4"><b>Комиссия по тарифу</b></div>
                    <div class="col-12 col-md-8">{{ log.response.commission.basicTariffValue | priceFormat }}</div>
                  </div>
                </div>

                <div class="col-12 mt-2">
                  <div class="row">
                    <div class="col-12 col-md-4"><b>Комиссия банка</b></div>
                    <div class="col-12 col-md-8">{{ log.response.commission.basicCommission | priceFormat }}</div>
                  </div>
                </div>
                <div v-if="log.response.commission.desiredCommission" class="col-12 mt-2">
                  <div class="row">
                    <div class="col-12 col-md-4"><b>Итоговая комиссия</b></div>
                    <div class="col-12 col-md-8">{{ log.response.commission.desiredCommission | priceFormat }}</div>
                  </div>
                </div>
              </div>
              <template v-if="log.response.messages && Object.values(log.response.messages).length>0">
                <h5 class="mt-4">Отказ прескоринга</h5>
                <div v-for="(msg, key) in log.response.messages" :key="'msg'+key" class="row">
                  <div class="col-12 mt-2">
                    <div class="row">
                      <div class="col-12 col-md-12">* {{ msg }}</div>
                    </div>
                  </div>
                </div>
              </template>
              <template v-if="log.response.errors && Object.values(log.response.errors).length>0">
                <h5>Ошибки подачи</h5>
                <template v-for="(error, key) in log.response.errors">
                  <div
                    v-if="error"
                    :key="'msg'+key"
                    class="row"
                  >
                    <div class="col-12 mt-2">
                      <div class="row">
                        <div class="col-12 col-md-12">* {{ error }}</div>
                      </div>
                    </div>
                  </div>
                </template>
              </template>
            </td>
          </tr>
        </template>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>

import ApiLogFilingService from "@/js/api/LogFilingService";
import { mapGetters } from "vuex";
import { priceFilter } from "@app/util/filters";
import { format, parseISO } from "date-fns";
import { BankSlugsEnum } from "@/js/api/Enums/BankSlugEnum";
import FilingStatusesEnum from "@/js/api/Enums/FilingStatusesEnum";
import { BidStatusesEnum } from "@/js/api/Enums/BidStatusesEnum";
import { BgTypesEnum } from "@/js/api/Enums/BgTypesEnum";
import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";
import SvgFullBankSlug from "@app/components/svg/banks/BankFullLogo.vue";
import SvgLightning from "@app/components/svg/SvgLightning.vue";

export default {
  name: 'Index',
  components: {SvgLightning, SvgFullBankSlug},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
  },
  data() {
    return {
      activeLog: null,
    }
  },
  created() {
    this.loadLog();
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
    dateFormat(v) {
      return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    },
  },
  methods: {
    async loadLog() {
      const data = await ApiLogFilingService.getByBidId(this.bid.id)
      if (data) {
        this.activeLog = data;
      }
    },

    async changeBank(id) {
      this.$loader.show();
      await ApiLogFilingService.applyLog(id);
      this.$loader.hide();
    },
    async resetBank() {
      this.$loader.show();
      await ApiLogFilingService.resetBank(this.activeLog.bid.id);
      this.$loader.hide();
    },

    async updateExternalId(key) {
      this.$loader.show();
      await ApiLogFilingService.changeExternalId(this.activeLog.bid.offers[key].id, this.activeLog.bid.offers[key].response.new_external_id);

      this.$set(this.activeLog.bid.offers[key].response, 'external_id', this.activeLog.bid.offers[key].response.new_external_id)
      this.$loader.hide();
    },

    async repeatCreation(id) {
      this.$loader.show();
      await ApiLogFilingService.repeatCreation(id);

      this.$loader.hide();
    },
    getBankName(slug) {
      if (!slug) return 'YoFin';
      return Object.values(BankSlugsEnum).find(item => item.slug === slug).title
    },
    /**
     * Вывести наименование статуса подачи
     */
    filingStatusesTitle(statusId) {
      const status = Object.values(FilingStatusesEnum).find(item => item.id === parseInt(statusId, 10));
      return status === undefined ? 'Не определен' : status.title;
    },
    /**
     * Вывести наименование статуса заявки
     */
    bidStatusesTitle(statusId) {
      const status = Object.values(BidStatusesEnum).find(item => item.id === parseInt(statusId, 10));
      return status === undefined ? 'Не допущена' : status.title;
    },

    /**
     * Вывести наименование типа БГ
     */
    bgTypeName(type) {
      const bgType = Object.values(BgTypesEnum).find(item => item.id === parseInt(type, 10));
      return bgType === undefined ? 'Не определен' : bgType.name;
    },
    /**
     * Вывести наименование продукта
     */
    contractTypeName(type) {
      const bgType = Object.values(ContractTypesEnum).find(item => item.id === parseInt(type, 10));
      return bgType === undefined ? 'Не определен' : bgType.title;
    },
  },
};
</script>


<style scoped lang="scss">

</style>
