<template>
  <div class="content pr-4">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle mr-2">
          График отпусков
        </h1>
      </div>
    </div>
    <div class="flex justify-space-between mt-2">
      <div class="text-right flex gap-2 justify-end">
        <yo-select
          v-model="department"
          :list="departments"
          option-key="title"
          value-key="id"
        />
        <yo-select
          v-model="position"
          :list="positions"
          option-key="title"
          value-key="id"
        />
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
        <template v-if="$store.getters['user/hasPermission']('personnel.vacations.write')">
          <button
            class="btn btn-sm"
            v-if="!isEditable"
            @click="isEditable = true"
          >
            Редактировать
          </button>
          <button
            class="btn btn-sm"
            v-else
            @click="isEditable = false"
          >
            Режим просмотра
          </button>
        </template>
      </div>
    </div>
    <div class="mt-4 table-container" id="tableContainer">
      <table class="table">
        <thead>
          <tr>
            <th rowspan="3" class="row-1"></th>
            <th :colspan="daysCount" class="row-1">
              <div class="py-2"><b>{{ title }}</b></div>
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
        <template v-for="employee in filteredEmployees">
          <tr class="text-sm">
            <td class="fixed"><b>{{ employee.department }}</b></td>
            <td :colspan="daysCount"></td>
          </tr>
          <tr class="text-sm" v-for="user in employee.users">
            <td class="nowrap fixed">{{ user.fio }} ({{ user.position_title }})</td>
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
import {integerStorage, remember} from "@/js/api/utils/storage";
import ApiPositionService from "@/js/api/Directories/PositionService";
import {mapGetters} from "vuex";

export default {
  name: "Vacation",
  components: {YoSelect, ViewStyle},
  data() {
    return {
      isEditable: false,
      year: integerStorage('personnel.vacation.year', this.moment(new Date()).year()),
      month: integerStorage('personnel.vacation.month', this.moment(new Date()).month() + 1),
      department: null,
      departments: [],
      position: null,
      positions: [],
      months: Object.values(MonthsEnum),
      years: [2025, 2026, 2027],
      productionCalendar: [],
      vacations: {},
      debounce: _.debounce(this.loadVacations, 1000, {trailing: true}),
    };
  },
  computed: {
    ...mapGetters({
      userGroupByDepartment: 'list/userGroupByDepartment',
    }),
    title() {
      return `${this.months[this.month - 1]} ${this.year}`;
    },
    days() {
      let day = this.moment(new Date(this.year, this.month - 1, 1));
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
    filteredEmployees() {
      if (!this.department && !this.position) return this.userGroupByDepartment
      return this.userGroupByDepartment.map(department => {
        return {
          department: department.department,
          users: department.users.filter(user => !this.position || user.position_id === this.position)
        }
      }).filter(item => item.users.length !== 0 && (!this.department || item.department === this.department))
    },
  },
  created() {
    window.addEventListener("resize", this.setTableHeight);
  },
  destroyed() {
    window.onresize = null
  },
  async mounted() {
    this.loadEmployees();
    await this.loadPositions();
    await this.loadProductionCalendar();
    await this.loadVacations();
    Vue.nextTick(() => this.setTableHeight())
  },
  methods: {
    loadEmployees() {
      this.departments = this.userGroupByDepartment.map(item => {
          return { title: item.department, id: item.department }
      });
      this.departments.push({ title: 'Все отделы', id: null })
    },
    async loadPositions() {
      await this.$store.dispatch('list/loadPositions')
      this.positions = this.$store.getters['list/positions'].map(item => {
        return { title: item.title, id: item.id }
      })
      this.positions.push({ title: 'Все должности', id: null })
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
      let day = this.moment(new Date(this.year, (this.month - 1), i)).format('YYYY-MM-DD')
      if (this.checkDay(userId, i) === 'vacation') {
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
      return  {
        editable: this.isEditable,
        weekend: type === 'holiday' || type === 'weekend',
        vacation: type === 'vacation',
        working: type === 'working',
      }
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
      table.style.height = '100%'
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
      remember('personnel.vacation.year', this.year);
      this.loadVacations();
    },
    month() {
      remember('personnel.vacation.month', this.month);
      this.loadVacations();
    },
  },
}
</script>

<style scoped lang="scss">
@import "@/scss/redesign/variables";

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
      z-index: 50;
      border: 1px solid;
      background: rgb(var(--color-gray-100));
      padding: 0 0.5rem;
      &.row-1 {
        top: 0;
        border: 1px solid;
      }
      &.row-2 {
        top: 31.19px;
        border: 1px solid;
      }
      &.row-3 {
        top: 51.19px;
        border: 1px solid;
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
      position: relative;
      &.editable {
        cursor: pointer;
      }
      &.working {
        &.editable {
          background: rgb(var(--color-white));
        }
      }
      &.weekend {
        background: rgb(var(--color-blue-300));
      }
      &.vacation {
        background: $green-soft;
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
