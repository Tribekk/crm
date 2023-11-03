<template>
  <div>
    <div class="box p-4 grid grid-cols-12 gap-6">
      <div class="col-span-12 sm:col-span-4 lg:col-span-3">
        <div class="form-group">
          <date-picker-facade v-model="filter.dateFrom" format="DD.MM.YYYY" placeholder="от"/>
        </div>
      </div>
      <div class="col-span-12 sm:col-span-4 lg:col-span-3">
        <div class="form-group">
          <date-picker-facade v-model="filter.dateTo" format="DD.MM.YYYY" placeholder="до"/>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-6">
      <div
        class="col-span-12 sm:col-span-6 md:col-span-4 py-6 pb-0 sm:pl-5 md:pl-0 lg:pl-5 flex flex-col justify-space-between">
        <div>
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

        <div class="box p-5 zoom-in">
          <div class="flex items-center">
            <div class="">
              <div class="text-lg font-medium truncate">Процент выдач</div>
              <div class="text-slate-500 ml-4 text-danger">
                {{ getPercentReleased }}%
              </div>
            </div>
            <div class="w-full ml-auto relative mt-4">
              <released-bid-percent-pie
                :items="percentageReleased.items"
              />
            </div>
          </div>
        </div>
      </div>

      <div
        class="row-start-2 md:row-start-auto col-span-12 md:col-span-4 py-6 box px-10 sm:px-28 md:px-5 zoom-in"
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
    </div>


    <div class="grid grid-cols-12 gap-6 mt-8">
      <div
        class="box row-start-2 md:row-start-auto col-span-12 md:col-span-4 py-6 px-10 sm:px-28 md:px-5"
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
        class="box row-start-0 md:row-start-2 md:row-start-auto col-span-12 md:col-span-4 py-6 px-10 sm:px-28 md:px-5 "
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
    <div class="grid grid-cols-12 gap-6 mt-10">
      <div
        class="row-start-0 md:row-start-auto col-span-12 md:col-span-6 py-6 box px-10 sm:px-28 md:px-5">
        <div class="flex flex-wrap items-center">
          <div class="flex items-center w-full sm:w-auto justify-center sm:justify-start mr-auto mb-5 2xl:mb-0">
            <div class="w-2 h-2 bg-primary rounded-full -mt-4"></div>
            <div class="ml-3.5">
              <div class="relative text-xl 2xl:text-2xl font-medium leading-6 2xl:leading-5 pl-3.5 2xl:pl-4">
                {{ createdStatistics.count }}
              </div>
              <div class="text-slate-500 mt-2">Создано заявок</div>
            </div>
          </div>
        </div>


        <div class="mt-6">
          <created-bid-count-line
            :items="createdStatistics.items"
          />
        </div>
      </div>

      <div
        class="row-start-2 md:row-start-auto col-span-12 md:col-span-6 py-6 box px-10 sm:px-28 md:px-5">
        <div class="flex flex-wrap items-center">
          <div class="flex items-center w-full sm:w-auto justify-center sm:justify-start mr-auto mb-5 2xl:mb-0">
            <div class="w-2 h-2 bg-primary rounded-full -mt-4"></div>
            <div class="ml-3.5">
              <div
                v-tooltip="'Общая сумма ' + priceFormat(createdStatistics.sum)"
                class="relative text-xl 2xl:text-2xl font-medium leading-6 2xl:leading-5 pl-3.5 2xl:pl-4"
              >
                {{ createdStatistics.sum | priceStringFilter }}
              </div>
              <div class="text-slate-500 mt-2">Сумма заявок</div>
            </div>
          </div>
        </div>

        <div class="mt-6">
          <created-bid-sum-line
            :items="createdStatistics.items"
          />
        </div>
      </div>

    </div>


    <div class="grid grid-cols-12 gap-6">
      <div
        class="row-start-0 md:row-start-auto col-span-12 md:col-span-6 py-6 box px-10 sm:px-28 md:px-5 mt-5">
        <div class="flex flex-wrap items-center">
          <div class="flex items-center w-full sm:w-auto justify-center sm:justify-start mr-auto mb-5 2xl:mb-0">
            <div class="w-2 h-2 bg-primary rounded-full -mt-4"></div>
            <div class="ml-3.5">
              <div class="relative text-xl 2xl:text-2xl font-medium leading-6 2xl:leading-5 pl-3.5 2xl:pl-4">
                {{ releasedStatistics.count }}
              </div>
              <div class="text-slate-500 mt-2">Выдано заявок</div>
            </div>
          </div>
        </div>
        <div class="mt-6">
          <released-bid-count-line
            :items="releasedStatistics.items"
          />
        </div>
      </div>

      <div
        class="row-start-0 md:row-start-auto col-span-12 md:col-span-6 py-6 box px-10 sm:px-28 md:px-5 mt-5">
        <div class="flex flex-wrap items-center">
          <div class="flex items-center w-full sm:w-auto justify-center sm:justify-start mr-auto mb-5 2xl:mb-0">
            <div class="w-2 h-2 bg-primary rounded-full -mt-4"></div>
            <div class="ml-3.5">
              <div
                v-tooltip="'Общая сумма ' + priceFormat(releasedStatistics.sum)"
                class="relative text-xl 2xl:text-2xl font-medium leading-6 2xl:leading-5 pl-3.5 2xl:pl-4"
              >
                {{ releasedStatistics.sum | priceStringFilter }}
              </div>
              <div class="text-slate-500 mt-2">Сумма выдач</div>
            </div>
          </div>
        </div>
        <div class="mt-6">
          <released-bid-sum-line
            :items="releasedStatistics.items"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>


