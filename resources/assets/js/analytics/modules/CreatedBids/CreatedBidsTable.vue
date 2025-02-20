<template>
  <div class="table-analytics-container mt-4">
    <table class="table table-analytics">
      <thead>
      <tr>
        <td rowspan="3"></td>
        <td class="bg-second-0" colspan="4">Все заявки</td>
        <td class="bg-third-2" colspan="4">Была оплата</td>
        <td class="bg-second-0" colspan="4">Вернувшийся</td>
        <td class="bg-third-2" colspan="4">Новые клиенты</td>
        <td class="bg-second-0" colspan="10">Продукты</td>
        <td class="bg-third-2" colspan="12">Источник</td>
        <td class="bg-second-0" colspan="10">Диапазон продукта</td>
      </tr>
      <tr>
        <td class="bg-second-1" rowspan="2">Кол-во</td>
        <td class="bg-second-1" rowspan="2">Сумма БГ</td>
        <td class="bg-second-1" rowspan="2">Сумма кредита</td>
        <td class="bg-second-1" rowspan="2">Бюджет</td>
        <td class="bg-third-1" rowspan="2">Кол-во</td>
        <td class="bg-third-1" rowspan="2">Сумма БГ</td>
        <td class="bg-third-1" rowspan="2">Сумма кредита</td>
        <td class="bg-third-1" rowspan="2">Бюджет</td>
        <td class="bg-second-1" rowspan="2">Кол-во</td>
        <td class="bg-second-1" rowspan="2">Сумма БГ</td>
        <td class="bg-second-1" rowspan="2">Сумма кредита</td>
        <td class="bg-second-1" rowspan="2">Бюджет</td>
        <td class="bg-third-1" rowspan="2">Кол-во</td>
        <td class="bg-third-1" rowspan="2">Сумма БГ</td>
        <td class="bg-third-1" rowspan="2">Сумма кредита</td>
        <td class="bg-third-1" rowspan="2">Бюджет</td>
        <td class="bg-second-1" colspan="2">44 ФЗ / 615 ФЗ</td>
        <td class="bg-second-1" colspan="2">223 ФЗ</td>
        <td class="bg-second-1" colspan="2">КБГ</td>
        <td class="bg-second-1" colspan="2">Кредит</td>
        <td class="bg-second-1" colspan="2">ТЗ</td>
        <td class="bg-third-1" colspan="2">Агенты</td>
        <td class="bg-third-1" colspan="2">Рекомендация</td>
        <td class="bg-third-1" colspan="2">Холодный обзвон</td>
        <td class="bg-third-1" colspan="2">Прямой</td>
        <td class="bg-third-1" colspan="2">Вход</td>
        <td class="bg-third-1" colspan="2">ТС</td>
        <td class="bg-second-1" colspan="2">до 1 млн. руб</td>
        <td class="bg-second-1" colspan="2">от 1 до 10 млн. руб</td>
        <td class="bg-second-1" colspan="2">от 10 до 30 млн. руб</td>
        <td class="bg-second-1" colspan="2">от 30 до 50 млн. руб</td>
        <td class="bg-second-1" colspan="2">более 50 млн. руб</td>
      </tr>
      <tr>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Бюджет</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Бюджет</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Бюджет</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Бюджет</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Бюджет</td>
        <td class="bg-third-1">Кол-во</td>
        <td class="bg-third-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
        <td class="bg-second-1">Кол-во</td>
        <td class="bg-second-1">Бюджет</td>
      </tr>
      </thead>
      <tbody>
      <tr class="total-0 cursor-pointer">
        <td>ВСЕГО ПО КОМПАНИИ:</td>
        <!-- Все заявки -->
        <td>
          <a target="_blank" :href="link()" class="text-underline text-black">
            {{ data.deals_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_budget_company | priceFilter }}</td>
        <!-- Была оплата -->
        <td>
          <a target="_blank" :href="link({client_types: DealClientType.PAYMENT_PERFORMED.id})"
                       class="text-underline text-black">
            {{ data.deals_payment_performed_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_payment_performed_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_budget_company | priceFilter }}</td>
        <!-- Вернувшийся -->
        <td>
          <a target="_blank" :href="link({client_types: DealClientType.RETURNED_CLIENT.id})"
                       class="text-underline text-black">
            {{ data.deals_returned_client_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_returned_client_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_returned_client_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_returned_client_budget_company | priceFilter }}</td>
        <!-- Новые клиенты -->
        <td>
          <a target="_blank" :href="link({client_types: DealClientType.NEW_CLIENT.id})"
                       class="text-underline text-black">
            {{ data.deals_new_client_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_new_client_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_new_client_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_new_client_budget_company | priceFilter }}</td>
        <!-- 44 ФЗ / 615 ФЗ -->
        <td>
          <a target="_blank" :href="link({product_types: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})"
                       class="text-underline text-black">
            {{ data.deals_fz_44_615_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_fz_44_615_budget_company | priceFilter }}</td>
        <!-- 223 ФЗ -->
        <td>
          <a target="_blank" :href="link({product_types: DealProductType.FZ_223.id})" class="text-underline text-black">
            {{ data.deals_fz_223_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_fz_223_budget_company | priceFilter }}</td>
        <!-- КБГ -->
        <td>
          <a target="_blank" :href="link({product_types: DealProductType.KBG.id})" class="text-underline text-black">
            {{ data.deals_kbg_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_kbg_budget_company | priceFilter }}</td>
        <!-- Кредит -->
        <td>
          <a target="_blank" :href="link({product_types: DealProductType.CREDIT.id})" class="text-underline text-black">
            {{ data.deals_credit_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_credit_budget_company | priceFilter }}</td>
        <!-- ТЗ -->
        <td>
          <a target="_blank" :href="link({product_types: DealProductType.TZ.id})" class="text-underline text-black">
            {{ data.deals_tz_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_tz_budget_company | priceFilter }}</td>
        <!-- Агенты -->
        <td>
          <a target="_blank" :href="link({source_types: DealSourceType.AGENTS.id})" class="text-underline text-black">
            {{ data.deals_agents_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_agents_budget_company | priceFilter }}</td>
        <!-- Рекомендация -->
        <td>
          <a target="_blank" :href="link({source_types: DealSourceType.RECOMMENDATIONS.id})"
                       class="text-underline text-black">
            {{ data.deals_recommendations_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_recommendations_budget_company | priceFilter }}</td>
        <!-- Холодный обзвон -->
        <td>
          <a target="_blank" :href="link({source_types: DealSourceType.COLD_DIAL.id})"
                       class="text-underline text-black">
            {{ data.deals_cold_deal_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_cold_deal_budget_company | priceFilter }}</td>
        <!-- Прямой -->
        <td>
          <a target="_blank" :href="link({source_types: DealSourceType.DIRECT.id})" class="text-underline text-black">
            {{ data.deals_direct_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_direct_budget_company | priceFilter }}</td>
        <!-- Вход -->
        <td>
          <a target="_blank" :href="link({source_types: DealSourceType.ENTRY.id})" class="text-underline text-black">
            {{ data.deals_entry_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_entry_budget_company | priceFilter }}</td>
        <!-- ТС -->
        <td>
          <a target="_blank" :href="link({source_types: DealSourceType.TS.id})" class="text-underline text-black">
            {{ data.deals_ts_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_ts_budget_company | priceFilter }}</td>
        <!-- до 1 млн. руб -->
        <td>
          <a target="_blank" :href="link({sum_to: 1000000})" class="text-underline text-black">
            {{ data.deals_up_to_1_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_up_to_1_m_budget_company | priceFilter }}</td>
        <!-- от 1 до 10 млн. руб -->
        <td>
          <a target="_blank" :href="link({sum_from: 1000000, sum_to: 10000000})" class="text-underline text-black">
            {{ data.deals_up_to_10_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_up_to_10_m_budget_company | priceFilter }}</td>
        <!-- от 10 до 30 млн. руб	 -->
        <td>
          <a target="_blank" :href="link({sum_from: 10000000, sum_to: 30000000})" class="text-underline text-black">
            {{ data.deals_up_to_30_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_up_to_30_m_budget_company | priceFilter }}</td>
        <!-- от 30 до 50 млн. руб	 -->
        <td>
          <a target="_blank" :href="link({sum_from: 30000000, sum_to: 50000000})" class="text-underline text-black">
            {{ data.deals_up_to_50_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_up_to_50_m_budget_company | priceFilter }}</td>
        <!-- более 50 млн. руб -->
        <td>
          <a target="_blank" :href="link({sum_from: 50000000})" class="text-underline text-black">
            {{ data.deals_more_than_50_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_more_than_50_m_budget_company | priceFilter }}</td>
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
          <td>
            <a target="_blank" :href="link({departments: department.id})" class="text-underline text-black">
              {{ department.deals_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_budget_company | priceFilter }}</td>
          <!-- Была оплата -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, client_types: DealClientType.PAYMENT_PERFORMED.id})"
              class="text-underline text-black"
            >
              {{ department.deals_payment_performed_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_payment_performed_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_payment_performed_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_payment_performed_budget_company | priceFilter }}</td>
          <!-- Вернувшийся -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, client_types: DealClientType.RETURNED_CLIENT.id})"
              class="text-underline text-black"
            >
              {{ department.deals_returned_client_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_returned_client_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_returned_client_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_returned_client_budget_company | priceFilter }}</td>
          <!-- Новые клиенты -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, client_types: DealClientType.NEW_CLIENT.id})"
              class="text-underline text-black"
            >
              {{ department.deals_new_client_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_new_client_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_new_client_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_new_client_budget_company | priceFilter }}</td>
          <!-- 44 ФЗ / 615 ФЗ -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, product_types: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})"
              class="text-underline text-black"
            >
              {{ department.deals_fz_44_615_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_fz_44_615_budget_company | priceFilter }}</td>
          <!-- 223 ФЗ -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, product_types: DealProductType.FZ_223.id})"
              class="text-underline text-black"
            >
              {{ department.deals_fz_223_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_fz_223_budget_company | priceFilter }}</td>
          <!-- КБГ -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, product_types: DealProductType.KBG.id})"
              class="text-underline text-black"
            >
              {{ department.deals_kbg_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_kbg_budget_company | priceFilter }}</td>
          <!-- Кредит -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, product_types: DealProductType.CREDIT.id})"
              class="text-underline text-black"
            >
              {{ department.deals_credit_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_credit_budget_company | priceFilter }}</td>
          <!-- ТЗ -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, product_types: DealProductType.TZ.id})"
              class="text-underline text-black"
            >
              {{ department.deals_tz_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_tz_budget_company | priceFilter }}</td>
          <!-- Агенты -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, source_types: DealSourceType.AGENTS.id})"
              class="text-underline text-black"
            >
              {{ department.deals_agents_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_agents_budget_company | priceFilter }}</td>
          <!-- Рекомендация -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, source_types: DealSourceType.RECOMMENDATIONS.id})"
              class="text-underline text-black"
            >
              {{ department.deals_recommendations_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_recommendations_budget_company | priceFilter }}</td>
          <!-- Холодный обзвон -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, source_types: DealSourceType.COLD_DIAL.id})"
              class="text-underline text-black"
            >
              {{ department.deals_cold_deal_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_cold_deal_budget_company | priceFilter }}</td>
          <!-- Прямой -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, source_types: DealSourceType.DIRECT.id})"
              class="text-underline text-black"
            >
              {{ department.deals_direct_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_direct_budget_company | priceFilter }}</td>
          <!-- Вход -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, source_types: DealSourceType.ENTRY.id})"
              class="text-underline text-black"
            >
              {{ department.deals_entry_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_entry_budget_company | priceFilter }}</td>
          <!-- ТС -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, source_types: DealSourceType.TS.id})"
              class="text-underline text-black"
            >
              {{ department.deals_ts_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_ts_budget_company | priceFilter }}</td>
          <!-- до 1 млн. руб -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, sum_to: 1000000})"
              class="text-underline text-black"
            >
              {{ department.deals_up_to_1_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_up_to_1_m_budget_company | priceFilter }}</td>
          <!-- от 1 до 10 млн. руб -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, sum_from: 1000000, sum_to: 10000000})"
              class="text-underline text-black"
            >
              {{ department.deals_up_to_10_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_up_to_10_m_budget_company | priceFilter }}</td>
          <!-- от 10 до 30 млн. руб	 -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, sum_from: 10000000, sum_to: 30000000})"
              class="text-underline text-black"
            >
              {{ department.deals_up_to_30_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_up_to_30_m_budget_company | priceFilter }}</td>
          <!-- от 30 до 50 млн. руб	 -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, sum_from: 30000000, sum_to: 50000000})"
              class="text-underline text-black"
            >
              {{ department.deals_up_to_50_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_up_to_50_m_budget_company | priceFilter }}</td>
          <!-- более 50 млн. руб -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, sum_from: 50000000})"
              class="text-underline text-black"
            >
              {{ department.deals_more_than_50_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_more_than_50_m_budget_company | priceFilter }}</td>
        </tr>
        <tr
          v-for="(manager, j) in department.items"
          v-show="isShow(department)"
          :class="{'even': (j % 2 === 0)}"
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
          <td>{{ manager.deals_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_budget_company | priceFilter }}</td>
          <!-- Была оплата -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, client_types: DealClientType.PAYMENT_PERFORMED.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_payment_performed_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_payment_performed_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_payment_performed_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_payment_performed_budget_company | priceFilter }}</td>
          <!-- Вернувшийся -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, client_types: DealClientType.RETURNED_CLIENT.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_returned_client_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_returned_client_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_returned_client_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_returned_client_budget_company | priceFilter }}</td>
          <!-- Новые клиенты -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, client_types: DealClientType.NEW_CLIENT.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_new_client_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_new_client_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_new_client_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_new_client_budget_company | priceFilter }}</td>
          <!-- 44 ФЗ / 615 ФЗ -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, product_types: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})"
              class="text-underline text-black"
            >
              {{ manager.deals_fz_44_615_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_fz_44_615_budget_company | priceFilter }}</td>
          <!-- 223 ФЗ -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, product_types: DealProductType.FZ_223.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_fz_223_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_fz_223_budget_company | priceFilter }}</td>
          <!-- КБГ -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, product_types: DealProductType.KBG.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_kbg_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_kbg_budget_company | priceFilter }}</td>
          <!-- Кредит -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, product_types: DealProductType.CREDIT.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_credit_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_credit_budget_company | priceFilter }}</td>
          <!-- ТЗ -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, product_types: DealProductType.TZ.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_tz_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_tz_budget_company | priceFilter }}</td>
          <!-- Агенты -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, source_types: DealSourceType.AGENTS.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_agents_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_agents_budget_company | priceFilter }}</td>
          <!-- Рекомендация -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, source_types: DealSourceType.RECOMMENDATIONS.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_recommendations_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_recommendations_budget_company | priceFilter }}</td>
          <!-- Холодный обзвон -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, source_types: DealSourceType.COLD_DIAL.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_cold_deal_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_cold_deal_budget_company | priceFilter }}</td>
          <!-- Прямой -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, source_types: DealSourceType.DIRECT.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_direct_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_direct_budget_company | priceFilter }}</td>
          <!-- Вход -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, source_types: DealSourceType.ENTRY.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_entry_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_entry_budget_company | priceFilter }}</td>
          <!-- ТС -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, source_types: DealSourceType.TS.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_ts_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_ts_budget_company | priceFilter }}</td>
          <!-- до 1 млн. руб -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, sum_to: 1000000})"
              class="text-underline text-black"
            >
              {{ manager.deals_up_to_1_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_up_to_1_m_budget_company | priceFilter }}</td>
          <!-- от 1 до 10 млн. руб -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, sum_from: 1000000, sum_to: 10000000})"
              class="text-underline text-black"
            >
              {{ manager.deals_up_to_10_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_up_to_10_m_budget_company | priceFilter }}</td>
          <!-- от 10 до 30 млн. руб	 -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, sum_from: 10000000, sum_to: 30000000})"
              class="text-underline text-black"
            >
              {{ manager.deals_up_to_30_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_up_to_30_m_budget_company | priceFilter }}</td>
          <!-- от 30 до 50 млн. руб	 -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, sum_from: 30000000, sum_to: 50000000})"
              class="text-underline text-black"
            >
              {{ manager.deals_up_to_50_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_up_to_50_m_budget_company | priceFilter }}</td>
          <!-- более 50 млн. руб -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, sum_from: 50000000})"
              class="text-underline text-black"
            >
              {{ manager.deals_more_than_50_m_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_more_than_50_m_budget_company | priceFilter }}</td>
        </tr>
      </template>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter} from "@/js/api/filters/filters";
import {DealClientType, DealProductType, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import qs from "qs";

export default {
  name: "CreatedBidsTable",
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
    link(query = {}) {
      return '/app/crm-deals?' + qs.stringify({
        ...query,
        from: this.from,
        to: this.to,
      });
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
