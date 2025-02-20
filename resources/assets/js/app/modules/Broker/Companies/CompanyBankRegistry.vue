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
          <template v-else>
            <div v-for="(item, i) in registry" :key="i" class="box mt-4">
              <div class="flex items-center px-5 py-5 sm:py-3 border-b justify-space-between">
                <div>
                  <b>№{{ item.purchase }}</b>
                </div>
                <div class="text-right">
                  <small class="badge mt-2">{{ item.fz | fzFormat }}</small>
                </div>
              </div>
              <div class="p-5">
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Банк</small>
                    <b>{{ item.bank_name }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Сумма, руб.</small>
                    <b>{{ item.sum | priceFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>НМЦК, руб.</small>
                    <b>{{ item.max_price | priceFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Дата выдачи</small>
                    <b>{{ item.release_date | dateFormat }}</b>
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
