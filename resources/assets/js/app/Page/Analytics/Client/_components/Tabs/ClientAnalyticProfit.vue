<template>
  <div>
    <div class="grid grid-cols-12 gap-5">
      <div class="col-span-6 sm:col-span-4 lg:col-span-3">
        <div class="form-group">
          <date-picker-facade v-model="filter.dateFrom" format="DD.MM.YYYY" placeholder="от"/>
        </div>
      </div>
      <div class="col-span-6 sm:col-span-4 lg:col-span-3">
        <div class="form-group">
          <date-picker-facade v-model="filter.dateTo" format="DD.MM.YYYY" placeholder="до"/>
        </div>
      </div>
      <div class="col-span-12 sm:col-span-4 lg:col-span-3">
        <div class="form-group">
          <select-bank
            v-model="filter.banks"
          />
        </div>
      </div>
    </div>

    <div class="mt-14 mb-3 grid grid-cols-12 gap-6 md:gap-10 intro-y">
      <div class="col-span-12 sm:col-span-6 md:col-span-4 py-6 sm:pl-5 md:pl-0 lg:pl-5">
        <div class="text-lg font-light">Заработано</div>

        <div class="2xl:flex mt-5 mb-3">
          <div class="flex items-center justify-center sm:justify-start">
            <div class="text-3xl font-medium text-primary">
              {{ income.amountIncome | priceFormat }}
              <svg-rub class="lucide w-4 h-4 ml-2"/>
            </div>
          </div>
        </div>
        <div class="2xl:text-base text-slate-600 dark:text-slate-300 mt-6 -mb-1">
          Средняя ставка
          <a href="" class="underline decoration-dotted underline-offset-4 dark:text-slate-400">
            {{ income.averageRatePercent | priceFormat }} %

          </a>
        </div>
      </div>
      <div
        class=" col-span-12 md:col-span-4 py-6 box px-10 sm:px-28 md:px-5 "
      >
        <div class="text-lg font-light">Средние ставки агента</div>
        <ratio-issued-bid-pie
          :items="averageRatesStatistics"
        />
      </div>
      <div
        class="col-span-12 sm:col-span-6 md:col-span-4 "
      >
        <div class="box p-5 zoom-in">
          <div class="flex items-center">
            <div class="w-2/4 flex-none">
              <div class="text-lg font-medium truncate">Тип заявок</div>
              <div class="text-slate-500 mt-1 text-success">
                До 1 млн.
              </div>
            </div>
            <div class="w-full ml-auto relative">
              <bid-sum-percent-pie
                height="70px"
              />
            </div>
          </div>
        </div>

        <div class="text-lg font-light mt-5 pt-5 border-t border-dashed">Популярный банк</div>
        <div class="h-16 mt-2">
          <bank-full-logo
            :bank-slug="favoriteBank"
            :position="'left'"
          />
        </div>
        <div class="text-lg font-light mt-5 pt-5 border-t border-dashed">Популярный продукт</div>
        <div class="mt-3 text-primary font-bold text-4xl">
          {{ getContractTypeName(favoriteProduct) }}
        </div>
      </div>
      <div
        class="box  col-span-12 md:col-span-4 py-6 px-10 sm:px-28 md:px-5"
      >
        <div class="text-lg font-light">
          Воронка созданных заявок
        </div>
        <funnel-custom
          :data="funnelCreatedCountBids"
          :legend="['Создано', 'Черновик', 'Направлено', 'Одобрено', 'Выдано']"
        />
      </div>

      <div
        class="col-span-12 sm:col-span-6 md:col-span-4 py-6 px-10 sm:px-28 md:px-5 "
      >
        <div class="text-lg font-light">Конверсия</div>
        <div class="mt-5 flex justify-space-between">
          <div>
            <div class="text-4xl font-medium text-primary">
              {{ conversion.approvalRate }} %
            </div>
            <div class="text-base font-light text-gray-500 mt-3">От <span class="font-normal">направленных</span> <br/>к
              <span class="font-medium">одобренным</span></div>
          </div>
          <div>
            <div class="text-4xl font-medium text-primary">
              {{ conversion.issuedRate }} %
            </div>
            <div class="text-base font-light text-gray-500 mt-3">От <span class="font-medium">одобренных</span> <br/>к
              <span class="font-medium">выданным</span></div>
          </div>
        </div>

      </div>

      <div
        class="box  col-span-12 md:col-span-4 py-6 px-10 sm:px-28 md:px-5 "
      >
        <div class="text-lg font-light">
          Воронка по сумме
        </div>
        <funnel-custom
          :data="funnelCreatedSumBids"
          :formattedSum="true"
          :legend="['Создано', 'Черновик', 'Направлено', 'Одобрено', 'Выдано']"
        />
      </div>
    </div>
    <div class="col-span-12 grid grid-cols-12 gap-6 mt-8">

      <div class="col-span-12 sm:col-span-6 2xl:col-span-3 intro-y">
        <div class="box p-5 zoom-in">
          <div class="flex">
            <div class="text-lg font-medium truncate mr-3">КВ</div>
            <div
              class="py-1 px-2 flex items-center rounded-full text-xs bg-slate-100 dark:bg-darkmode-400 text-slate-500 cursor-pointer ml-auto truncate">
              {{ statistic.statistic.reward.sum | priceFormat }} ₽
            </div>
          </div>
          <div class="mt-1">
            <div style="height: 58px;">
              <released-bid-sum-line
                height="58px"
                name="КВ"
                :items="statistic.statistic.reward.items"
              />
            </div>
          </div>
        </div>
      </div>
      <div class="col-span-12 sm:col-span-6 2xl:col-span-3 intro-y">
        <div class="box p-5 zoom-in">
          <div class="flex">
            <div class="text-lg font-medium truncate mr-3">Кол-во заявок</div>
            <div
              class="py-1 px-2 flex items-center rounded-full text-xs bg-slate-100 dark:bg-darkmode-400 text-slate-500 cursor-pointer ml-auto truncate">
              {{ statistic.statistic.count.count }}
            </div>
          </div>
          <div class="mt-1">
            <div style="height: 58px;">
              <created-bid-count-line
                height="58px"
                :items="statistic.statistic.count.items"
              />
            </div>
          </div>
        </div>
      </div>
      <div class="col-span-12 sm:col-span-6 2xl:col-span-3 intro-y">
        <div class="box p-5 zoom-in">
          <div class="flex">
            <div class="text-lg font-medium truncate mr-3">Сумма заявок</div>
            <div
              class="py-1 px-2 flex items-center rounded-full text-xs bg-slate-100 dark:bg-darkmode-400 text-slate-500 cursor-pointer ml-auto truncate">
              {{ statistic.statistic.sum.sum | priceStringFilter }} ₽
            </div>
          </div>
          <div class="mt-1">
            <div style="height: 58px;">
              <released-bid-sum-line
                height="58px"
                :items="statistic.statistic.sum.items"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ApiStatisticsService from "@/js/api/StatisticsService";
