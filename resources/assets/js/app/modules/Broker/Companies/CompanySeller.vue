<template>
  <div>
    <template v-if="loading.sellers">
      <line-loader/>
    </template>
    <template v-else>
      <div v-if="company.seller.wildberries">
        <h2 class="text-2xl text-gray-600 font-light mt-5">
          Является продавцом Wildberries
        </h2>
      </div>

      <div class="box p-5 mt-2">
        <div class="flex justify-space-between">
          <div class="flex gap-4">
            <div v-if="company.seller.wildberries.has_logo">
              <img
                :src="'https://static-basket-01.wbbasket.ru/vol1/crm-bnrs/shops/'+company.seller.wildberries.seller_id+'_logo.webp'"
                class="seller-logo"
                height="100"
                width="100"
              />
            </div>
            <div>
              <div class="text-gray-700">Бренд</div>
              <div class="text-2xl">
                {{ company.seller.wildberries.trademark }}
              </div>
            </div>
          </div>

          <div>
            <a
              :href="'https://wildberries.ru/seller/'+ company.seller.wildberries.seller_id"
              class="btn btn-outline-primary"
            >
              Открыть на WB
            </a>
          </div>
        </div>

        <div class="mt-4">
          Дата регистрации на WB
          <b>{{ company.seller.wildberries.registration_date | dateFormat }}</b>
        </div>

        <div class="grid grid-cols-12 gap-6 mt-4">

          <div class="col-span-6 md:col-span-3">
            <div class="text-gray-700">Рейтинг</div>
            <div class="text-2xl">
              {{ company.seller.wildberries.rating }}
            </div>
          </div>

          <div class="col-span-6 md:col-span-3">
            <div class="text-gray-700">
              Оценка магазина
            </div>
            <div class="text-2xl">
              {{ company.seller.wildberries.valuation }}
            </div>
          </div>

          <div class="col-span-6 md:col-span-3">
            <div class="text-gray-700">
              Оценок на товары
            </div>
            <div class="text-2xl">
              {{ company.seller.wildberries.feedbacks_count | numberFilter }}
            </div>
          </div>

          <div class="col-span-6 md:col-span-3">
            <div class="text-gray-700">
              Продано товаров
            </div>
            <div class="text-2xl">
              {{ company.seller.wildberries.sale_item_quantity | numberFilter }}
            </div>
          </div>

          <div class="col-span-6 md:col-span-3">
            <div class="text-gray-700">
              Процент дефектов
            </div>
            <div class="text-2xl">
              {{ company.seller.wildberries.defect_percent | numberFilter }} %
            </div>
          </div>

          <div class="col-span-6 md:col-span-3">
            <div class="text-gray-700">
              Процент выкупа
            </div>
            <div class="text-2xl">
              {{ company.seller.wildberries.supp_ratio }} %
            </div>
          </div>
          <div class="col-span-6 md:col-span-3">
            <div class="text-gray-700">
              Товаров
            </div>
            <div class="text-2xl">
              {{ company.seller.wildberries.total_products | numberFilter }}
            </div>
          </div>

        </div>

        <div class="mt-2">
          <div class="text-gray-700">
            Категории товаров
          </div>
          <div class="flex flex-wrap gap-2 mt-2">
            <div
              v-for="(category, key) in company.seller.wildberries.categories"
              :key="key"
              class="badge"
            >
              {{ category }}
            </div>
          </div>
        </div>

      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {numberFilter} from "@/js/api/filters/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanySeller',
  components: {LineLoader},
  props: {
    company: {
      type: Object,
    },
    loading: {
      type: Object,
    },
  },
  methods: {},
  filters: {
    numberFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>

<style lang="scss">
.seller-logo {
  border-radius: 8px;
  width: 120px;
  height: auto;
}
</style>
