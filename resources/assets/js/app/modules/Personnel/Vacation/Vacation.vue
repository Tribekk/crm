<template>
  <div class="content pr-4">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle mr-2">
          График отпусков
        </h1>
      </div>
      <div class="text-right flex gap-2 justify-end">
        <yo-select
          v-model="month"
          :list="months"
          option-key="title"
          value-key="id"
        />
        <yo-select
          v-model="year"
          :list="years"
        />
        <yo-button
          v-if="!isEditable"
          label="Редактировать"
          @click="isEditable = true"
        />
        <yo-button
          v-else
          label="Режим просмотра"
          @click="isEditable = false"
        />
      </div>
    </div>
    <div class="mt-4 table-container" id="tableContainer">
      <table class="table">
        <thead>
          <tr>
            <th rowspan="3" class="row-1"></th>
            <th :colspan="daysCount" class="row-1">
              <b>{{ title }}</b>
            </th>
          </tr>
          <tr class="text-sm">
            <th v-for="day in days" class="row-2">
              {{ day }}
            </th>
          </tr>
          <tr class="text-sm">
            <th v-for="(day, i) in days" class="row-3">
              {{ i + 1 }}
            </th>
          </tr>
        </thead>
        <tbody>
        <template v-for="employee in employees">
          <tr class="text-sm">
            <td class="fixed"><b>{{ employee.department }}</b></td>
            <td :colspan="daysCount"></td>
          </tr>
          <tr class="text-sm" v-for="user in employee.users">
            <td class="nowrap fixed">{{ user.fio }}</td>
            <td
              v-for="(day, i) in days"
              @click="vacation(user.id, i + 1)"
              :class="getDayStyle(user.id, i + 1)"
              v-tooltip="getDayTooltip(user.id, i + 1)"
            >
            </td>
          </tr>
        </template>
        </tbody>
      </table>
    </div>
  </div>
</template>
<script>
import ViewStyle from "@app/components/_ui/ViewStyle/ViewStyle.vue";
import ApiUserService from "@/js/api/UserService";
import {MonthsEnum, WeekEnum} from "@/js/api/Enums/EnumList";
import ApiPersonnelService from "@/js/api/Personnel/PersonnelService";
import _ from "lodash";
import Vue from "vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import {getIntegerStorage} from "@app/util/helper";

