<template>
  <div class="content">
    <div class="content-wrapper">
      <smart-filter
        :list="filterList"
        :disabled="loading"
        name="broker.companies"
        @change="filterChange"
      />
      <div>
        <table class="table table-report max-md:table-adaptive table-companies">
          <thead>
          <tr>
            <th>
              <div class="flex items-center nowrap">Наименование</div>
            </th>
            <th>
              <div class="flex items-center nowrap">ИНН/ОГРН</div>
            </th>
            <th>
              <div class="flex items-center nowrap">Дата регистрации</div>
            </th>
          </tr>
          </thead>
          <tbody v-if="!loading">
          <router-link
            v-for="company in companies"
            :key="company.id"
            :to="{name: 'broker-company', params: {id: company.id}}"
            class="navigation_item cursor-pointer"
            tag="tr"
          >
            <td data-col-name="company-name">
              <div>
                <span class="inline-block vertical-align-middle">{{ company.short_name }}</span>
                <span
                  v-if="company.short_name"
                  @click.prevent
                  class="text-gray-500 ml-1 inline-block vertical-align-middle"
                >
                  <svg-clipboard
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => company.short_name"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    height="18"
                  />
                </span>
              </div>
              <div class="inline-block mt-2" v-html="statusFormat(company)"></div>
            </td>
            <td data-col-name="company-inn">
              <div>
                <small class="text-gray-500 mr-2 vertical-align-middle">ИНН</small>
                <span class="inline-block vertical-align-middle">{{ company.inn }}</span>
                <span
                  v-if="company.inn"
                  @click.prevent
                  class="text-gray-500 ml-1 inline-block vertical-align-middle"
                >
                  <svg-clipboard
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => company.inn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    height="18"
                  />
                </span>
              </div>
              <div class="mt-2">
                <small class="text-gray-500 mr-2 vertical-align-middle">ОГРН</small>
                <span class="inline-block vertical-align-middle">{{ company.ogrn }}</span>
                <span
                  v-if="company.ogrn"
                  @click.prevent
                  class="text-gray-500 ml-1 inline-block vertical-align-middle"
                >
                  <svg-clipboard
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => company.ogrn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    height="18"
                  />
                </span>
              </div>
            </td>
            <td data-col-name="company-date-reg">
              {{ company.date_reg | dateFormat }}
            </td>
          </router-link>
          </tbody>
        </table>
        <line-loader v-if="loading"/>
      </div>
    </div>
    <template v-if="!loading">
      <div v-if="companies.length !== 0" class="content-wrapper">
        <div class="flex flex-col sm:flex-row items-center justify-space-between">
          <div>
            <yo-cursor-pagination :next="next" :previous="previous" @input="cursorChange"/>
          </div>
          <yo-number-items-per-page v-model="perPage" class="mt-2"/>
        </div>
      </div>
      <yo-table-result-not-found v-else/>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import SvgClipboard from "@app/components/svg/SvgClipboard.vue";
import SvgUserPlus from "@app/components/svg/SvgUserPlus.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoCursorPagination from "@app/components/_ui/YoPagination/YoCursorPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import SmartFilter from "@app/modules/Broker/_components/SmartFilter.vue";

