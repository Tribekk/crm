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

      <filter-bank v-model="filter.banks"/>

      <div class="cbox-tag">
        <input v-model="hideWeekend" type="checkbox" id="digitalHideActiveBids">
        <label for="digitalHideActiveBids">
          Скрыть выходные дни
        </label>
      </div>
    </div>


    <h4 class="font-medium text-2xl mt-6 mb-6">
      Заведение заявок
    </h4>
    <div class="col-12">
      <div class="box p-5">
        <div>
          <h4 class="font-medium text-2xl">
            <!--            {{ createdStatistics.count }}-->
          </h4>
          <div class="mt-2">
            Создано заявок
          </div>
        </div>

        <div class="mt-3">
          <created-bid-count-line
            :groupType="filter.groupType"
            :hideWeekend="hideWeekend"
            :events="events"
            :weekendDays="weekendDays"
            :items="createdStatistics.items"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import CreatedBidCountLine from "@app/components/Business/Statistic/CreatedBidCountLine.vue";
import ApiAdminStatisticsService from "@/js/api/Admin/StatisticsService";
import { format, subMonths } from "date-fns";
import FilterSumm from "@app/components/Business/Filters/FilterSumm.vue";
import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import FilterBank from "@app/Page/Bid/List/Filter/FilterBank.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";

export default {
  name: "DigitalAnalytic",
  components: {YoDatePicker, FilterBank, SvgArrowDown, FilterSumm, CreatedBidCountLine},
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
        sumFrom: null,
        sumTo: null,
        groupType: 'day',
        bankSlug: [],
        banks: [],
      },
      events: [],
      hideWeekend: false,
      weekendDays: [],
      createdStatistics: {
        count: 0,
        sum: 0,
        items: []
      },
    }
  },
  created() {
    this.loadStat()
  },
  methods: {
    async loadWeekendDays() {
      ApiAdminStatisticsService.getWeekendDays(this.filter.dateFrom, this.filter.dateTo)
        .then(result => {
          this.weekendDays = result
        })
    },
    async loadEvents() {
      ApiAdminStatisticsService.getEvents(this.filter.dateFrom, this.filter.dateTo)
        .then(result => {
          this.events = result
        })
    },
    async loadStat() {
      this.loadWeekendDays()
      this.loadEvents()

      ApiAdminStatisticsService.getCreatedBidStatistic(this.filter)
        .then(result => {
          this.createdStatistics = result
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

<style scoped lang="scss">

</style>
