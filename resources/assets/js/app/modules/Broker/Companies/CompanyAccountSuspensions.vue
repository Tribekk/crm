<template>
  <div>
    <template v-if="loading.accountSuspensions">
      <line-loader/>
    </template>
    <template v-else>
      <div class="box">
        <div class="p-5">
          <div v-if="isEmpty" class="alert alert-secondary">
            Нет действующих решений о приостановлении по счетам
          </div>
          <table v-else class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <thead>
            <tr>
              <th>Номер и дата решения</th>
              <th>Информация</th>
              <th>Размер отрицательного сальдо, руб</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(item, i) in accountSuspensions" :key="i">
              <td>
                <div>{{ item.number }}</div>
                <div class="my-2">от {{ item.date | dateFormat }}</div>
              </td>
              <td>
                <div class="font-light text-base text-gray-700">
                  <small>Основание: {{ item.reason }} (код: {{ item.reason_code }})</small>
                </div>
                <div class="font-light text-base text-gray-700 mt-2">
                  <small>Код налогового органа: {{ item.ifns_number }}</small>
                </div>
                <div class="font-light text-base text-gray-700 mt-2">
                  <small>БИК банка, в который направлено решение: {{ item.bik }}</small>
                </div>
                <div class="font-light text-base text-gray-700 mt-2">
                  <small>Дата и время размещения информации: {{ item.posting_date | dateFormat }}</small>
                </div>
              </td>
              <td>{{ item.balance | priceFilter }}</td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter} from "@/js/api/filters/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyAccountSuspensions',
  components: {LineLoader},
  props: {
    company: {
      type: Object,
    },
    loading: {
      type: Object,
    },
  },
  computed: {
    isEmpty() {
      return this.accountSuspensions.length === 0;
    },
    accountSuspensions() {
      return this.company.accountSuspensions;
    },
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>
