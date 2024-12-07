<template>
  <div class="table-analytics-container mt-4">
    <table class="table table-analytics">
      <thead>
      <tr>
        <td rowspan="3"></td>
        <td colspan="4" class="color-orange-50">Все заявки</td>
        <td colspan="4" class="color-green-50">Была оплата</td>
        <td colspan="4" class="color-orange-50">Вернувшийся</td>
        <td colspan="4" class="color-green-50">Новые клиенты</td>
        <td colspan="10" class="color-orange-50">Продукты</td>
        <td colspan="12" class="color-green-50">Источник</td>
        <td colspan="10" class="color-orange-50">Диапазон продукта</td>
      </tr>
      <tr>
        <td rowspan="2" class="color-orange-20">Кол-во</td>
        <td rowspan="2" class="color-orange-20">Сумма БГ</td>
        <td rowspan="2" class="color-orange-20">Сумма кредита</td>
        <td rowspan="2" class="color-orange-20">Бюджет</td>
        <td rowspan="2" class="color-green-20">Кол-во</td>
        <td rowspan="2" class="color-green-20">Сумма БГ</td>
        <td rowspan="2" class="color-green-20">Сумма кредита</td>
        <td rowspan="2" class="color-green-20">Бюджет</td>
        <td rowspan="2" class="color-orange-20">Кол-во</td>
        <td rowspan="2" class="color-orange-20">Сумма БГ</td>
        <td rowspan="2" class="color-orange-20">Сумма кредита</td>
        <td rowspan="2" class="color-orange-20">Бюджет</td>
        <td rowspan="2" class="color-green-20">Кол-во</td>
        <td rowspan="2" class="color-green-20">Сумма БГ</td>
        <td rowspan="2" class="color-green-20">Сумма кредита</td>
        <td rowspan="2" class="color-green-20">Бюджет</td>
        <td colspan="2" class="color-orange-20">44 ФЗ / 615 ФЗ</td>
        <td colspan="2" class="color-orange-20">223 ФЗ</td>
        <td colspan="2" class="color-orange-20">КБГ</td>
        <td colspan="2" class="color-orange-20">Кредит</td>
        <td colspan="2" class="color-orange-20">ТЗ</td>
        <td colspan="2" class="color-green-20">Агенты</td>
        <td colspan="2" class="color-green-20">Рекомендация</td>
        <td colspan="2" class="color-green-20">Холодный обзвон</td>
        <td colspan="2" class="color-green-20">Прямой</td>
        <td colspan="2" class="color-green-20">Вход</td>
        <td colspan="2" class="color-green-20">ТС</td>
        <td colspan="2" class="color-orange-20">до 1 млн. руб</td>
        <td colspan="2" class="color-orange-20">от 1 до 10 млн. руб</td>
        <td colspan="2" class="color-orange-20">от 10 до 30 млн. руб</td>
        <td colspan="2" class="color-orange-20">от 30 до 50 млн. руб</td>
        <td colspan="2" class="color-orange-20">более 50 млн. руб</td>
      </tr>
      <tr>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Бюджет</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Бюджет</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Бюджет</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Бюджет</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Бюджет</td>
        <td class="color-green-20">Кол-во</td>
        <td class="color-green-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
        <td class="color-orange-20">Кол-во</td>
        <td class="color-orange-20">Бюджет</td>
      </tr>
      </thead>
      <tbody>
      <tr class="bg-primary cursor-pointer">
        <td>ВСЕГО ПО КОМПАНИИ:</td>
        <!-- Все заявки -->
        <td>
          <router-link :to="getRouteLink()" class="text-white text-underline">
            {{ data.deals_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_budget_company | priceFilter }}</td>
        <!-- Была оплата -->
        <td>
          <router-link :to="getRouteLink({client_types: DealClientType.PAYMENT_PERFORMED.id})" class="text-white text-underline">
            {{ data.deals_payment_performed_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_payment_performed_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_budget_company | priceFilter }}</td>
        <!-- Вернувшийся -->
        <td>
          <router-link :to="getRouteLink({client_types: DealClientType.RETURNED_CLIENT.id})" class="text-white text-underline">
            {{ data.deals_returned_client_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_returned_client_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_returned_client_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_returned_client_budget_company | priceFilter }}</td>
        <!-- Новые клиенты -->
        <td>
          <router-link :to="getRouteLink({client_types: DealClientType.NEW_CLIENT.id})" class="text-white text-underline">
            {{ data.deals_new_client_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_new_client_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_new_client_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_new_client_budget_company | priceFilter }}</td>
        <!-- 44 ФЗ / 615 ФЗ -->
        <td>
          <router-link :to="getRouteLink({product_types: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})" class="text-white text-underline">
            {{ data.deals_fz_44_615_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_fz_44_615_budget_company | priceFilter }}</td>
        <!-- 223 ФЗ -->
        <td>
          <router-link :to="getRouteLink({product_types: DealProductType.FZ_223.id})" class="text-white text-underline">
            {{ data.deals_fz_223_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_fz_223_budget_company | priceFilter }}</td>
        <!-- КБГ -->
        <td>
          <router-link :to="getRouteLink({product_types: DealProductType.KBG.id})" class="text-white text-underline">
            {{ data.deals_kbg_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_kbg_budget_company | priceFilter }}</td>
        <!-- Кредит -->
        <td>
          <router-link :to="getRouteLink({product_types: DealProductType.CREDIT.id})" class="text-white text-underline">
            {{ data.deals_credit_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_credit_budget_company | priceFilter }}</td>
        <!-- ТЗ -->
        <td>
          <router-link :to="getRouteLink({product_types: DealProductType.TZ.id})" class="text-white text-underline">
            {{ data.deals_tz_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_tz_budget_company | priceFilter }}</td>
        <!-- Агенты -->
        <td>
          <router-link :to="getRouteLink({source_types: DealSourceType.AGENTS.id})" class="text-white text-underline">
            {{ data.deals_agents_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_agents_budget_company | priceFilter }}</td>
        <!-- Рекомендация -->
        <td>
          <router-link :to="getRouteLink({source_types: DealSourceType.RECOMMENDATIONS.id})" class="text-white text-underline">
            {{ data.deals_recommendations_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_recommendations_budget_company | priceFilter }}</td>
        <!-- Холодный обзвон -->
        <td>
          <router-link :to="getRouteLink({source_types: DealSourceType.COLD_DIAL.id})" class="text-white text-underline">
            {{ data.deals_cold_deal_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_cold_deal_budget_company | priceFilter }}</td>
        <!-- Прямой -->
        <td>
          <router-link :to="getRouteLink({source_types: DealSourceType.DIRECT.id})" class="text-white text-underline">
            {{ data.deals_direct_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_direct_budget_company | priceFilter }}</td>
        <!-- Вход -->
        <td>
          <router-link :to="getRouteLink({source_types: DealSourceType.ENTRY.id})" class="text-white text-underline">
            {{ data.deals_entry_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_entry_budget_company | priceFilter }}</td>
        <!-- ТС -->
        <td>
          <router-link :to="getRouteLink({source_types: DealSourceType.TS.id})" class="text-white text-underline">
            {{ data.deals_ts_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_ts_budget_company | priceFilter }}</td>
        <!-- до 1 млн. руб -->
        <td>
          <router-link :to="getRouteLink({sum_to: 1000000})" class="text-white text-underline">
            {{ data.deals_up_to_1_m_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_up_to_1_m_budget_company | priceFilter }}</td>
        <!-- от 1 до 10 млн. руб -->
        <td>
          <router-link :to="getRouteLink({sum_from: 1000000, sum_to: 10000000})" class="text-white text-underline">
            {{ data.deals_up_to_10_m_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_up_to_10_m_budget_company | priceFilter }}</td>
        <!-- от 10 до 30 млн. руб	 -->
        <td>
          <router-link :to="getRouteLink({sum_from: 10000000, sum_to: 30000000})" class="text-white text-underline">
            {{ data.deals_up_to_30_m_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_up_to_30_m_budget_company | priceFilter }}</td>
        <!-- от 30 до 50 млн. руб	 -->
        <td>
          <router-link :to="getRouteLink({sum_from: 30000000, sum_to: 50000000})" class="text-white text-underline">
            {{ data.deals_up_to_50_m_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_up_to_50_m_budget_company | priceFilter }}</td>
        <!-- более 50 млн. руб -->
        <td>
          <router-link :to="getRouteLink({sum_from: 50000000})" class="text-white text-underline">
            {{ data.deals_more_than_50_m_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ data.deals_more_than_50_m_budget_company | priceFilter }}</td>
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
          <td>
            <router-link :to="getRouteLink({departments: department.id})" class="text-white text-underline">
              {{ department.deals_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_budget_company | priceFilter }}</td>
          <!-- Была оплата -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, client_types: DealClientType.PAYMENT_PERFORMED.id})"
              class="text-white text-underline"
            >
              {{ department.deals_payment_performed_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_payment_performed_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_payment_performed_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_payment_performed_budget_company | priceFilter }}</td>
          <!-- Вернувшийся -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, client_types: DealClientType.RETURNED_CLIENT.id})"
              class="text-white text-underline"
            >
              {{ department.deals_returned_client_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_returned_client_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_returned_client_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_returned_client_budget_company | priceFilter }}</td>
          <!-- Новые клиенты -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, client_types: DealClientType.NEW_CLIENT.id})"
              class="text-white text-underline"
            >
              {{ department.deals_new_client_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_new_client_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_new_client_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_new_client_budget_company | priceFilter }}</td>
          <!-- 44 ФЗ / 615 ФЗ -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, product_types: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})"
              class="text-white text-underline"
            >
              {{ department.deals_fz_44_615_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_fz_44_615_budget_company | priceFilter }}</td>
          <!-- 223 ФЗ -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, product_types: DealProductType.FZ_223.id})"
              class="text-white text-underline"
            >
              {{ department.deals_fz_223_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_fz_223_budget_company | priceFilter }}</td>
          <!-- КБГ -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, product_types: DealProductType.KBG.id})"
              class="text-white text-underline"
            >
              {{ department.deals_kbg_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_kbg_budget_company | priceFilter }}</td>
          <!-- Кредит -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, product_types: DealProductType.CREDIT.id})"
              class="text-white text-underline"
            >
              {{ department.deals_credit_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_credit_budget_company | priceFilter }}</td>
          <!-- ТЗ -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, product_types: DealProductType.TZ.id})"
              class="text-white text-underline"
            >
              {{ department.deals_tz_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_tz_budget_company | priceFilter }}</td>
          <!-- Агенты -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, source_types: DealSourceType.AGENTS.id})"
              class="text-white text-underline"
            >
              {{ department.deals_agents_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_agents_budget_company | priceFilter }}</td>
          <!-- Рекомендация -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, source_types: DealSourceType.RECOMMENDATIONS.id})"
              class="text-white text-underline"
            >
              {{ department.deals_recommendations_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_recommendations_budget_company | priceFilter }}</td>
          <!-- Холодный обзвон -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, source_types: DealSourceType.COLD_DIAL.id})"
              class="text-white text-underline"
            >
              {{ department.deals_cold_deal_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_cold_deal_budget_company | priceFilter }}</td>
          <!-- Прямой -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, source_types: DealSourceType.DIRECT.id})"
              class="text-white text-underline"
            >
              {{ department.deals_direct_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_direct_budget_company | priceFilter }}</td>
          <!-- Вход -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, source_types: DealSourceType.ENTRY.id})"
              class="text-white text-underline"
            >
              {{ department.deals_entry_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_entry_budget_company | priceFilter }}</td>
          <!-- ТС -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, source_types: DealSourceType.TS.id})"
              class="text-white text-underline"
            >
              {{ department.deals_ts_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_ts_budget_company | priceFilter }}</td>
          <!-- до 1 млн. руб -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, sum_to: 1000000})"
              class="text-white text-underline"
            >
              {{ department.deals_up_to_1_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_up_to_1_m_budget_company | priceFilter }}</td>
          <!-- от 1 до 10 млн. руб -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, sum_from: 1000000, sum_to: 10000000})"
              class="text-white text-underline"
            >
              {{ department.deals_up_to_10_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_up_to_10_m_budget_company | priceFilter }}</td>
          <!-- от 10 до 30 млн. руб	 -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, sum_from: 10000000, sum_to: 30000000})"
              class="text-white text-underline"
            >
              {{ department.deals_up_to_30_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_up_to_30_m_budget_company | priceFilter }}</td>
          <!-- от 30 до 50 млн. руб	 -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, sum_from: 30000000, sum_to: 50000000})"
              class="text-white text-underline"
            >
              {{ department.deals_up_to_50_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_up_to_50_m_budget_company | priceFilter }}</td>
          <!-- более 50 млн. руб -->
          <td>
            <router-link
              :to="getRouteLink({departments: department.id, sum_from: 50000000})"
              class="text-white text-underline"
            >
              {{ department.deals_more_than_50_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ department.deals_more_than_50_m_budget_company | priceFilter }}</td>
        </tr>
        <tr
          v-for="(manager, j) in department.items"
          v-show="isShow(department)"
          class="interactive"
          :class="{'even': (j % 2 === 0)}"
        >
          <td>{{ manager.title ?? 'Не указан' }}</td>
          <td>
            <router-link :to="getRouteLink({managers: manager.id, departments: department.id})" class="text-white text-underline">
              {{ manager.deals_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_budget_company | priceFilter }}</td>
          <!-- Была оплата -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, client_types: DealClientType.PAYMENT_PERFORMED.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_payment_performed_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_payment_performed_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_payment_performed_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_payment_performed_budget_company | priceFilter }}</td>
          <!-- Вернувшийся -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, client_types: DealClientType.RETURNED_CLIENT.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_returned_client_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_returned_client_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_returned_client_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_returned_client_budget_company | priceFilter }}</td>
          <!-- Новые клиенты -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, client_types: DealClientType.NEW_CLIENT.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_new_client_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_new_client_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_new_client_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_new_client_budget_company | priceFilter }}</td>
          <!-- 44 ФЗ / 615 ФЗ -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, product_types: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})"
              class="text-white text-underline"
            >
              {{ manager.deals_fz_44_615_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_fz_44_615_budget_company | priceFilter }}</td>
          <!-- 223 ФЗ -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, product_types: DealProductType.FZ_223.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_fz_223_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_fz_223_budget_company | priceFilter }}</td>
          <!-- КБГ -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, product_types: DealProductType.KBG.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_kbg_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_kbg_budget_company | priceFilter }}</td>
          <!-- Кредит -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, product_types: DealProductType.CREDIT.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_credit_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_credit_budget_company | priceFilter }}</td>
          <!-- ТЗ -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, product_types: DealProductType.TZ.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_tz_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_tz_budget_company | priceFilter }}</td>
          <!-- Агенты -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, source_types: DealSourceType.AGENTS.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_agents_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_agents_budget_company | priceFilter }}</td>
          <!-- Рекомендация -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, source_types: DealSourceType.RECOMMENDATIONS.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_recommendations_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_recommendations_budget_company | priceFilter }}</td>
          <!-- Холодный обзвон -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, source_types: DealSourceType.COLD_DIAL.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_cold_deal_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_cold_deal_budget_company | priceFilter }}</td>
          <!-- Прямой -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, source_types: DealSourceType.DIRECT.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_direct_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_direct_budget_company | priceFilter }}</td>
          <!-- Вход -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, source_types: DealSourceType.ENTRY.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_entry_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_entry_budget_company | priceFilter }}</td>
          <!-- ТС -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, source_types: DealSourceType.TS.id})"
              class="text-white text-underline"
            >
              {{ manager.deals_ts_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_ts_budget_company | priceFilter }}</td>
          <!-- до 1 млн. руб -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, sum_to: 1000000})"
              class="text-white text-underline"
            >
              {{ manager.deals_up_to_1_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_up_to_1_m_budget_company | priceFilter }}</td>
          <!-- от 1 до 10 млн. руб -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, sum_from: 1000000, sum_to: 10000000})"
              class="text-white text-underline"
            >
              {{ manager.deals_up_to_10_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_up_to_10_m_budget_company | priceFilter }}</td>
          <!-- от 10 до 30 млн. руб	 -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, sum_from: 10000000, sum_to: 30000000})"
              class="text-white text-underline"
            >
              {{ manager.deals_up_to_30_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_up_to_30_m_budget_company | priceFilter }}</td>
          <!-- от 30 до 50 млн. руб	 -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, sum_from: 30000000, sum_to: 50000000})"
              class="text-white text-underline"
            >
              {{ manager.deals_up_to_50_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_up_to_50_m_budget_company | priceFilter }}</td>
          <!-- более 50 млн. руб -->
          <td>
            <router-link
              :to="getRouteLink({managers: manager.id, departments: department.id, sum_from: 50000000})"
              class="text-white text-underline"
            >
              {{ manager.deals_more_than_50_m_count | numberFilter }}
            </router-link>
          </td>
          <td>{{ manager.deals_more_than_50_m_budget_company | priceFilter }}</td>
        </tr>
      </template>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter} from "@app/util/filters";
import {DealClientType, DealProductType, DealSourceType} from "@app/modules/CRM/Enum/EnumList";

export default {
  name: "IssuedBgTable",
  computed: {
    DealSourceType() {
      return DealSourceType
    },
    DealProductType() {
      return DealProductType
    },
    DealClientType() {
      return DealClientType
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
          states: ['PAID']
        }
      };
    },
  },
}
</script>
