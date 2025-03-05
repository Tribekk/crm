<template>
  <div class="content">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle mr-2">
          График отпусков
        </h1>
      </div>
    </div>
    <div class="mt-4">
      <table class="table">
        <thead>
          <tr>
            <th rowspan="3"></th>
            <th :colspan="daysCount">
              {{ title }}
            </th>
          </tr>
          <tr>
            <th v-for="day in days">
              {{ day }}
            </th>
          </tr>
          <tr>
            <th v-for="(day, i) in days">
              {{ i + 1 }}
            </th>
          </tr>
        </thead>
        <tbody>
        <template v-for="employee in employees">
          <tr class="text-sm">
            <td :colspan="daysCount + 1"><b>{{ employee.department }}</b></td>
          </tr>
          <tr class="text-sm" v-for="user in employee.users">
            <td class="nowrap">{{ user.fio }}</td>
            <td v-for="(day, i) in days" :class="getDayStyle(i + 1)" v-tooltip="getDayTooltip(i + 1)">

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

export default {
  name: "Vacation",
  components: {ViewStyle},
  data() {
    return {
      year: this.moment(new Date()).year(),
      month: this.moment(new Date()).month(),
      employees: [],
      months: Object.values(MonthsEnum),
      productionCalendar: [],
    };
  },
  computed: {
    title() {
      return `${this.months[this.month]} ${this.year}`;
    },
    days() {
      let day = this.moment(new Date(this.year, this.month, 1));
      let days = [];
      while (day.month() === this.month) {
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
  },
  mounted() {
    this.loadEmployees();
    this.loadProductionCalendar();
  },
  methods: {
    loadEmployees() {
      ApiUserService.getGroupByDepartment().then(list => this.employees = list);
    },
    loadProductionCalendar() {
      ApiPersonnelService.getProductionCalendar(this.year).then(response => this.productionCalendar = response);
    },
    getDayStyle(i) {
      let day = this.moment(new Date(this.year, this.month, i));
      if (this.holidays.includes(day.format('YYYY-MM-DD'))) {
        return 'weekend';
      }
      if (day.day() === 6 || day.day() === 0) {
        return 'weekend';
      }
      return 'working'
    },
    getDayTooltip(i) {
      let day = this.moment(new Date(this.year, this.month, i))
      if (this.holidays.includes(day.format('YYYY-MM-DD'))) {
        return this.productionCalendar.find(a => a.date === day.format('YYYY-MM-DD')).title
      }
      if (day.day() === 6 || day.day() === 0) {
        return 'Выходной день'
      }
      return 'Рабочий день'
    },
  },
}
</script>

<style scoped lang="scss">
.table {
  border-collapse: collapse;
}
.table th {
  border: 1px solid;
}
.table td {
  border: 1px solid;
  color: rgb(var(--color-gray-500));
  padding-left: 0.75rem;
  padding-right: 0.75rem;
  padding-top: 0.25rem;
  padding-bottom: 0.25rem;
  &.working {
    background: rgb(var(--color-white));
  }
  &.weekend {
    background: rgb(var(--color-warning));
  }
}
</style>