import SvgRub from "@app/components/svg/SvgRub.vue";
import ReleasedBidSumLine from "@app/components/Business/Statistic/ReleasedBidSumLine.vue";
import CreatedBidSumLine from "@app/components/Business/Statistic/CreatedBidSumLine.vue";
import FunnelCustom from "@app/components/_ui/Charts/FunnelCustom.vue";
import RatioIssuedBidPie from "@app/components/Business/Statistic/RatioIssuedBidPie.vue";
import ReleasedBidCountLine from "@app/components/Business/Statistic/ReleasedBidCountLine.vue";
import CreatedBidCountLine from "@app/components/Business/Statistic/CreatedBidCountLine.vue";
import DatePickerFacade from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import BidSumPercentPie from "@app/components/Business/Statistic/BidSumPercentPie.vue";
import ReleasedBidPercentPie from "@app/components/Business/Statistic/ReleasedBidPercentPie.vue";
import { priceFilter, priceStringFilter } from "@app/util/filters";
import { format, subMonths } from "date-fns";
import UserStatisticsService from "@/js/api/Admin/UserStatisticsService";
import BankFullLogo from "@app/components/svg/banks/BankFullLogo.vue";
import { getContractTypeName } from "@/js/api/Enums/ContractTypesEnum";

export default {
  name: "AgentAnalyticProfit",
  props: {
    agent: {
      type: Object
    },
  },
  components: {
    BankFullLogo,
    SvgRub,
    ReleasedBidSumLine,
    CreatedBidSumLine,
    FunnelCustom,
    RatioIssuedBidPie,
    ReleasedBidCountLine,
    CreatedBidCountLine,
    DatePickerFacade,
    BidSumPercentPie,
    ReleasedBidPercentPie
  },
  data() {
    return {
      dateFrom: format(subMonths(new Date(), 1), 'yyyy-MM-dd'),
      dateTo: format(new Date(), 'yyyy-MM-dd'),
      filter: {

        dateFrom: '2021-09-01',
        dateTo: '2022-04-01',
      },
      favoriteBank: null,
      favoriteProduct: null,
      income: {
        averageRatePercent: 0,
        amountIncome: 0
      },
      createdStatistics: {
        count: 0,
        sum: 0,
        items: []
      },
      releasedStatistics: {
        count: 0,
        sum: 0,
        items: []
      },
      averageRatesStatistics: {
        basic: 0,
        excess: 0,
        downgrade: 0,
      },
      percentageReleased: {
        items: {
          released: 0,
          work: 0,
          declined: 0,
        }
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
      }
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
    console.log('this.agent');
    console.log(this.agent);
    this.loadStat();
  },
  computed: {
    getPercentReleased() {
      let percent = this.percentageReleased.items.released / (this.percentageReleased.items.work + this.percentageReleased.items.declined) * 100;
      if (percent) {
        return percent.toFixed(2);
      }
      return 0;
    }
  },
  methods: {
    getContractTypeName,
    priceFormat(v) {
      return priceFilter(v);
    },
    loadStat() {
      this.loadCreatedBids();
      this.loadReleasedBids();
      this.loadAverageRatesStatistics();
      this.loadConversion();
      this.loadPercentageReleased();
      this.loadFunnelCreatedCountBidsStatistics();
      this.loadFunnelCreatedSumBidsStatistics();
      this.loadMain();
    },
    async loadMain() {
      UserStatisticsService.getMain(this.agent.userId, this.filter)
        .then(result => {
          this.income = result.income
          this.favoriteBank = result.favoriteBank
          this.favoriteProduct = result.favoriteProduct
        })
    },
    async loadCreatedBids() {
      UserStatisticsService.getCreatedBid(this.agent.userId, this.filter)
        .then(result => {
          this.createdStatistics = result
        })
    },
    async loadReleasedBids() {
      UserStatisticsService.getReleasedBid(this.agent.userId, this.filter)
        .then(result => {
          this.releasedStatistics = result
        })
    },
    async loadAverageRatesStatistics() {
      UserStatisticsService.getAverageRate(this.agent.userId, this.filter)
        .then(result => {
          this.averageRatesStatistics = result
        })
    },
    async loadPercentageReleased() {
      UserStatisticsService.getPercentageReleased(this.agent.userId, this.filter)
        .then(result => {
          this.percentageReleased = result
        })
    },
    async loadConversion() {
      UserStatisticsService.getConversion(this.agent.userId, this.filter)
        .then(result => {
          this.conversion = result
        })
    },
    async loadFunnelCreatedCountBidsStatistics() {
      UserStatisticsService.funnelCreatedCountBids(this.agent.userId, this.filter)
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
      UserStatisticsService.funnelCreatedSumBids(this.agent.userId, this.filter)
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
