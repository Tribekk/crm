<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr>
        <th rowspan="2">Дата</th>
        <th rowspan="2">План/факт</th>
        <th :colspan="leaderCount">РОП</th>
        <th rowspan="2">Итого</th>
      </tr>
      <tr>
        <th v-for="leader in data.total.items" class="row-2">{{ leader.fio }}</th>
      </tr>
      </thead>
      <tbody>
        <template v-for="(period) in data.items">
          <tr>
            <td rowspan="3">{{ period.from | dateFormat }} - {{ period.to | dateFormat }}</td>
            <td>план</td>
            <td v-for="leader in data.total.items">
              <input
                type="number"
                v-model="period.items[leader.department_id].income_plan"
                class="form-control-sm"
                @input="debounce(period.items[leader.department_id].id, period.items[leader.department_id].income_plan)"
              />
            </td>
            <td>{{ period.total.income_plan | priceFilter }}</td>
          </tr>
          <tr>
            <td>факт</td>
            <td v-for="leader in data.total.items">
              {{ period.items[leader.department_id].income | priceFilter }}
            </td>
            <td>{{ period.total.income  | priceFilter }}</td>
          </tr>
          <tr>
            <td>отклонение</td>
            <td v-for="leader in data.total.items">
              <span v-if="!!period.items[leader.department_id].deviation">
                {{ period.items[leader.department_id].deviation | priceFilter }}%
              </span>
            </td>
            <td>
              <span v-if="!!period.total.deviation">
                {{ period.total.deviation | priceFilter }}%
              </span>
            </td>
          </tr>
        </template>
      </tbody>
      <tfoot>
      <tr>
        <td rowspan="3">МЕСЯЦ</td>
        <td>план</td>
        <td v-for="leader in data.total.items">
          {{ leader.income_plan | priceFilter }}
        </td>
        <td>{{ data.total.total.income_plan | priceFilter}}</td>
      </tr>
      <tr>
        <td>факт</td>
        <td v-for="leader in data.total.items">
          {{ leader.income | priceFilter }}
        </td>
        <td>{{ data.total.total.income | priceFilter}}</td>
      </tr>
      <tr>
        <td>отклонение</td>
        <td v-for="leader in data.total.items">
          <span v-if="!!leader.deviation">
            {{ leader.deviation | priceFilter }}%
          </span>
        </td>
        <td>
          <span v-if="!!data.total.total.deviation">
            {{ data.total.total.deviation | priceFilter}}%
          </span>
        </td>
      </tr>
      </tfoot>
    </table>
  </div>
</template>

<script>
import {priceFilter, dateFormat} from "@/js/api/filters/filters";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import ApiPersonnelService from "@/js/api/Personnel/PersonnelService";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";
import _ from "lodash";

export default {
  name: "DepartmentIncomeTable",
  components: {TrInteractive, YoDatePicker, ThSort},
  props: {
    data: {
      type: Object,
      required: true
    },
    from: {
      type: String,
      required: true
    },
    to: {
      type: String,
      required: true
    },
    sort: {
      type: Object,
      required: true
    },
  },
  filters: {
    priceFilter,
    dateFormat
  },
  data() {
    return {
      loading: false,
      debounce: _.debounce(this.incomePlanOnChange, 300, {trailing: true}),
    }
  },
  computed: {
    leaderCount() {
      return Object.values(this.data.total.items).length;
    },
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
    async incomePlanOnChange(id, value) {
      if (this.loading) return
      this.loading = true
      await ApiPersonnelService.updateDepartmentIncomePlan(id, {
        'income_plan': value
      })
      this.loading = false
      this.$emit('update')
    },
  }
}
</script>

<style lang="scss" scoped>
@media print {
  @page {
    size: landscape
  }
}
</style>
