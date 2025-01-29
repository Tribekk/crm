<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead>
      <tr>
        <td rowspan="3"></td>
        <td class="bg-second-0" colspan="6">Новые заявки</td>
        <td class="bg-third-2" colspan="10">Выданные</td>
      </tr>
      <tr>
        <td class="bg-second-1" colspan="2">Всего</td>
        <td class="bg-second-1" colspan="2">Создано роботом</td>
        <td class="bg-second-1" colspan="2">Создано менеджером</td>
        <td class="bg-third-1" colspan="3">Всего</td>
        <td class="bg-third-1" colspan="4">Первичная выдача</td>
        <td class="bg-third-1" colspan="3">Повторная выдача</td>
      </tr>
      <tr>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Сумма БГ + Сумма Кредита</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Сумма БГ + Сумма Кредита</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Сумма БГ + Сумма Кредита</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Сумма БГ + Сумма Кредита</td>
        <td class="bg-third-1">Сумма бюджета</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Конверсия</td>
        <td class="bg-third-1">Сумма БГ + Сумма Кредита</td>
        <td class="bg-third-1">Сумма бюджета</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Сумма БГ + Сумма Кредита</td>
        <td class="bg-third-1">Сумма бюджета</td>
      </tr>
      </thead>
      <tbody>
      <tr class="total-0 cursor-pointer">
        <td>ВСЕГО ПО КОМПАНИИ:</td>
        <!-- Всего -->
        <td>
          <router-link :to="getRouteLink()" class="text-underline text-black">
            {{ data.deals_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_exec_credit_sum | priceFilter }}</td>
        <!-- Создано роботом -->
        <td>
          <router-link :to="getRouteLink({source_channels: DealSourceChannel.ROBOT.id})"
                       class="text-underline text-black">
            {{ data.deals_robot_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_robot_exec_credit_sum | priceFilter }}</td>
        <!-- Создано менеджером -->
        <td>
          <router-link :to="getRouteLink({source_channels: DealSourceChannel.MANAGER.id})"
                       class="text-underline text-black">
            {{ data.deals_manager_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_manager_exec_credit_sum | priceFilter }}</td>
        <!-- Выданные -->
        <td>
          <router-link :to="getRouteLink({states: 'PAID'})" class="text-underline text-black">
            {{ data.deals_paid_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_paid_exec_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_paid_budget_company | priceFilter }}</td>
        <!-- Первичная выдача -->
        <td>
          <router-link
            :to="getRouteLink({states: 'PAID', client_types: `${DealClientType.NEW_CLIENT.id},${DealClientType.RETURNED_CLIENT.id}`})"
            class="text-underline text-black">
            {{ data.deals_paid_new_returned_client_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_paid_new_returned_client_conversion | priceFilter }}%</td>
        <td>{{ data.deals_paid_new_returned_client_exec_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_paid_new_returned_client_budget_company | priceFilter }}</td>
        <!-- Повторная выдача -->
        <td>
          <router-link :to="getRouteLink({states: 'PAID', client_types: DealClientType.PAYMENT_PERFORMED.id})"
                       class="text-underline text-black">
            {{ data.deals_paid_payment_performed_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_paid_payment_performed_exec_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_paid_payment_performed_budget_company | priceFilter }}</td>
      </tr>
      <template v-for="(department, i) in data.items">
        <tr :key="i" class="total-1 cursor-pointer">
          <td>
            <div class="flex items-center gap-2">
              <i v-if="isShow(department)" class="pi pi-minus-circle cursor-pointer no-print"
                 @click="hideDepartment(department)"/>
              <i v-else class="pi pi-plus-circle cursor-pointer no-print" @click="showDepartment(department)"/>
              {{ department.title ?? 'Не указан' }}
            </div>
          </td>
          <!-- Всего -->
          <td>
            <router-link :to="getRouteLink({departments: department.id})" class="text-underline text-black">
              {{ department.deals_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_exec_credit_sum | priceFilter }}</td>
          <!-- Создано роботом -->
          <td>
            <router-link :to="getRouteLink({departments: department.id, source_channels: DealSourceChannel.ROBOT.id})"
                         class="text-underline text-black">
              {{ department.deals_robot_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_robot_exec_credit_sum | priceFilter }}</td>
          <!-- Создано менеджером -->
          <td>
            <router-link :to="getRouteLink({departments: department.id, source_channels: DealSourceChannel.MANAGER.id})"
                         class="text-underline text-black">
              {{ department.deals_manager_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_manager_exec_credit_sum | priceFilter }}</td>
          <!-- Выданные -->
          <td>
            <router-link :to="getRouteLink({departments: department.id, states: 'PAID'})"
                         class="text-underline text-black">
              {{ department.deals_paid_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_paid_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_paid_budget_company | priceFilter }}</td>
          <!-- Первичная выдача -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, states: 'PAID', client_types: `${DealClientType.NEW_CLIENT.id},${DealClientType.RETURNED_CLIENT.id}`})"
              class="text-underline text-black">
              {{ department.deals_paid_new_returned_client_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_paid_new_returned_client_conversion | priceFilter }}%</td>
          <td>{{ department.deals_paid_new_returned_client_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_paid_new_returned_client_budget_company | priceFilter }}</td>
          <!-- Повторная выдача -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, states: 'PAID', client_types: DealClientType.PAYMENT_PERFORMED.id})"
              class="text-underline text-black">
              {{ department.deals_paid_payment_performed_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_paid_payment_performed_exec_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_paid_payment_performed_budget_company | priceFilter }}</td>
        </tr>
        <tr
          v-for="(manager, j) in department.items"
          v-show="isShow(department)"
          :class="{'even': (j % 2 === 0)}"
          class="interactive"
        >
          <td>{{ manager.title ?? 'Не указан' }}</td>
          <!-- Всего -->
          <td>
            <router-link :to="getRouteLink({managers: manager.id, departments: department.id})"
                         class="text-underline text-black">
              {{ manager.deals_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_exec_credit_sum | priceFilter }}</td>
          <!-- Создано роботом -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id,source_channels: DealSourceChannel.ROBOT.id})"
              class="text-underline text-black">
              {{ manager.deals_robot_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_robot_exec_credit_sum | priceFilter }}</td>
          <!-- Создано менеджером -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id,source_channels: DealSourceChannel.MANAGER.id})"
              class="text-underline text-black">
              {{ manager.deals_manager_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_manager_exec_credit_sum | priceFilter }}</td>
          <!-- Выданные -->
          <td>
            <router-link :to="getRouteLink({managers: manager.id, departments: department.id,states: 'PAID'})"
                         class="text-underline text-black">
              {{ manager.deals_paid_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_paid_exec_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_paid_budget_company | priceFilter }}</td>
          <!-- Первичная выдача -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id,states: 'PAID', client_types: `${DealClientType.NEW_CLIENT.id},${DealClientType.RETURNED_CLIENT.id}`})"
              class="text-underline text-black">
              {{ manager.deals_paid_new_returned_client_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_paid_new_returned_client_conversion | priceFilter }}%</td>
          <td>{{ manager.deals_paid_new_returned_client_exec_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_paid_new_returned_client_budget_company | priceFilter }}</td>
          <!-- Повторная выдача -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id,states: 'PAID', client_types: DealClientType.PAYMENT_PERFORMED.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_paid_payment_performed_count | numberFilter }}
            </router-link>
          </td>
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
        query: {
          ...query,
          from: this.from,
          to: this.to,
          source_types: 'ENTRY'
        }
      };
    },
  },
}
</script>

<style lang="scss" scoped>
@media print {
  @page {
    size: landscape
  }
}
</style>
