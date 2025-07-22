<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
<thead>
  <tr>
    <th rowspan="3"></th>
    <th class="color-orange-50" colspan="3">Создано</th>
    <th class="color-green-50" colspan="3">Выдано</th>
    <th class="color-green-50" colspan="3">Конверсия</th>
    <th class="color-green-50" rowspan="2">Бюджет</th>
  </tr>
  <tr>
    <th class="color-orange-20">Кол-во</th>
    <th class="color-orange-20">Сумма БГ</th>
    <th class="color-green-20">Предварительный бюджет</th>
    <th class="color-orange-20">Кол-во</th>
    <th class="color-orange-20">Сумма БГ</th>
    <th class="color-green-20">Предварительный бюджет</th>
    <th class="color-orange-20">Кол-во</th>
    <th class="color-orange-20">Сумма БГ</th>
    <th class="color-green-20">Предварительный бюджет</th>
  </tr>
</thead>
      <tbody>
      <tr class="bg-green-row cursor-pointer">
        <td>ВСЕГО ПО КОМПАНИИ:</td>
        <td>
          <a target="_blank" :href="link()" class="text-underline text-black">
            {{ data.deals_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_preliminary_budget | priceFilter }}</td>
        <td>
          <a target="_blank" :href="link({states: 'PAID'})" class="text-underline text-black">
            {{ data.paid_deals_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.paid_deals_exec_sum | priceFilter }}</td>
        <td>{{ data.paid_deals_preliminary_budget | priceFilter }}</td>
        <td>{{ data.conversion_count | numberFilter }}%</td>
        <td>{{ data.conversion_exec_sum | priceFilter }}%</td>
        <td>{{ data.conversion_preliminary_budget | priceFilter }}%</td>
        <td></td>
      </tr>
      <template v-for="(department, i) in data.items">
         <tr :key="i" :class="['cursor-pointer', i % 2 === 0 ? 'bg-orange-row' : 'bg-blue-row']">
          <td>
            <div class="flex items-center gap-2">
              <i v-if="isShow(department)" class="pi pi-minus-circle cursor-pointer no-print"
                 @click="hideDepartment(department)"/>
              <i v-else class="pi pi-plus-circle cursor-pointer no-print" @click="showDepartment(department)"/>
              {{ department.title ?? 'Не указан' }}
            </div>
          </td>
          <td>
            <a target="_blank" :href="link({departments: department.id})" class="text-underline text-black">
              {{ department.deals_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_preliminary_budget | priceFilter }}</td>
          <td>
            <a target="_blank" :href="link({departments: department.id, states: 'PAID'})" class="text-underline text-black">
              {{ department.paid_deals_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.paid_deals_exec_sum | priceFilter }}</td>
          <td>{{ department.paid_deals_preliminary_budget | priceFilter }}</td>
          <td>{{ department.conversion_count | numberFilter }}%</td>
          <td>{{ department.conversion_exec_sum | priceFilter }}%</td>
          <td>{{ department.conversion_preliminary_budget | priceFilter }}%</td>
          <td></td>
        </tr>
        <tr
          v-for="(manager, j) in department.items"
          v-show="isShow(department)"
          :class="{ 'bg-orange-row-1': j % 2 === 0, 'bg-blue-row-1': j % 2 !== 0 }"
          class="interactive"
        >
          <td>{{ manager.title ?? 'Не указан' }}</td>
          <td>
            <a target="_blank" :href="link({managers: manager.id, departments: department.id})"
               class="text-underline text-black">
              {{ manager.deals_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_preliminary_budget | priceFilter }}</td>
          <td>
            <a target="_blank" :href="link({managers: manager.id, departments: department.id, states: 'PAID'})"
               class="text-underline text-black">
              {{ manager.paid_deals_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.paid_deals_exec_sum | priceFilter }}</td>
          <td>{{ manager.paid_deals_preliminary_budget | priceFilter }}</td>
          <td>{{ manager.conversion_count | priceFilter }}%</td>
          <td>{{ manager.conversion_exec_sum | priceFilter }}%</td>
          <td>{{ manager.conversion_preliminary_budget | priceFilter }}%</td>
          <td></td>
        </tr>
      </template>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter} from "@/js/api/filters/filters";
import {DealClientType, DealSourceChannel} from "@app/modules/CRM/Enum/EnumList";
import qs from "qs";

export default {
  name: "ConversionOfSourceTable",
  computed: {
    DealClientType() {
      return DealClientType
    },
    DealSourceChannel() {
      return DealSourceChannel
    }
  },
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
    platformTypes: {
      type: Array,
      required: true
    },
  },
  filters: {
    priceFilter,
    numberFilter,
  },
  data() {
    return {
      show: [],
    };
  },
  methods: {
    isShow(department) {
      return this.show.includes(department.title);
    },
    showDepartment(department) {
      if (this.isShow(department)) {
        return;
      }
      this.show.push(department.title);
    },
    hideDepartment(department) {
      if (!this.isShow(department)) {
        return;
      }
      const i = this.show.indexOf(department.title);
      this.show.splice(i, 1);
    },
    link(query = {}) {
      return '/app/crm-deals?' + qs.stringify({
        ...query,
        createdAt: `${this.from};${this.to}`,
        agentsPlatformTypes: this.platformTypes.join(','),
      });
    },
  },
}
</script>
