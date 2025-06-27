<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead>
<tr>
  <th rowspan="3"></th>
  <th class="color-orange-50" colspan="4">Все заявки</th>
  <th class="color-green-50" colspan="4">Была оплата</th>
  <th class="color-orange-50" colspan="4">Вернувшийся</th>
  <th class="color-green-50" colspan="4">Новые клиенты</th>
  <th class="color-orange-50" colspan="10">Продукты</th>
  <th class="color-green-50" colspan="12">Источник</th>
  <th class="color-orange-50" colspan="10">Диапазон продукта</th>
</tr>
<tr>
  <th class="color-orange-20" rowspan="2">Кол-во</th>
  <th class="color-orange-20" rowspan="2">Сумма БГ</th>
  <th class="color-orange-20" rowspan="2">Сумма кредита</th>
  <th class="color-orange-20" rowspan="2">Бюджет</th>
  <th class="color-green-20" rowspan="2">Кол-во</th>
  <th class="color-green-20" rowspan="2">Сумма БГ</th>
  <th class="color-green-20" rowspan="2">Сумма кредита</th>
  <th class="color-green-20" rowspan="2">Бюджет</th>
  <th class="color-orange-20" rowspan="2">Кол-во</th>
  <th class="color-orange-20" rowspan="2">Сумма БГ</th>
  <th class="color-orange-20" rowspan="2">Сумма кредита</th>
  <th class="color-orange-20" rowspan="2">Бюджет</th>
  <th class="color-green-20" rowspan="2">Кол-во</th>
  <th class="color-green-20" rowspan="2">Сумма БГ</th>
  <th class="color-green-20" rowspan="2">Сумма кредита</th>
  <th class="color-green-20" rowspan="2">Бюджет</th>
  <th class="color-orange-20" colspan="2">44 ФЗ / 615 ФЗ</th>
  <th class="color-orange-20" colspan="2">223 ФЗ</th>
  <th class="color-orange-20" colspan="2">КБГ</th>
  <th class="color-orange-20" colspan="2">Кредит</th>
  <th class="color-orange-20" colspan="2">ТЗ</th>
  <th class="color-green-20" colspan="2">Агенты</th>
  <th class="color-green-20" colspan="2">Рекомендация</th>
  <th class="color-green-20" colspan="2">Холодный обзвон</th>
  <th class="color-green-20" colspan="2">Прямой</th>
  <th class="color-green-20" colspan="2">Вход</th>
  <th class="color-green-20" colspan="2">ТС</th>
  <th class="color-orange-20" colspan="2">до 1 млн. руб</th>
  <th class="color-orange-20" colspan="2">от 1 до 10 млн. руб</th>
  <th class="color-orange-20" colspan="2">от 10 до 30 млн. руб</th>
  <th class="color-orange-20" colspan="2">от 30 до 50 млн. руб</th>
  <th class="color-orange-20" colspan="2">более 50 млн. руб</th>
</tr>
<tr>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-green-20">Кол-во</th>
  <th class="color-green-20">Бюджет</th>
  <th class="color-green-20">Кол-во</th>
  <th class="color-green-20">Бюджет</th>
  <th class="color-green-20">Кол-во</th>
  <th class="color-green-20">Бюджет</th>
  <th class="color-green-20">Кол-во</th>
  <th class="color-green-20">Бюджет</th>
  <th class="color-green-20">Кол-во</th>
  <th class="color-green-20">Бюджет</th>
  <th class="color-green-20">Кол-во</th>
  <th class="color-green-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
  <th class="color-orange-20">Кол-во</th>
  <th class="color-orange-20">Бюджет</th>
