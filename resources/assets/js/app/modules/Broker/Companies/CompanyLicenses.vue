<template>
  <div>
    <template v-if="loading.licenses">
      <line-loader/>
    </template>
    <template v-else>
      <div class="box">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Лицензии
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
              <th>Деятельность</th>
              <th>Информация</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(license, i) in licenses" :key="i">
              <td>{{ license.number }}</td>
              <td>{{ license.name }}</td>
              <td>
                <small>Выдана: {{ license.date | dateFormat }}</small><br/>
                <small>{{ license.issue }}</small><br/>
                <small>Действует с {{ license.date_start | dateFormat }} по {{ license.date_end | dateFormat }}</small>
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
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyLicenses',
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
      return this.licenses.length === 0;
    },
    licenses() {
      return this.company.licenses;
    },
  },
  filters: {
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>