export default {
  name: "Vacation",
  components: {YoSelect, ViewStyle},
  data() {
    return {
      isEditable: false,
      year: getIntegerStorage('personnel.vacation.year', this.moment(new Date()).year()),
      month: getIntegerStorage('personnel.vacation.month', this.moment(new Date()).month() + 1),
      employees: [],
      months: Object.values(MonthsEnum),
      years: [2025, 2026, 2027],
      productionCalendar: [],
      vacations: {},
      debounce: _.debounce(this.loadVacations, 1000, {trailing: true}),
    };
  },
  computed: {
    title() {
      return `${this.months[this.month - 1]} ${this.year}`;
    },
    days() {
      let day = this.moment(new Date(this.year, this.month - 1, 1));
      debugger
      let days = [];
      while ((day.month() + 1) === this.month) {
        days.push(WeekEnum.from(day.weekday() + 1).getShort());
        day.add(1, 'd');
      }
      return days;
    },
    daysCount() {
      return this.days.length;
    },
    holidays() {
      return this.productionCalendar.filter(day => day.type === 'FREE').map(day => day.date);
    },
    working() {
      return this.productionCalendar.filter(day => (day.type === 'SHORT' && day.type === 'WORKING'))
        .map(day => day.date);
    },
  },
  async mounted() {
    await this.loadEmployees();
    await this.loadProductionCalendar();
    await this.loadVacations();
    Vue.nextTick(() => this.setTableHeight())
  },
  methods: {
    async loadEmployees() {
      await ApiUserService.getGroupByDepartment().then(list => this.employees = list);
    },
    async loadProductionCalendar() {
      await ApiPersonnelService.getProductionCalendar(this.year).then(response => this.productionCalendar = response);
    },
    async loadVacations() {
      this.$loader.show();
      await ApiPersonnelService.getVacations(this.year, this.month)
        .then(response => this.vacations = { ...response });
      this.$loader.hide();
    },
    async vacation(userId, i) {
      if (!this.isEditable) return
      let type = this.checkDay(userId, i)
      if (type === 'holiday') {
        this.$toast.error('День является праздничным')
        return
      }
      if (type === 'weekend') {
        this.$toast.error('День является выходным')
        return
      }
      let day = this.moment(new Date(this.year, (this.month - 1), i)).format('YYYY-MM-DD')
      if (type === 'vacation') {
        await ApiPersonnelService.removeVacations(userId, day)
        const i = this.vacations[userId].indexOf(day)
        this.vacations[userId].splice(i, 1)
      } else {
        await ApiPersonnelService.addVacations(userId, day)
        if (!this.vacations[userId]) {
          this.vacations[userId] = [];
        }
        this.vacations[userId].push(day)
      }
      await this.debounce();
    },
    checkDay(userId, i) {
      let day = this.moment(new Date(this.year, (this.month - 1), i));
      let formatDay = day.format('YYYY-MM-DD');
      if (!!this.vacations[userId] && this.vacations[userId].includes(formatDay)) {
        return 'vacation'
      }
      if (this.holidays.includes(formatDay)) {
        return 'holiday';
      }
      if (this.working.includes(formatDay)) {
        return 'working';
      }
      if (day.day() === 6 || day.day() === 0) {
        return 'weekend';
      }
      return 'working'
    },
    getDayStyle(userId, i) {
      let type = this.checkDay(userId, i)
      if (type === 'holiday' || type === 'weekend') {
        return 'weekend';
      }
      if (type === 'vacation') {
        return this.isEditable ? 'editable vacation' : 'vacation';
      }
      return this.isEditable ? 'editable' : 'working'
    },
    getDayTooltip(userId, i) {
      let type = this.checkDay(userId, i)
      if (type === 'holiday') {
        let day = this.moment(new Date(this.year, (this.month - 1), i)).format('YYYY-MM-DD');
        return this.productionCalendar.find(a => a.date === day).title
      }
      if (type === 'weekend') {
        return 'Выходной день'
      }
      if (type === 'vacation') {
        return 'День отпуска'
      }
      return 'Рабочий день'
    },
    setTableHeight() {
      const table = document.getElementById("tableContainer");
      if (!table) return
      const screen = document.body.clientHeight;
      const offsetTop = document.getElementById("tableContainer").offsetTop
        + document.body.scrollTop + 16
      const height = screen - offsetTop;
      const currentHeight = document.getElementById("tableContainer").offsetHeight
      if (currentHeight > height) {
        document.getElementById("tableContainer").style.height = `${height}px`;
      }
    },
  },
  watch: {
    year() {
      localStorage.setItem('personnel.vacation.year', this.year);
      this.loadVacations();
    },
    month() {
      localStorage.setItem('personnel.vacation.month', this.month);
      this.loadVacations();
    },
  },
}
</script>

<style scoped lang="scss">
.table-container {
  overflow: auto;
  max-width: 100%;
  padding: 0 0 1px 0;

  .table {
    font-size: 80%;
    line-height: 1.3;
    border-collapse: collapse;

    th {
      position: sticky;
      position: -webkit-sticky;
      top: 0;
      z-index: 10;
      border: 1px solid;
      background: rgb(var(--color-gray-100));
      &.row-1 {
        top: 0;
      }
      &.row-2 {
        top: 18px;
      }
      &.row-3 {
        top: 40px;
      }
      &:after {
        content: "";
        display: block;
        left: 0;
        top: -1px;
        position: absolute;
        width: 100%;
        height: 1px;
        background: rgb(var(--color-gray-300));
      }
    }

    td {
      border: 1px solid;
      color: rgb(var(--color-gray-500));
      padding-left: 0.75rem;
      padding-right: 0.75rem;
      padding-top: 0.25rem;
      padding-bottom: 0.25rem;
      &.editable {
        background: rgb(var(--color-white));
        cursor: pointer;
        &.vacation {
          background: rgb(var(--color-success));
        }
      }
      &.weekend {
        background: rgb(var(--color-warning));
      }
      &.vacation {
        background: rgb(var(--color-success));
      }
      &.fixed {
        position: sticky;
        position: -webkit-sticky;
        left: 0;
        background: rgb(var(--color-gray-100));
      }
    }
  }
}
</style>
