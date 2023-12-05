<template>
  <div class="grid grid-cols-12 gap-6 mt-5">
    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <!--              -->
            <svg-round-success class="lucide report-box__icon text-success"/>
            <div class="ml-auto">
              <div class="report-box__indicator bg-success cursor-pointer">
                3-%
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide w-4 h-4 ml-0.5">
                  <polyline points="18 15 12 9 6 15"></polyline>
                </svg>
              </div>
            </div>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ statistic.countBids || 0}}
          </div>
          <div class="text-base text-slate-500 mt-1">Выдано заявок</div>
        </div>
      </div>
    </div>

    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-dollar class="lucide report-box__icon text-primary"/>
            <div class="ml-auto">
              <div class="report-box__indicator bg-success cursor-pointer">
                -%
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide w-4 h-4 ml-0.5">
                  <polyline points="18 15 12 9 6 15"></polyline>
                </svg>
              </div>
            </div>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ statistic.sumBids | priceStringFilter }}
          </div>
          <div class="text-base text-slate-500 mt-1">Сумма заявок</div>
        </div>
      </div>
    </div>

    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-percent class="lucide report-box__icon text-primary"/>

            <div class="report-box__indicator bg-success cursor-pointer ml-auto">
              -%
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                   class="lucide w-4 h-4 ml-0.5">
                <polyline points="18 15 12 9 6 15"></polyline>
              </svg>
            </div>

          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ statistic.sumAgentCommission | priceStringFilter }} ₽
          </div>
          <div class="text-base text-slate-500 mt-1">
            Сумма КВ
          </div>
        </div>
      </div>
    </div>

    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-file-text class="lucide report-box__icon text-pending"/>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ statistic.actCount }}
          </div>
          <div class="w-full mb-4 lg:mb-0">
            <div class="flex text-base text-slate-500 mt-1">
              <div class="mr-auto">Подписано {{ statistic.actSignedCount }}</div>
              <div>{{ percentSignedAct }} %</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</template>

<script>
import { priceFilter, priceStringFilter } from "@app/util/filters";
import SvgRoundSuccess from "@app/components/svg/SvgRoundSuccess.vue";
import SvgDollar from "@app/components/svg/SvgDollar.vue";
import SvgPercent from "@app/components/svg/SvgPercent.vue";
import SvgFileText from "@app/components/svg/SvgFileText.vue";

export default {
  name: "Widgets",
  components: {SvgFileText, SvgPercent, SvgDollar, SvgRoundSuccess},
  props: {
    statistic: {
      required: true,
      type: Object,
    }
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
    priceStringFilter(v) {
      return priceStringFilter(v)
    },
  },
  computed:{
    percentSignedAct(){
      return parseInt(this.statistic.actSignedCount / this.statistic.actCount * 100)
    }
  }
}
</script>
