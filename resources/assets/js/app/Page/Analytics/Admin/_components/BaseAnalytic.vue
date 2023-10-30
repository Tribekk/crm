<template>
  <div class="mt-4">

    <div class="list-filter flex flex-wrap gap-2">
      <v-dropdown>
        <div
          class="filter-button filter-tag"
        >
          Дата создания
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="form-group">
                <yo-date-picker
                  v-model="filter.dateFrom"
                  :customClass="'mt-2'"
                  format="DD.MM.YYYY"
                  name="dateFinish"
                  placeholder="от"
                />
              </div>
              <div class="form-group">
                <yo-date-picker
                  v-model="filter.dateTo"
                  :customClass="'mt-2'"
                  format="DD.MM.YYYY"
                  name="dateFinish"
                  placeholder="до"
                />
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>
      <filter-summ v-model="filter"/>
      <v-dropdown>
        <div
          class="filter-button filter-tag"
        >
          Группировка
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <input v-model="filter.groupType" :value="'hours'" id="type_hours" type="radio">
                  <label for="type_hours">Час</label>
                </div>
                <div class="form-group mt-2">
                  <input v-model="filter.groupType" :value="'day'" id="type_day" type="radio">
                  <label for="type_day">День</label>
                </div>
                <div class="form-group mt-2">
                  <input v-model="filter.groupType" :value="'week'" id="type_week" type="radio">
                  <label for="type_week">Неделя</label>
                </div>
                <div class="form-group mt-2">
                  <input v-model="filter.groupType" :value="'month'" id="type_month" type="radio">
                  <label for="type_month">Месяц</label>
                </div>
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>


      <v-dropdown>
        <div class="filter-button filter-tag">
          Куратор : {{ filter.bankSlug.length || 'Все' }}
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <div>
                    <input
                      :checked="selectedAllCurators"
                      @change="selectAllCurator"
                      type="checkbox"
                      id="curatorAll"
                    >
                    <label for="curatorAll">Выбрать все</label>
                  </div>
                </div>
                <div
                  v-for="item in curators"
                  :key="'curator-'+item.id"
                  class="form-group flex justify-space-between mt-2"
                >
                  <div>
                    <input
                      v-model="filter.curators"
                      :id="'curator-'+item.id"
                      type="checkbox"
                      :value="item.id"
                    >
                    <label :for="'curator-'+item.id" class="mr-2">{{ item.fio }}</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown>
        <div class="filter-button filter-tag">
          Банки : {{ filter.bankSlug.length || 'Все' }}
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <div>
                    <input :checked="selectedAllBank" @change="selectAllBank" type="checkbox" id="banksAll">
                    <label for="banksAll">Выбрать все</label>
                  </div>
                </div>
                <div
                  v-for="bank in bankList"
                  :key="'bank-'+bank.slug"
                  class="form-group flex justify-space-between mt-2"
                >
                  <div>
                    <input v-model="filter.bankSlug" :id="'bank-'+bank.slug" type="checkbox"
                           :value="bank.slug">
                    <label :for="'bank-'+bank.slug" class="mr-2">{{ bank.title }}</label>
                  </div>
                  <bank-logo :bank-slug="bank.slug" class="bank-filter-icon"/>
                </div>
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown>
        <div class="filter-button filter-tag">
          Признаки : {{ filter.tags.length || 'Все' }}
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <div>
                    <input :checked="selectedAllTags" @change="selectAllTags" type="checkbox" id="tagAll">
                    <label for="tagAll">Выбрать все</label>
                  </div>
                </div>
                <div
                  v-for="tag in tagList"
                  :key="'tag-'+tag.id"
                  class="form-group flex justify-space-between mt-2"
                >
                  <div>
                    <input v-model="filter.tags" :id="'tag-'+tag.id" type="checkbox"
                           :value="tag.id">
                    <label :for="'tag-'+tag.id" class="mr-2">{{ tag.title }}</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <div class="cbox-tag">
        <input v-model="hideWeekend" type="checkbox" id="hideActiveBids">
        <label for="hideActiveBids">
          Скрыть выходные дни
        </label>
      </div>
    </div>

    <div class="row mt-4">

      <div class="col-12 col-lg-12">
        <div class="row">
          <h4 class="font-medium text-2xl mb-6">
            Заведение заявок
          </h4>
          <div class="col-12 col-lg-6">
            <div class="box p-5">
              <div>
                <h4 class="font-medium text-2xl">
                  {{ createdStatistics.count }}
                </h4>
                <div class="mt-2">
                  Создано заявок
                </div>
              </div>

              <div class="mt-3">
                <created-bid-count-line
                  :hideWeekend="hideWeekend"
                  :weekendDays="weekendDays"
                  :groupType="filter.groupType"
                  :items="createdStatistics.items"
                />
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-6">
            <div class="box p-5">
              <div>
                <div>
                  <h4
                    class="font-medium text-2xl"
                    v-tooltip="'Общая сумма ' + priceFormat(createdStatistics.sum)"
                  >
                    {{ createdStatistics.sum | priceStringFilter }}
                  </h4>
                </div>
                <div class="mt-2">Сумма заявок</div>
              </div>


              <div class="mt-3">
                <created-bid-sum-line
                  :hideWeekend="hideWeekend"
                  :weekendDays="weekendDays"
                  :groupType="filter.groupType"
                  :items="createdStatistics.items"
                />
              </div>
            </div>
          </div>

          <h4 class="font-medium text-2xl my-8">
            Выдачи
          </h4>

          <div class="col-12 col-lg-6">
            <div class="box p-5">
              <div>

                <h4 class="font-medium text-2xl">
                  {{ releasedStatistics.count }}
                </h4>
                <div class="mt-2">Выдано заявок</div>
              </div>
              <div class="mt-3">
                <released-bid-count-line
                  :hideWeekend="hideWeekend"
                  :weekendDays="weekendDays"
                  :groupType="filter.groupType"
                  :items="releasedStatistics.items"
                />
              </div>
            </div>
          </div>

          <div class="col-12 col-lg-6">
            <div class="box p-5">
              <div>
                <div>
                  <h4
                    class="font-medium text-2xl"
                    v-tooltip="'Общая сумма ' + priceFormat(releasedStatistics.sum)"
                  >
                    {{ releasedStatistics.sum | priceStringFilter }}
                  </h4>
                </div>
                <div class="mt-2">Сумма выдач</div>
              </div>

              <div class="mt-3">
                <released-bid-sum-line
                  :hideWeekend="hideWeekend"
                  :weekendDays="weekendDays"
                  :groupType="filter.groupType"
                  :items="releasedStatistics.items"
                />
              </div>
            </div>
          </div>

          <div class="col-12 mt-4">
            <div class="row">

              <div class="col-12 col-sm-6">
                <div>
                  <div class="text-sm 2xl:text-base font-medium">Средние ставки агента</div>
                </div>
                <div>
                  <ratio-issued-bid-pie
                    :items="averageRatesStatistics"
                  />
                </div>
              </div>

              <div class="col-12 col-sm-6">
                <div>
                  <div class="text-sm 2xl:text-base font-medium">Воронка созданных заявок</div>
                </div>
                <div>
                  <funnel-custom
                    :data="funnelCreation"
                    :legend="['Создано', 'Черновик', 'Направлено', 'Одобрено', 'Выдано']"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

