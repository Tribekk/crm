<template>
  <div>
    <div class="box p-5">
      <h2 class="font-medium text-base mr-auto">
        Основной ОКВЭД
      </h2>
    </div>
    <div class="box p-5 mt-2">
      <table class="intro-y table table-report max-md:table-adaptive w-full mt-2 sm:mt-0 ">
        <thead>
        <tr>
          <th>Код</th>
          <th>Наименование</th>
          <th colspan="2">Раздел</th>
        </tr>
        </thead>
        <tbody>
        <tr>
          <td>
            {{ company.main.okved.code }}
          </td>
          <td>
            {{ company.main.okved.description ?? '' }}
          </td>
          <td>
            {{ company.main.okved.section ?? '' }}
          </td>
          <td>
            {{ company.main.okved.section_description ?? '' }}
          </td>
        </tr>
        </tbody>
      </table>
    </div>
    <div class="box p-5 mt-4">
      <h2 class="font-medium text-base mr-auto">
        Дополнительные ОКВЭД
      </h2>
    </div>
    <div class="box p-5 mt-2">
      <table class="intro-y table table-report max-md:table-adaptive w-full mt-2 sm:mt-0 ">
        <thead>
        <tr>
          <th>Код</th>
          <th>Наименование</th>
          <th colspan="2">Раздел</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(okved, i) in company.main.additional_okved" :key="i">
          <td>
            {{ okved.code }}
          </td>
          <td>
            {{ okved.description ?? '' }}
          </td>
          <td>
            {{ okved.section ?? '' }}
          </td>
          <td>
            {{ okved.section_description ?? '' }}
          </td>
        </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import { format, parseISO } from "date-fns";

export default {
  name: 'CompanyOkved',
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
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>
