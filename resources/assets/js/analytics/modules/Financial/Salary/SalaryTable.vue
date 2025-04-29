<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="fio"
          label="МОП"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="salary"
          label="З/п"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="advance"
          label="Аванс"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="advance"
          label="Дата выплаты"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="official_salary"
          label="Оф. з/п"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="balance"
          label="Остаток"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="paid"
          label="Выплачено"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="paid"
          label="Дата выплаты"
        />
      </tr>
      </thead>
      <tbody>
      <template v-for="(items, id) in data.items">
        <tr-interactive v-for="(item, i) in items" :trCustomClass="{'warning': item.type === 'FIXED'}">
          <td>{{ item.fio }}</td>
          <td>{{ item.salary | priceFilter }}</td>
          <td>
            <yo-currency-input
              v-if="$store.getters['user/hasPermission'](['personnel.salary.write'])"
              v-model="item.advance"
              customClass="form-control-sm"
              @change="salaryOnChange(id, i)"
            />
            <template v-else>
              {{ item.advance | priceFilter }}
            </template>
          </td>
          <td>
            <yo-date-picker
              v-if="$store.getters['user/hasPermission'](['personnel.salary.write'])"
              v-model="item.advance_paid_for"
              format="DD.MM.YYYY"
              placeholder="дд.мм.гггг"
              position="right"
              customClass="_md_small"
              @change="salaryOnChange(id, i)"
            />
            <template v-else>
              {{ item.advance_paid_for | dateFormat }}
            </template>
          </td>
          <td>
            <yo-currency-input
              v-if="$store.getters['user/hasPermission'](['personnel.salary.write'])"
              v-model="item.official_salary"
              customClass="form-control-sm"
              @change="salaryOnChange(id, i)"
            />
            <template v-else>
              {{ item.official_salary | priceFilter }}
            </template>
          </td>
          <td>
            {{ item.balance | priceFilter }}
          </td>
          <td>
            <yo-currency-input
              v-if="$store.getters['user/hasPermission'](['personnel.salary.write'])"
              v-model="item.paid"
              customClass="form-control-sm"
              @change="salaryOnChange(id, i)"
            />
            <template v-else>
              {{ item.paid | priceFilter }}
            </template>
          </td>
          <td>
            <yo-date-picker
              v-if="$store.getters['user/hasPermission'](['personnel.salary.write'])"
              v-model="item.paid_for"
              format="DD.MM.YYYY"
              placeholder="дд.мм.гггг"
              position="right"
              customClass="_md_small"
              @change="salaryOnChange(id, i)"
            />
            <template v-else>
              {{ item.paid_for | dateFormat }}
            </template>
          </td>
        </tr-interactive>
      </template>
      </tbody>
      <tfoot>
      <tr class="total-1 cursor-pointer font-bold">
        <td>ИТОГО</td>
        <td>{{ data.total.salary | priceFilter }}</td>
        <td>{{ data.total.advance | priceFilter }}</td>
        <td>-</td>
        <td>{{ data.total.official_salary | priceFilter }}</td>
        <td>{{ data.total.balance | priceFilter }}</td>
        <td>{{ data.total.paid | priceFilter }}</td>
        <td>-</td>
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
  name: "SalaryTable",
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
      loading: false
    }
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
    async salaryOnChange(userId, index) {
      if (this.loading) return
      this.loading = true
      let salary = await ApiPersonnelService.updateSalary(this.data.items[userId][index].id, this.data.items[userId][index])
      salary.fio = this.data.items[userId][index].fio

      let userItems = this.data.items[userId]
      userItems.splice(index, 1, salary)
      _.set(this.data.items, userId, userItems)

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
