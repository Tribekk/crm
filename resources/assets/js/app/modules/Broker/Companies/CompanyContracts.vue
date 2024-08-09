<template>
  <div>
    <template v-if="loading.contracts">
      <line-loader/>
    </template>
    <template v-else>
      <div class="box">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Контракты
          </h2>
        </div>
        <div class="p-5">
          <div v-if="isEmpty" class="alert alert-secondary">
            Для данной организации информация отсутствует
          </div>
          <table v-else class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <thead>
            <tr>
              <th>Контракт</th>
              <th>Сумма, руб.</th>
              <th>Номер уведомления</th>
              <th>Регион</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(contract, i) in contracts" :key="i">
              <td>
                №{{ contract.reg_number }}<br/>
                <small>от {{ contract.start_date | dateFormat }}</small>
                <small v-if="contract.end_date"> по {{ contract.end_date | dateFormat }}</small>
                <span v-html="contractStatus(contract)"></span>
              </td>
              <td>
                {{ contract.sum | priceFilter }}
              </td>
              <td>{{ contract.notification_number }}</td>
              <td>{{ contract.region }}</td>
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
  name: 'CompanyContracts',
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
      return this.contracts.length === 0;
    },
    contracts() {
      return this.company.contracts;
    },
  },
  methods: {
    contractStatus(contract) {
      if (!contract.status_text && !contract.status) {
        return '';
      }
      switch (contract.status_code) {
        case 'ET':
          return `<small class="tag tag_bg-warning mt-2">${contract.status_text}</small>`;
        case 'EC':
          return `<small class="tag tag_bg-success mt-2">${contract.status_text}</small>`;
        default:
          return `<small class="tag tag_bg-default mt-2">${contract.status_text ?? contract.status ?? ''}</small>`;
      }
    },
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      try {
        if (!v) return '-'
        return format(parseISO(v), 'dd.MM.yyyy');
      } catch (e) {
        return v
      }
    },
  },
};
</script>
