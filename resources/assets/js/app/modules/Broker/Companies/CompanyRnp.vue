<template>
  <div>
    <template v-if="loading.rnp">
      <line-loader/>
    </template>
    <template v-else>
      <div class="box mt-5 p-5">
        <div v-if="isEmpty" class="alert alert-secondary">
          Организация не найдена в реестре недобросовестных поставщиков
        </div>
        <table v-else class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
          <thead>
          <tr>
            <th>Номер</th>
            <th>Статус</th>
            <th>Причина</th>
            <th>Информация</th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="(item, i) in registry" :key="i">
            <td>{{ item.number }}</td>
            <td>{{ item.status }}</td>
            <td>{{ item.reason }}</td>
            <td>
              <small>Дата включения: {{ item.date_inclusion | dateFormat }}</small><br/>
              <small>Плановая дата исключения: {{ item.planned_exclusion | dateFormat }}</small><br/>
              <small>Обновлено: {{ item.update | dateFormat }}</small><br/>
              <a v-if="item.link" :href="item.link" target="_blank" title="Подробнее">
                Подробнее
              </a>
            </td>
          </tr>
          </tbody>
        </table>
      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter} from "@/js/api/filters/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyRnp',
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
      return this.company.rnpRegistry;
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
