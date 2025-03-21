<template>
  <div class="content pr-4">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle mr-2">
          Табель учёта рабочего времени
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
        <template v-if="$store.getters['user/hasPermission']('personnel.timesheet.write')">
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
              @contextmenu.prevent.stop="(event) => showMenu(event, user.id, i + 1)"
              @click.prevent.stop="(event) => showMenu(event, user.id, i + 1)"
              :class="getDayStyle(user.id, i + 1)"
              v-tooltip="getDayTooltip(user.id, i + 1)"
            >
              {{ getDayTitle(user.id, i + 1) }}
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
import {MonthsEnum, ProductionCalendarType, TimeSheetType, WeekEnum} from "@/js/api/Enums/EnumList";
import ApiPersonnelService from "@/js/api/Personnel/PersonnelService";
import _ from "lodash";
import Vue from "vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import {getIntegerStorage} from "@app/util/helper";
import ContextMenu from "@app/components/_ui/ContextMenu";
import PromptModal from "@app/components/_ui/Modals/PromptModal";
import ApiListService from "@/js/api/List/ListService";
import ApiPositionService from "@/js/api/Directories/PositionService";

export default {
  name: "TimeSheet",
  components: {YoSelect, ViewStyle},
  data() {
    return {
      isEditable: false,
      year: getIntegerStorage('personnel.timesheet.year', this.moment(new Date()).year()),
      month: getIntegerStorage('personnel.timesheet.month', this.moment(new Date()).month() + 1),
      department: null,
      departments: [],
      position: null,
      positions: [],
      employees: [],
      months: Object.values(MonthsEnum),
      years: [2025, 2026, 2027],
      productionCalendar: [],
      types: [],
      timesheet: {},
      debounce: _.debounce(this.loadTimeSheet, 1000, {trailing: true}),
    };
  },
  computed: {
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
      return this.productionCalendar.filter(day => (day.type === 'SHORT' && day.type === 'WORKING')).map(day => day.date);
    },
    filteredEmployees() {
      if (!this.department && !this.position) return this.employees
      return this.employees
      .map(department => {
        return {
          department: department.department,
          users: department.users.filter(user => !this.position || user.position_id === this.position)
        }
      })
      .filter(item => item.users.length !== 0 && (!this.department || item.department === this.department))
    },
  },
  created() {
    window.addEventListener("resize", this.setTableHeight);
  },
  destroyed() {
    window.onresize = null
  },
  async mounted() {
    this.loadLists();
    await this.loadEmployees();
    await this.loadPositions();
    await this.loadProductionCalendar();
    await this.loadTimeSheet();
    Vue.nextTick(() => this.setTableHeight())
  },
  methods: {
    loadLists() {
      ApiListService.timeSheetType().then(list => this.types = list)
    },
    async loadEmployees() {
      await ApiUserService.getGroupByDepartment().then(list => this.employees = list);
      this.departments = this.employees.map(item => {
        return {title: item.department, id: item.department}
      });
      this.departments.push({title: 'Все', id: null})
    },
    async loadPositions() {
      const response = await ApiPositionService.getPositions();
      this.positions = response.map(item => {
        return { title: item.title, id: item.id }
      })
      this.positions.push({ title: 'Все должности', id: null })
    },
    async loadProductionCalendar() {
      await ApiPersonnelService.getProductionCalendar(this.year).then(response => this.productionCalendar = response);
    },
    async loadTimeSheet() {
      this.$loader.show();
      await ApiPersonnelService.getTimesheet(this.year, this.month).then(response => this.timesheet = {...response});
      this.$loader.hide();
    },
    showMenu(event, userId, i) {
      if (!this.isEditable) return
      if (this.checkDay(userId, i) === TimeSheetType.VACATION.id) return
      const actions = Object.values(TimeSheetType)
        .filter(type => type.id !== TimeSheetType.VACATION.id)
        .map(type => {
          return {label: type.title, handle: () => this.update(userId, i, type.id)}
        });
      actions.push({label: 'Часы', handle: () => this.updateWithHours(userId, i)})
      ContextMenu.show(event, actions);
    },
    async update(userId, i, type) {
      if (!this.isEditable) return
      let day = this.moment(new Date(this.year, (this.month - 1), i)).format('YYYY-MM-DD')
      await ApiPersonnelService.updateTimesheet(userId, day, type)
      await this.debounce()
    },
    async updateWithHours(userId, i) {
      if (!this.isEditable) return
      return PromptModal.show({
        title: 'Отработано часов',
        message: 'Укажите количество отработанных часов',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        type: 'numeric',
        declineHandler: () => PromptModal.hide(),
        confirmHandler: async (hours) => {
          let day = this.moment(new Date(this.year, (this.month - 1), i)).format('YYYY-MM-DD')
          await ApiPersonnelService.updateTimesheet(userId, day, TimeSheetType.WORKING.id, hours)
          await this.debounce()
          PromptModal.hide();
        },
        clickOutside: true,
      });
    },
    checkDay(userId, i) {
      let day = this.moment(new Date(this.year, (this.month - 1), i));
      let formatDay = day.format('YYYY-MM-DD');
      if (!!this.timesheet[userId] && !!this.timesheet[userId][formatDay]) {
        return this.timesheet[userId][formatDay].type
      }
      if (this.holidays.includes(formatDay)) {
        return ProductionCalendarType.FREE.id;
      }
      if (this.working.includes(formatDay)) {
        return ProductionCalendarType.WORKING.id;
      }
      if (day.day() === 6 || day.day() === 0) {
        return ProductionCalendarType.FREE.id;
      }
      return ProductionCalendarType.WORKING.id;
    },
    getDayStyle(userId, i) {
      let style = {editable: this.isEditable}
      style[this.checkDay(userId, i).toLowerCase()] = true
      return style
    },
    getDayTitle(userId, i) {
      let day = this.moment(new Date(this.year, (this.month - 1), i))
      let formatDay = day.format('YYYY-MM-DD')
      const type = this.checkDay(userId, i)
      if (day > this.moment(new Date()) && type === TimeSheetType.WORKING.id) {
        return ''
      }
      if (
        !!this.timesheet[userId]
        && !!this.timesheet[userId][formatDay]
        && !!this.timesheet[userId][formatDay].hours
      ) {
        return this.timesheet[userId][formatDay].hours
      }
      return TimeSheetType.isValid(type)
        ? TimeSheetType.from(type).shortTitle
        : ''
    },
    getDayTooltip(userId, i) {
      const type = this.checkDay(userId, i)
      return TimeSheetType.isValid(type)
        ? TimeSheetType.from(type).title
        : ProductionCalendarType.from(type).title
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
      localStorage.setItem('personnel.timesheet.year', this.year);
      this.loadTimeSheet();
    },
    month() {
      localStorage.setItem('personnel.timesheet.month', this.month);
      this.loadTimeSheet();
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
        background: rgb(var(--color-white));
      }

      &.free {
        background: rgb(var(--color-warning));
        &.editable {
          background: rgba(255, 168, 58, .1);
        }
      }

      &.vacation {
        background: rgb(var(--color-success));
        color: white;
        &.editable {
          cursor: not-allowed;
          opacity: .2;
        }
      }

      &.fixed {
        position: sticky;
        position: -webkit-sticky;
        left: 0;
        background: rgb(var(--color-gray-100));
        z-index: 10;
      }
    }
  }
}
</style>
