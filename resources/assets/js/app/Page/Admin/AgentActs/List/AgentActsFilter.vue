<template>
  <div>
    <!-- Агент -->
    <div class="form-group mb-4">
      <input
        v-model="filter.agentName"
        type="text"
        class="form-control w-full box px-2"
        placeholder="Поиск актов агента"
        @input="filterAgentNameOnChange"
      >
      <div class="text-right text-gray-400">
        <yo-button
          @click="filterAgentNameClear"
          label="очистить"
          class-list="btn-sm mt-1"
        />
      </div>
    </div>
    <!-- Период -->
    <div class="form-group mb-4 flex">
      <v-dropdown v-if="hiddenMonth.length > 0" :placement="'bottom-end'">
        <yo-button class-list="btn-outline-primary mr-1 mb-1 nowrap btn-link btn-sm"
                   v-tooltip="{ content: 'Выбрать период' }">
          <template #before-icon>
            <svg-menu-vertical class="w-3 h-3 text-gray-400 cursor-pointer" />
          </template>
        </yo-button>
        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div v-for="month in hiddenMonth" class="dropdown-item" @click="filterPeriod(month.release_date)">
                {{ month.release_date | formatDateMountYear }}
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>
      <yo-button v-for="month in visibleMonth"
                 class-list="btn-sm mr-1 mb-1"
                 :class="{'btn-primary': month.release_date === filter.period}"
                 @click="filterPeriod(month.release_date)"
      >
        {{ month.release_date | formatDateMountYear }}
      </yo-button>
    </div>
  </div>
</template>

<script>
import {debounce} from "lodash";
import AgentActsService from "@/js/api/Admin/AgentActsService";
import moment from "moment/moment";
import 'moment/locale/ru';
import SvgBurger from "@app/components/svg/SvgBurger.vue";
import SvgMenuVertical from "@app/components/svg/SvgMenuVertical.vue";
import SvgDownload from "@app/components/svg/SvgDownload.vue";

export default {
  name: "AgentActsFilter",
  components: {SvgDownload, SvgMenuVertical, SvgBurger},
  data() {
    return {
      cacheName: 'agent-acts',
      filter: {
        agentName: null,
        period: null,
      },
      months: [],
      visibleMonthCount: 5,
    }
  },
  computed: {
    visibleMonth() {
      if (this.months.length <= this.visibleMonthCount) {
        return this.months;
      }
      const visibleMonth = this.months.slice(this.months.length - this.visibleMonthCount, this.months.length);
      if (!visibleMonth.find(period => period.release_date === this.filter.period)) {
        visibleMonth.unshift({ release_date: this.filter.period });
      }
      return visibleMonth;
    },
    hiddenMonth() {
      if (this.months.length <= this.visibleMonthCount) {
        return [];
      }
      const hiddenMonth = this.months.slice(0, this.months.length - this.visibleMonthCount);
      const i = hiddenMonth.findIndex(period => period.release_date === this.filter.period);
      if (i !== -1) {
        hiddenMonth.splice(i, 1);
      }
      return hiddenMonth;
    },
  },
  filters: {
    formatDateMountYear(value) {
      moment.locale('ru');
      const date = moment(value).format('MMMM Y');
      return date[0].toUpperCase() + date.slice(1).toLowerCase();
    },
  },
  async created() {
    const localFilter = JSON.parse(localStorage.getItem(this.cacheName + '.filter'));
    if (!!localFilter) {
      this.filter.agentName = localFilter.agentName ?? this.filter.agentName;
      this.filter.period = localFilter.period ?? this.filter.period;
    }
    this.update();
    // Периоды, когда были выдачи
    await this.getPeriod();
  },
  methods: {
    async getPeriod() {
      const result = await AgentActsService.getMonths();
      this.months = Object.values(result);
      if (this.months.length === 0) {
        this.filterPeriod(null);
        return;
      }
      if (this.months.find(period => period.release_date === this.filter.period)) {
        return;
      }
      this.filterPeriod(
        this.months.length === 1
        ? this.months[0].release_date
        : this.months[1].release_date
      );
    },
    filterAgentNameClear() {
      this.filter.agentName = null;
      this.update();
    },
    filterAgentNameOnChange: debounce(function (e) {
        this.update();
      }, 500
    ),
    filterPeriod(period) {
      if (this.filter.period === period) {
        return;
      }
      this.filter.period = period;
      this.update();
    },
    update() {
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      this.$emit('change', this.filter);
    },
  },
}
</script>