import { format, subMonths } from "date-fns";
import { priceFilter, priceStringFilter } from "@app/util/filters";
import SvgRub from "@app/components/svg/SvgRub.vue";
import ReleasedBidSumLine from "@app/components/Business/Statistic/ReleasedBidSumLine.vue";
import CreatedBidCountLine from "@app/components/Business/Statistic/CreatedBidCountLine.vue";
import SelectBank from "@app/components/Business/SelectBank.vue";
import DatePickerFacade from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import RatioIssuedBidPie from "@app/components/Business/Statistic/RatioIssuedBidPie.vue";
import FunnelCustom from "@app/components/_ui/Charts/FunnelCustom.vue";
import BidSumPercentPie from "@app/components/Business/Statistic/BidSumPercentPie.vue";
import BankFullLogo from "@app/components/svg/banks/BankFullLogo.vue";
import { getContractTypeName } from "@/js/api/Enums/ContractTypesEnum";

export default {
  name: "ClientAnalyticProfit",
  components: {
    BankFullLogo,
    BidSumPercentPie,
    SvgRub,
    ReleasedBidSumLine,
    CreatedBidCountLine, SelectBank, DatePickerFacade, RatioIssuedBidPie, FunnelCustom
  },
  data() {
    return {
      statistic: null,
      bank: 'ALL',
      filter: {
        dateFrom2: format(subMonths(new Date(), 1), 'yyyy-MM-dd'),
        dateFrom: '2021-01-01',
        dateTo: format(new Date(), 'yyyy-MM-dd'),
        groupType: 'week',
        banks: []
      },
      favoriteBank: null,
      favoriteProduct: null,
      income: {
        averageRatePercent: 0,
        amountIncome: 0
      },
      conversion: {
        approvalRate: 0,
        issuedRate: 0
      },
      funnelCreatedCountBids: {
        expectedData: [],
        actualData: []
      },
      funnelCreatedSumBids: {
        expectedData: [],
        actualData: []
      },
      averageRatesStatistics: {
        basic: 0,
        excess: 0,
        downgrade: 0,
      },
    }
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
    priceStringFilter(v) {
      return priceStringFilter(v);
    }
  },
  async created() {
    this.loadStat();
  },
  methods: {
    getContractTypeName,
    async changeBank(bank) {
      this.bank = bank;
      this.loadStat();
    },
    async loadStat() {
      this.loadBidsReleased();
      this.loadFunnelCreatedCountBidsStatistics();
      this.loadFunnelCreatedSumBidsStatistics();
      this.loadAverageRatesStatistics();
      this.loadConversion();
      this.loadMain();
    },
    async loadAverageRatesStatistics() {
      ApiStatisticsService.getAverageRate(this.filter)
        .then(result => {
          this.averageRatesStatistics = result
        })
    },
    async loadBidsReleased() {
      ApiStatisticsService.bidsReleased(
        {
          bank: this.bank,
          statisticTypes: ['sum', 'count', 'reward'],
          period: 'customPeriod',
          groupType: this.filter.groupType,
          dateFrom: this.filter.dateFrom,
          dateTo: this.filter.dateTo
        }
      )
        .then(result => {
          this.statistic = result
        });
    },
    async loadFunnelCreatedCountBidsStatistics() {
      ApiStatisticsService.funnelCreatedCountBids(this.filter)
        .then(result => {
          this.funnelCreatedCountBids.actualData = [
            {value: result.conversion.created, name: 'Создано'},
            {value: result.conversion.draft, name: 'Черновик'},
            {value: result.conversion.sentToBank, name: 'Направлено'},
            {value: result.conversion.approval, name: 'Одобрено'},
            {value: result.conversion.released, name: 'Выдано'},
          ]
          this.funnelCreatedCountBids.expectedData = [
            {value: result.conversion.created, name: 'Создано'},
            {value: result.conversion.created, name: 'Черновик'},
            {value: result.conversion.draft, name: 'Направлено'},
            {value: result.conversion.sentToBank, name: 'Одобрено'},
            {value: result.conversion.approval, name: 'Выдано'},
          ]
        })
    },
    async loadFunnelCreatedSumBidsStatistics() {
      ApiStatisticsService.funnelCreatedSumBids(this.filter)
        .then(result => {
          this.funnelCreatedSumBids.actualData = [
            {value: result.conversion.created, name: 'Создано'},
            {value: result.conversion.draft, name: 'Черновик'},
            {value: result.conversion.sentToBank, name: 'Направлено'},
            {value: result.conversion.approval, name: 'Одобрено'},
            {value: result.conversion.released, name: 'Выдано'},
          ]
          this.funnelCreatedSumBids.expectedData = [
            {value: result.conversion.created, name: 'Создано'},
            {value: result.conversion.created, name: 'Черновик'},
            {value: result.conversion.draft, name: 'Направлено'},
            {value: result.conversion.sentToBank, name: 'Одобрено'},
            {value: result.conversion.approval, name: 'Выдано'},
          ]
        })
    },
    async loadConversion() {
      ApiStatisticsService.getConversion(this.filter)
        .then(result => {
          this.conversion = result
        })
    },
    async loadMain() {
      ApiStatisticsService.getMain(this.filter)
        .then(result => {
          this.income = result.income
          this.favoriteBank = result.favoriteBank
          this.favoriteProduct = result.favoriteProduct
        })
    },
  },
  watch: {
    filter: {
      deep: true,
      handler() {
        this.loadStat()
      }
    }
  }
}
</script>

<style scoped>

</style>
