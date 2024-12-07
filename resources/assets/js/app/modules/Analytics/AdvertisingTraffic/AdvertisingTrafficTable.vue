<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead>
      <tr>
        <td rowspan="3"></td>
        <td colspan="6" class="color-orange-50">Новые заявки</td>
        <td colspan="10" class="color-green-50">Выданные</td>
      </tr>
      <tr>
        <td colspan="2" class="color-orange-20">Всего</td>
        <td colspan="2" class="color-orange-20">Создано роботом</td>
        <td colspan="2" class="color-orange-20">Создано менеджером</td>
        <td colspan="3" class="color-green-20">Всего</td>
        <td colspan="4" class="color-green-20">Первичная выдача</td>
        <td colspan="3" class="color-green-20">Повторная выдача</td>
      </tr>
      <tr>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Сумма БГ + Сумма Кредита</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Сумма БГ + Сумма Кредита</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Сумма БГ + Сумма Кредита</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Сумма БГ + Сумма Кредита</td>
        <td class="color-green-20">Сумма бюджета</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Конверсия</td>
        <td class="color-green-20">Сумма БГ + Сумма Кредита</td>
        <td class="color-green-20">Сумма бюджета</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Сумма БГ + Сумма Кредита</td>
        <td class="color-green-20">Сумма бюджета</td>
      </tr>
      </thead>
      <tbody>
      <tr class="bg-primary cursor-pointer">
        <td>ВСЕГО ПО КОМПАНИИ:</td>
        <!-- Всего -->
        <td>
          <router-link :to="getRouteLink()" class="text-white text-underline">
            {{ data.deals_count | numberFilter }}
          </router-link></td>
        <td>{{ data.deals_exec_credit_sum | priceFilter }}</td>
        <!-- Создано роботом -->
        <td>
          <router-link :to="getRouteLink({source_channels: DealSourceChannel.ROBOT.id})" class="text-white text-underline">
            {{ data.deals_robot_count | numberFilter }}
          </router-link></td>
        <td>{{ data.deals_robot_exec_credit_sum | priceFilter }}</td>
        <!-- Создано менеджером -->
        <td>
          <router-link :to="getRouteLink({source_channels: DealSourceChannel.MANAGER.id})" class="text-white text-underline">
            {{ data.deals_manager_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_manager_exec_credit_sum | priceFilter }}</td>
        <!-- Выданные -->
        <td>
          <router-link :to="getRouteLink({states: 'PAID'})" class="text-white text-underline">
            {{ data.deals_paid_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_paid_exec_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_paid_budget_company | priceFilter }}</td>
        <!-- Первичная выдача -->
        <td>
          <router-link :to="getRouteLink({states: 'PAID', client_types: `${DealClientType.NEW_CLIENT.id},${DealClientType.RETURNED_CLIENT.id}`})" class="text-white text-underline">
            {{ data.deals_paid_new_returned_client_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_paid_new_returned_client_conversion | priceFilter }}%</td>
        <td>{{ data.deals_paid_new_returned_client_exec_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_paid_new_returned_client_budget_company | priceFilter }}</td>
        <!-- Повторная выдача -->
        <td>
          <router-link :to="getRouteLink({states: 'PAID', client_types: DealClientType.PAYMENT_PERFORMED.id})" class="text-white text-underline">
            {{ data.deals_paid_payment_performed_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_paid_payment_performed_exec_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_paid_payment_performed_budget_company | priceFilter }}</td>
      </tr>
      <template v-for="(department, i) in data.items">
        <tr :key="i" class="bg-primary-80 cursor-pointer">
          <td>
            <div class="flex items-center gap-2">
              <i class="pi pi-minus-circle cursor-pointer no-print" v-if="isShow(department)"
                 @click="hideDepartment(department)"/>
              <i class="pi pi-plus-circle cursor-pointer no-print" v-else @click="showDepartment(department)"/>
              {{ department.title ?? 'Не указан' }}
            </div>
          </td>
          <td>{{ department.deals_count | numberFilter }}</td>
          <td>{{ department.deals_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_robot_count | numberFilter }}</td>
          <td>{{ department.deals_robot_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_manager_count | numberFilter }}</td>
          <td>{{ department.deals_manager_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_paid_count | numberFilter }}</td>
          <td>{{ department.deals_paid_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_paid_budget_company | priceFilter }}</td>
          <td>{{ department.deals_paid_new_returned_client_count | numberFilter }}</td>
          <td>{{ department.deals_paid_new_returned_client_conversion | priceFilter }}%</td>
          <td>{{ department.deals_paid_new_returned_client_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_paid_new_returned_client_budget_company | priceFilter }}</td>
          <td>{{ department.deals_paid_payment_performed_count | numberFilter }}</td>
          <td>{{ department.deals_paid_payment_performed_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_paid_payment_performed_budget_company | priceFilter }}</td>
        </tr>
        <tr
          v-for="(manager, j) in department.items"
          v-show="isShow(department)"
          class="interactive"
          :class="{'even': (j % 2 === 0)}"
        >
          <td>{{ manager.title ?? 'Не указан' }}</td>
          <td>{{ manager.deals_count | numberFilter }}</td>
          <td>{{ manager.deals_exec_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_robot_count | numberFilter }}</td>
          <td>{{ manager.deals_robot_exec_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_manager_count | numberFilter }}</td>
          <td>{{ manager.deals_manager_exec_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_paid_count | numberFilter }}</td>
          <td>{{ manager.deals_paid_exec_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_paid_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_paid_new_returned_client_count | numberFilter }}</td>
          <td>{{ manager.deals_paid_new_returned_client_conversion | priceFilter }}%</td>
          <td>{{ manager.deals_paid_new_returned_client_exec_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_paid_new_returned_client_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_paid_payment_performed_count | numberFilter }}</td>
          <td>{{ manager.deals_paid_payment_performed_exec_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_paid_payment_performed_budget_company | priceFilter }}</td>
        </tr>
      </template>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter} from "@app/util/filters";
import {DealClientType, DealSourceChannel} from "@app/modules/CRM/Enum/EnumList";

export default {
  name: "AdvertisingTrafficTable",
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
    getRouteLink(query = {}) {
      return {
        name: 'crm-deals',
        query: { ...query,
          from: this.from,
          to: this.to,
          source_types: ['ENTRY']
        }
      };
    },
  },
}
</script>
