<template>
  <div>
    <template v-if="loading.bankRegistry">
      <line-loader/>
    </template>
    <template v-else>
      <div class="box">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Реестр банковский гарантий
          </h2>
        </div>
        <div class="p-5">
          <div v-if="isEmpty" class="alert alert-secondary">
            Для данной организации информация отсутствует
          </div>
          <table v-else class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <thead>
            <tr>
              <th>Банк</th>
              <th>Сумма</th>
              <th>НМЦК</th>
              <th>Закупка</th>
              <th>ФЗ</th>
              <th>Дата выдачи</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(item, i) in registry" :key="i">
              <td>{{ item.bank_name }}</td>
              <td>{{ item.sum | priceFilter }}</td>
              <td>{{ item.max_price | priceFilter }}</td>
              <td>{{ item.purchase }}</td>
              <td>{{ item.fz | fzFormat }}</td>
              <td>{{ item.release_date | dateFormat }}</td>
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
import {priceFilter} from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyBankRegistry',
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
      return this.registry.length === 0;
    },
    registry() {
      return this.company.bankRegistry;
    },
  },
  filters: {
    priceFilter,
    fzFormat(v) {
      if (!v) return '-'
      switch (v) {
        case 'FZ223':
          return '223-ФЗ';
        case 'FZ44':
          return '44-ФЗ';
        default:
          return v;
      }
    },
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>