</tr>
      </thead>
      <tbody>
      <tr class="bg-green-row cursor-pointer">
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
          <a target="_blank" :href="link({clientTypes: DealClientType.PAYMENT_PERFORMED.id})"
             class="text-underline text-black">
            {{ data.deals_payment_performed_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_payment_performed_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_budget_company | priceFilter }}</td>
        <!-- Вернувшийся -->
        <td>
          <a target="_blank" :href="link({clientTypes: DealClientType.RETURNED_CLIENT.id})"
             class="text-underline text-black">
            {{ data.deals_returned_client_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_returned_client_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_returned_client_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_returned_client_budget_company | priceFilter }}</td>
        <!-- Новые клиенты -->
        <td>
          <a target="_blank" :href="link({clientTypes: DealClientType.NEW_CLIENT.id})"
             class="text-underline text-black">
            {{ data.deals_new_client_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_new_client_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_new_client_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_new_client_budget_company | priceFilter }}</td>
        <!-- 44 ФЗ / 615 ФЗ -->
        <td>
          <a target="_blank" :href="link({productTypes: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})"
             class="text-underline text-black">
            {{ data.deals_fz_44_615_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_fz_44_615_budget_company | priceFilter }}</td>
        <!-- 223 ФЗ -->
        <td>
          <a target="_blank" :href="link({productTypes: DealProductType.FZ_223.id})" class="text-underline text-black">
            {{ data.deals_fz_223_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_fz_223_budget_company | priceFilter }}</td>
        <!-- КБГ -->
        <td>
          <a target="_blank" :href="link({productTypes: DealProductType.KBG.id})" class="text-underline text-black">
            {{ data.deals_kbg_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_kbg_budget_company | priceFilter }}</td>
        <!-- Кредит -->
        <td>
          <a target="_blank" :href="link({productTypes: DealProductType.CREDIT.id})" class="text-underline text-black">
            {{ data.deals_credit_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_credit_budget_company | priceFilter }}</td>
        <!-- ТЗ -->
        <td>
          <a target="_blank" :href="link({productTypes: DealProductType.TZ.id})" class="text-underline text-black">
            {{ data.deals_tz_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_tz_budget_company | priceFilter }}</td>
        <!-- Агенты -->
        <td>
          <a target="_blank" :href="link({sourceTypes: DealSourceType.AGENTS.id})" class="text-underline text-black">
            {{ data.deals_agents_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_agents_budget_company | priceFilter }}</td>
        <!-- Рекомендация -->
        <td>
          <a target="_blank" :href="link({sourceTypes: DealSourceType.RECOMMENDATIONS.id})"
             class="text-underline text-black">
            {{ data.deals_recommendations_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_recommendations_budget_company | priceFilter }}</td>
        <!-- Холодный обзвон -->
        <td>
          <a target="_blank" :href="link({sourceTypes: DealSourceType.COLD_DIAL.id})"
             class="text-underline text-black">
            {{ data.deals_cold_deal_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_cold_deal_budget_company | priceFilter }}</td>
        <!-- Прямой -->
        <td>
          <a target="_blank" :href="link({sourceTypes: DealSourceType.DIRECT.id})" class="text-underline text-black">
            {{ data.deals_direct_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_direct_budget_company | priceFilter }}</td>
        <!-- Вход -->
        <td>
          <a target="_blank" :href="link({sourceTypes: DealSourceType.ENTRY.id})" class="text-underline text-black">
            {{ data.deals_entry_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_entry_budget_company | priceFilter }}</td>
        <!-- до 1 млн. руб -->
        <td>
          <a target="_blank" :href="link({sum: `;1000000`})" class="text-underline text-black">
            {{ data.deals_up_to_1_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_up_to_1_m_budget_company | priceFilter }}</td>
        <!-- от 1 до 10 млн. руб -->
        <td>
          <a target="_blank" :href="link({sum: `1000000;10000000`})" class="text-underline text-black">
            {{ data.deals_up_to_10_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_up_to_10_m_budget_company | priceFilter }}</td>
        <!-- от 10 до 30 млн. руб	 -->
        <td>
          <a target="_blank" :href="link({sum: `10000000;30000000`})" class="text-underline text-black">
            {{ data.deals_up_to_30_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_up_to_30_m_budget_company | priceFilter }}</td>
        <!-- от 30 до 50 млн. руб	 -->
        <td>
          <a target="_blank" :href="link({sum: `30000000;50000000`})" class="text-underline text-black">
            {{ data.deals_up_to_50_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_up_to_50_m_budget_company | priceFilter }}</td>
        <!-- более 50 млн. руб -->
        <td>
          <a target="_blank" :href="link({sum: `50000000;`})" class="text-underline text-black">
            {{ data.deals_more_than_50_m_count | numberFilter }}
          </a>
        </td>
        <td>{{ data.deals_more_than_50_m_budget_company | priceFilter }}</td>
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
          <td>{{ department.deals_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_budget_company | priceFilter }}</td>
          <!-- Была оплата -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, clientTypes: DealClientType.PAYMENT_PERFORMED.id})"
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
              :href="link({departments: department.id, clientTypes: DealClientType.RETURNED_CLIENT.id})"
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
              :href="link({departments: department.id, clientTypes: DealClientType.NEW_CLIENT.id})"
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
              :href="link({departments: department.id, productTypes: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})"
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
              :href="link({departments: department.id, productTypes: DealProductType.FZ_223.id})"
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
              :href="link({departments: department.id, productTypes: DealProductType.KBG.id})"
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
              :href="link({departments: department.id, productTypes: DealProductType.CREDIT.id})"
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
              :href="link({departments: department.id, productTypes: DealProductType.TZ.id})"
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
              :href="link({departments: department.id, sourceTypes: DealSourceType.AGENTS.id})"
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
              :href="link({departments: department.id, sourceTypes: DealSourceType.RECOMMENDATIONS.id})"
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
              :href="link({departments: department.id, sourceTypes: DealSourceType.COLD_DIAL.id})"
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
              :href="link({departments: department.id, sourceTypes: DealSourceType.DIRECT.id})"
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
              :href="link({departments: department.id, sourceTypes: DealSourceType.ENTRY.id})"
              class="text-underline text-black"
            >
              {{ department.deals_entry_count | numberFilter }}
            </a>
          </td>
          <td>{{ department.deals_entry_budget_company | priceFilter }}</td>
          <!-- до 1 млн. руб -->
          <td>
            <a
              target="_blank"
              :href="link({departments: department.id, sum: `;1000000`})"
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
              :href="link({departments: department.id, sum: `1000000;10000000`})"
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
              :href="link({departments: department.id, sum: `10000000;30000000`})"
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
              :href="link({departments: department.id, sum: `30000000;50000000`})"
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
              :href="link({departments: department.id, sum: `50000000;`})"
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
              :href="link({managers: manager.id, departments: department.id, clientTypes: DealClientType.PAYMENT_PERFORMED.id})"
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
              :href="link({managers: manager.id, departments: department.id, clientTypes: DealClientType.RETURNED_CLIENT.id})"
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
              :href="link({managers: manager.id, departments: department.id, clientTypes: DealClientType.NEW_CLIENT.id})"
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
              :href="link({managers: manager.id, departments: department.id, productTypes: `${DealProductType.FZ_44.id},${DealProductType.FZ_615.id}`})"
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
              :href="link({managers: manager.id, departments: department.id, productTypes: DealProductType.FZ_223.id})"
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
              :href="link({managers: manager.id, departments: department.id, productTypes: DealProductType.KBG.id})"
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
              :href="link({managers: manager.id, departments: department.id, productTypes: DealProductType.CREDIT.id})"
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
              :href="link({managers: manager.id, departments: department.id, productTypes: DealProductType.TZ.id})"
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
              :href="link({managers: manager.id, departments: department.id, sourceTypes: DealSourceType.AGENTS.id})"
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
              :href="link({managers: manager.id, departments: department.id, sourceTypes: DealSourceType.RECOMMENDATIONS.id})"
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
              :href="link({managers: manager.id, departments: department.id, sourceTypes: DealSourceType.COLD_DIAL.id})"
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
              :href="link({managers: manager.id, departments: department.id, sourceTypes: DealSourceType.DIRECT.id})"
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
              :href="link({managers: manager.id, departments: department.id, sourceTypes: DealSourceType.ENTRY.id})"
              class="text-underline text-black"
            >
              {{ manager.deals_entry_count | numberFilter }}
            </a>
          </td>
          <td>{{ manager.deals_entry_budget_company | priceFilter }}</td>
          <!-- до 1 млн. руб -->
          <td>
            <a
              target="_blank"
              :href="link({managers: manager.id, departments: department.id, sum: `;1000000`})"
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
              :href="link({managers: manager.id, departments: department.id, sum: `1000000;10000000`})"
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
              :href="link({managers: manager.id, departments: department.id, sum: `10000000;30000000`})"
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
              :href="link({managers: manager.id, departments: department.id, sum: `30000000;50000000`})"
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
              :href="link({managers: manager.id, departments: department.id, sum: `50000000;`})"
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
    link(query = {}) {
      return '/app/crm-deals?' + qs.stringify({
        ...query,
        paidFor: `${this.from};${this.to}`,
        states: 'PAID'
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
.table-analytics td {
  font-weight: 600;
  text-align: center;     
  padding: 8px; 
}

.table-analytics th {
  font-weight: normal;    
  text-align: center;     
  padding: 8px; 
  text-transform: none;
}
.table-analytics {
  .table {
    tr {
      &.interactive {
        cursor: pointer;
        background-color: rgb(var(--color-blue-row) / 0.5);

        &:hover {
          background-color: rgb(var(--color-primary) / .5);
        }

        &.even {
          background-color: rgb(var(--color-orange-row) / 0.5);

          &:hover {
            background-color: rgb(var(--color-primary) / .5);
          }
        }
      }
    }
  }
}
</style>
