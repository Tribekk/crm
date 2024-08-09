<template>
  <div>
    <template v-if="loading.legalCases">
      <line-loader/>
    </template>
    <template v-else>
      <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12 md:col-span-6">
          <h2 class="text-lg text-gray-600">
            Ответчик
          </h2>
          <div class="box p-5">
            <div class="flex justify-space-between gap-2">
              <div class="flex-1">
                <h2 class="text-2xl font-bold">
                  {{ defendantStat.count }}
                </h2>
                <label class="text-base text-gray-400">
                  Кол-во дел
                </label>
              </div>

              <div class="flex-1">
                <h2 class="text-2xl font-bold">
                  {{ defendantStat.sum | priceFilter }}
                </h2>
                <label class="text-base text-gray-400">
                  На сумму
                </label>
              </div>
            </div>
          </div>

        </div>

        <div class="col-span-12 md:col-span-6">
          <h2 class="text-lg text-gray-600">
            Истец
          </h2>
          <div class="box p-5">
            <div class="flex justify-space-between gap-2">
              <div class="flex-1">
                <h2 class="text-2xl font-bold">
                  {{ plaintiffStat.count }}
                </h2>
                <label class="text-base text-gray-400">
                  Кол-во дел
                </label>
              </div>

              <div class="flex-1">
                <h2 class="text-2xl font-bold">
                  {{ plaintiffStat.sum | priceFilter }}
                </h2>
                <label class="text-base text-gray-400">
                  На сумму
                </label>
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="mt-8 flex gap-2">
        <div>
          <div class="radio-group-switch">
            <div class="radio-group">
              <input v-model="filter.role" value="all" type="radio" id="option-all"
                     name="selector">
              <label for="option-all" class="radio-group-switch-label">Все дела</label>

              <input v-model="filter.role" value="defendant" type="radio" id="option-defendant"
                     name="selector">
              <label for="option-defendant" class="radio-group-switch-label">Ответчик</label>

              <input v-model="filter.role" value="plaintiff" type="radio" id="option-plaintiff"
                     name="selector">
              <label for="option-plaintiff" class="radio-group-switch-label">Истец</label>
            </div>
          </div>
        </div>

        <div>
          <yo-field class="col-span-5 flex grid grid-cols-12 w-100 md:flex-col xl:flex-row">
            <yo-select
              v-model="filter.date"
              :list="dateOptions"
              :selectClass="'select-h-auto'"
            />
          </yo-field>
        </div>
      </div>

      <div class="box mt-4 p-5">
        <div v-if="isEmpty" class="alert alert-secondary">
          Нет подходящих дел или информация для данной организации отсутствует
        </div>
        <template v-else>
          <div class="alert alert-info text-lg">
            Найдено <b>{{ filterCasesCount | priceFilter }}</b> дел на сумму <b>{{ filterCasesSum | priceFilter }}</b>
            руб.
          </div>
          <table class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <thead>
            <tr>
              <th>Информация</th>
              <th v-tooltip="'Сумма исковых требований, руб.'" class="nowrap">Сумма</th>
              <th>Участники</th>
            </tr>
            </thead>
            <tbody>
            <template v-for="(item, i) in filterCases">
              <tr :key="i">
                <td>
                  <div>
                    <a :href="item.link" target="_blank" class="text-warning">{{ item.number }}</a>
                  </div>
                  <div class="my-2">от {{ item.date | dateFormat }}</div>
                  <div class="font-light text-base text-gray-700 mt-2">
                    <small>{{ item.type }}</small>
                  </div>
                </td>
                <td class="nowrap">{{ item.sum | priceFilter }}</td>
                <td>
                  <div>
                    Истец
                    <template v-if="item.plaintiffs.length !== 0">
                      <div v-for="(plaintiff, i) in item.plaintiffs" :key="i">
                        <div :class="{'text-gray-400': !item.is_plaintiff}" class="text-sm">
                          {{ plaintiff.name }}
                        </div>
                      </div>
                    </template>
                    <template v-else>
                      <span>-</span>
                    </template>
                  </div>
                  <hr/>
                  <div>
                    Ответчик
                    <template v-if="item.defendants.length !== 0">
                      <div v-for="(defendant, i) in item.defendants" :key="i">
                        <div :class="{'text-gray-400': !item.is_defendant}" class="text-sm">
                          {{ defendant.name }}
                        </div>
                      </div>
                    </template>
                    <template v-else>
                      <span>-</span>
                    </template>
                  </div>
                </td>
              </tr>
            </template>
            </tbody>
          </table>
        </template>
      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter} from "@app/util/filters";
import YoField from "@/components/_ui/YoField.vue";
import YoSelect from "@/components/_ui/YoSelect.vue";
import LineLoader from "@/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyLegalCases',
  components: {
    LineLoader,
    YoSelect,
    YoField
  },
  data() {
    return {
      filter: {
        role: 'all',
        date: 0,
      },
      roleOptions: [
        {label: 'Все дела', value: 'all',},
        {label: 'Где компания выступает в качестве ответчика', value: 'defendant'},
        {label: 'Где компания выступает в качестве истца', value: 'plaintiff'},
      ],
      dateOptions: [
        {label: 'За всё время', value: 0},
        {label: 'За последние 6 месяцев', value: 6},
        {label: 'За последний год', value: 12},
        {label: 'За последние 3 года', value: 36},
      ],
    };
  },
  created() {
    if (localStorage.getItem('broker.company.legal-cases.filter')) {
      this.filter = JSON.parse(localStorage.getItem('broker.company.legal-cases.filter'));
    }
  },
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
      return this.filterCases.length === 0;
    },
    filterCases() {
      return this.company.legalCases.filter(item => this.isShow(item));
    },
    filterCasesSum() {
      return this.filterCases.reduce((sum, item) => sum + parseInt((item.sum ?? 0), 10), 0);
    },
    filterCasesCount() {
      return this.filterCases.length;
    },
    defendantStat() {
      let defendant = this.company.legalCases.filter(item => item.is_defendant);
      //let defendant = this.company.legalCases;
      const sum = defendant.reduce((sum, item) => sum + parseInt((item.sum ?? 0), 10), 0);
      return {
        sum: sum,
        count: defendant.length
      };
    },
    plaintiffStat() {
      let plaintiff = this.company.legalCases.filter(item => item.is_plaintiff);
      //let plaintiff = this.company.legalCases;
      const sum = plaintiff.reduce((sum, item) => sum + parseInt((item.sum ?? 0), 10), 0);
      return {
        sum: sum,
        count: plaintiff.length
      };
    },
  },
  methods: {
    isShow(item) {
      return this.isShowByRole(item)
        && this.isShowByDate(item);
    },
    isShowByRole(item) {
      return this.filter.role === 'all'
        || (this.filter.role === 'defendant' && item.is_defendant)
        || (this.filter.role === 'plaintiff' && item.is_plaintiff);
    },
    isShowByDate(item) {
      if (this.filter.date === 0) {
        return true;
      }
      let date = new Date(item.date);
      let finishDate = new Date(date.getFullYear(), (date.getMonth() + this.filter.date), date.getDate());
      return new Date() <= finishDate;
    },
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
  watch: {
    filter: {
      deep: true,
      handler(filter) {
        localStorage.setItem('broker.company.legal-cases.filter', JSON.stringify(filter));
      }
    },
  },
};
</script>
