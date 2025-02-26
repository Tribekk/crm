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
          <template v-else>
            <div v-for="(contract, i) in contracts" :key="i" class="box mt-4">
              <div class="flex items-center px-5 py-5 sm:py-3 border-b justify-space-between">
                <div>
                  <b>№{{ contract.reg_number }}</b>
                  <small class="text-gray-500 ml-2 mr-1 vertical-align-middle">
                    от {{ contract.start_date | dateFormat }}
                  </small>
                  <small v-if="contract.end_date" class="text-gray-500 vertical-align-middle">
                    по {{ contract.end_date | dateFormat }}
                  </small>
                </div>
                <div class="text-right" v-html="contractStatus(contract)"></div>
              </div>
              <div class="p-5">
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Номер уведомления</small>
                    <b>{{ contract.notification_number }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Регион</small>
                    <b>{{ contract.region }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Сумма, руб.</small>
                    <b>{{ contract.sum | priceFilter }}</b>
                  </div>
                </div>
              </div>
            </div>
          </template>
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
          return `<small class="badge badge-warning mt-2">${contract.status_text}</small>`;
        case 'EC':
          return `<small class="badge badge-success mt-2">${contract.status_text}</small>`;
        default:
          return `<small class="badge badge-default mt-2">${contract.status_text ?? contract.status ?? ''}</small>`;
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