export default {
  name: 'Companies',
  components: {
    SmartFilter,
    YoTableResultNotFound,
    YoNumberItemsPerPage,
    YoCursorPagination,
    LineLoader,
    SvgUserPlus,
    SvgClipboard,
  },
  data() {
    return {
      loading: false,
      companies: [],
      filter: [],
      next: null,
      previous: null,
      cursor: null,
      perPage: null,
      filterList: {
        inn: {label: 'ИНН', value: 'inn'},
        name: {label: 'Наименование содержит', value: 'name'},
        statuses: {
          label: 'Статусы',
          value: 'statuses',
          type: 'multiselect',
          options: [
            {label: 'Действующая', value: 0},
            {label: 'В процессе реорганизации', value: 1},
            {label: 'В процессе ликвидации', value: 2},
            {label: 'В процессе банкротства', value: 3},
            {label: 'Ликвидированная', value: 4}
          ],
        },
        gos: {
          label: 'Государственные компании',
          value: 'gos',
          type: 'select-checkbox',
          options: [
            {label: 'Исключить государственные компании', value: 'is_gos_exclude',},
            {label: 'Только государственные компании', value: 'is_gos_only'}
          ]
        },
        date_reg_from: {
          label: 'Дата регистрации, с',
          value: 'date_reg_from',
          type: 'date',
        },
        date_reg_to: {
          label: 'Дата регистрации, по',
          value: 'date_reg_to',
          type: 'date',
        },
        revenue_from: {
          label: 'Выручка (тыс. руб.), с',
          value: 'revenue_from',
          type: 'price',
        },
        revenue_to: {
          label: 'Выручка (тыс. руб.), по',
          value: 'revenue_to',
          type: 'price',
        },
        profit_from: {
          label: 'Прибыль (тыс. руб.), с',
          value: 'profit_from',
          type: 'price',
        },
        profit_to: {
          label: 'Прибыль (тыс. руб.), по',
          value: 'profit_to',
          type: 'price',
        },
        contract_count_from: {
          label: 'Выиграно закупок (шт.), с',
          value: 'contract_count_from',
          type: 'price',
        },
        contract_count_to: {
          label: 'Выиграно закупок (шт.), по',
          value: 'contract_count_to',
          type: 'price',
        },
        contract_completed_count_from: {
          label: 'Исполнено контрактов (шт.), с',
          value: 'contract_completed_count_from',
          type: 'price',
        },
        contract_completed_count_to: {
          label: 'Исполнено контрактов (шт.), по',
          value: 'contract_completed_count_to',
          type: 'price',
        },
        contract_sum_from: {
          label: 'Сумма контрактов (руб.), с',
          value: 'contract_sum_from',
          type: 'price',
        },
        contract_sum_to: {
          label: 'Сумма контрактов (руб.), по',
          value: 'contract_sum_to',
          type: 'price',
        },
      }
    };
  },
  created() {
    this.cursor = localStorage.getItem('broker.companies.cursor') ?? this.cursor;
    this.perPage = parseInt(localStorage.getItem('broker.companies.perPage') ?? 50, 10);
    if (!this.perPage) {
      this.perPage = 50;
    }
  },
  methods: {
    async getCompanies() {
      this.loading = true;
      const result = await BrokerCompanyService.list(this.filter, this.perPage, this.cursor).catch(error => {
        this.$toast.error(error);
      });
      this.loading = false;
      this.companies = result.items ?? [];
      this.next = result.next;
      this.previous = result.previous;
      this.cursor = result.cursor;
    },
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.filter = {...value};
      this.next = null;
      this.previous = null;
      this.cursor = null;
      this.getCompanies();
    },
    cursorChange(value) {
      this.cursor = value;
      this.getCompanies();
      localStorage.setItem('broker.companies.cursor', value);
    },
    statusFormat(company) {
      switch (company.status) {
        case 'ACTUAL':
          return '<div class="badge badge-success mb-2">Действующая</div>'
            + (company.egrul_status_name ? `<small class="text-gray-400 inline-block">${company.egrul_status_name}</small>` : '');
        case 'BAD':
          return '<div class="badge badge-danger mb-2">Не действующая</div>'
            + (company.egrul_status_name ? `<small class="text-warning inline-block">${company.egrul_status_name}</small>` : '');
        case 'LIQUIDATED':
          return '<div class="badge badge-danger mb-2">Ликвидирована</div>'
            + (company.egrul_status_name ? `<small class="text-warning inline-block">${company.egrul_status_name}</small>` : '');
        default:
          return '<div class="badge badge-secondary">Нет данных</div>'
            + (company.egrul_status_name ? `<small class="text-gray-400 inline-block">${company.egrul_status_name}</small>` : '');
      }
    },
  },
  filters: {
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
  watch: {
    perPage() {
      this.getCompanies();
      localStorage.setItem('broker.companies.perPage', this.perPage);
    },
  },
};
</script>

<style scoped>

</style>
