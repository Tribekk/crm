<template>
  <div>
    <template v-if="loading.mspSupports">
      <line-loader/>
    </template>
    <template v-else>
      <div class="box">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Сведения из реестра субъектов малого и среднего предпринимательства - получателей поддержки
          </h2>
        </div>
        <div class="p-5">
          <div v-if="isEmpty" class="alert alert-secondary">
            Для данной организации информация отсутствует
          </div>
          <table v-else class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <thead>
            <tr>
              <th>Номер</th>
              <th>Период</th>
              <th>Информация</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(support, i) in supports" :key="i">
              <td>{{ support.support_id }}</td>
              <td>
                c {{ support.dt_support_begin | dateFormat }}
                по {{ support.dt_support_period | dateFormat }}
              </td>
              <td>
                <small>Кем оказана: {{ support.provider_organization }} ИНН {{ support.provider_inn }}</small><br/>
                <small>Форма поддержки: {{ support.support_form_value }}</small><br/>
                <small>Вид поддержки: {{ support.support_kind_value }}</small><br/>
                <small>Помощь:</small>
                <template v-for="(item, i) in support.support">
                <span :key="i">
                  <small>{{ item.value }} {{ item.type | unitFilter }}</small>
                  <br/>
                </span>
                </template>
              </td>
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
  name: 'CompanyMspSupports',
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
      return this.supports.length === 0;
    },
    supports() {
      return this.company.supports;
    },
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
    unitFilter(v) {
      switch (v) {
        case "1":
          return ' руб.';
        case "2":
          return 'кв.м.';
        case "3":
          return 'час.';
        case "4":
          return '%';
        case "5":
          return 'ед.';
        default:
          return '';
      }
    },
  },
};
</script>