</template>

<script>
import CreatedBidCountLine from "@app/components/Business/Statistic/CreatedBidCountLine.vue";
import RatioIssuedBidPie from "@app/components/Business/Statistic/RatioIssuedBidPie.vue";
import ApiAdminStatisticsService from "@/js/api/Admin/StatisticsService";
import { format, subMonths } from "date-fns";
import { priceFilter, priceStringFilter } from "@app/util/filters";
import CreatedBidSumLine from "@app/components/Business/Statistic/CreatedBidSumLine.vue";
import ReleasedBidCountLine from "@app/components/Business/Statistic/ReleasedBidCountLine.vue";
import ReleasedBidSumLine from "@app/components/Business/Statistic/ReleasedBidSumLine.vue";

import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import { BankSlugsForFilterEnum } from "@/js/api/Enums/BankSlugEnum";
import FunnelCustom from "@app/components/_ui/Charts/FunnelCustom.vue";
import AgentTagsEnum from "@/js/api/Enums/AgentTagsEnum";
import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import FilterSumm from "@app/components/Business/Filters/FilterSumm.vue";

export default {
  name: "BaseAnalytic",
  components: {
    FilterSumm, YoDatePicker, SvgArrowDown,
    FunnelCustom,
    BankLogo,
    ReleasedBidSumLine,
    ReleasedBidCountLine,
    CreatedBidSumLine,
    RatioIssuedBidPie,
    CreatedBidCountLine
  },
  filters: {
    priceStringFilter(v) {
      return priceStringFilter(v);
    }
  },

  data() {
    return {
      groupTypes: {
        hours: 'Час',
        day: 'День',
        week: 'Неделя',
        month: 'Месяц',
      },
      filter: {
        dateFrom: format(subMonths(new Date(), 1), 'yyyy-MM-dd'),
        dateTo: format(new Date(), 'yyyy-MM-dd'),
        groupType: 'day',
        bankSlug: [],
        tags: [],
        curators: [],
      },
      hideWeekend: false,
      weekendDays: [],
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
      curators: [],
      funnelCreation: {
        expectedData: [],
        actualData: []
      }
    }
  },
  created() {
    this.loadCurators()
    this.loadStat()
  },

  computed: {
    /** Список банков */
    bankList() {
      // TODO: временно, от задвоения ОТП-Банка (BASE-2318)
      return Object.values(BankSlugsForFilterEnum).filter(item => item.slug !== 'otpBankKik' && item.slug !== 'qiwibankKik');
    },

    tagList() {
      // TODO: временно, от задвоения ОТП-Банка (BASE-2318)
      return Object.values(AgentTagsEnum).filter(item => item.slug !== 'otpBankKik' && item.slug !== 'qiwibankKik');
    },
    selectedAllBank() {
      return this.filter.bankSlug.length === this.bankList.length
    },
    selectedAllTags() {
      return this.filter.tags.length === this.tagList.length
    },
    selectedAllCurators() {
      return this.filter.curators.length === this.curators.length
    },
  },

  methods: {
    priceFormat(v) {
      return priceFilter(v);
    },
    async loadWeekendDays() {
      ApiAdminStatisticsService.getWeekendDays(this.filter.dateFrom, this.filter.dateTo)
        .then(result => {
          this.weekendDays = result
        })
    },

    async loadStat() {
      this.loadWeekendDays()

      ApiAdminStatisticsService.getCreatedBidStatistic(this.filter)
        .then(result => {
          this.createdStatistics = result
        })

      ApiAdminStatisticsService.getReleasedBidStatistic(this.filter)
        .then(result => {
          this.releasedStatistics = result
        })
      ApiAdminStatisticsService.averageRates(this.filter)
        .then(result => {
          this.averageRatesStatistics = result
        })

      ApiAdminStatisticsService.getConversion(this.filter)
        .then(result => {
          this.funnelCreation.actualData = [
            {value: result.conversion.created, name: 'Создано'},
            {value: result.conversion.draft, name: 'Черновик'},
            {value: result.conversion.sentToBank, name: 'Направлено'},
            {value: result.conversion.approval, name: 'Одобрено'},
            {value: result.conversion.released, name: 'Выдано'},
          ]
          this.funnelCreation.expectedData = [
            {value: result.conversion.created, name: 'Создано'},
            {value: result.conversion.created, name: 'Черновик'},
            {value: result.conversion.draft, name: 'Направлено'},
            {value: result.conversion.sentToBank, name: 'Одобрено'},
            {value: result.conversion.approval, name: 'Выдано'},
          ]
        })
    },

    selectAllBank() {
      let isSelectedAll = this.filter.bankSlug.length === this.bankList.length;
      if (!isSelectedAll) {
        this.filter.bankSlug = this.bankList.map(item => item.slug);
        return
      }
      this.filter.bankSlug = [];
    },

    selectAllCurator() {
      let isSelectedAll = this.filter.curators.length === this.curators.length;
      if (!isSelectedAll) {
        this.filter.curators = this.curators.map(item => item.slug);
        return
      }
      this.filter.curators = [];
    },
    selectAllTags() {
      let isSelectedAll = this.filter.tags.length === this.tagList.length;
      if (!isSelectedAll) {
        this.filter.tags = this.tagList.map(item => item.slug);
        return
      }
      this.filter.tags = [];
    },

    async loadCurators() {
      ApiCuratorService.getAllCurators()
        .then(result => {
          this.curators = result;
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

<style>
.trigger {
  width: 100%;
}
</style>
