<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'broker-welcome'}">ЕИС Закупки</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'broker-border'}">Пограничники</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <template v-else>
      <div class="content-wrapper">
        <smart-filter
          :list="filterList"
          :disabled="loading"
          name="broker.border"
          @change="filterChange"
        />
        <div class="grid grid-cols-12 gap-6 mt-5">
          <div class="intro-y col-span-12">
            <div class="box">
              <div class="overflow-x-auto -mx-2 px-3">
                <table class="table table-report max-md:table-adaptive">
                  <thead>
                  <tr>
                    <th>
                      <div class="flex items-center nowrap">Наименование</div>
                    </th>
                    <th>
                      <div class="flex items-center nowrap">ИНН</div>
                    </th>
                    <th>
                      <div class="flex items-center nowrap">ОГРН</div>
                    </th>
                    <th>
                      <div class="flex items-center nowrap">Статус</div>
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
                      <span class="nowrap">
                        <span class="sm:inline-block sm:vertical-align-middle">{{ company.short_name }}</span>
                        <span v-if="company.short_name" @click.prevent class="text-gray-500 ml-1 pt-1 hidden sm:inline-block sm:vertical-align-middle">
                          <svg-clipboard
                            v-tooltip="{content: 'Копировать'}"
                            v-clipboard="() => company.short_name"
                            v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                            height="18"
                          />
                        </span>
                      </span>
                    </td>
                    <td data-col-name="company-inn">
                      <span class="nowrap">
                        <span class="sm:inline-block sm:vertical-align-middle">{{ company.inn }}</span>
                        <span v-if="company.inn" @click.prevent class="text-gray-500 ml-1 pt-1 hidden sm:inline-block sm:vertical-align-middle">
                          <svg-clipboard
                            v-tooltip="{content: 'Копировать'}"
                            v-clipboard="() => company.inn"
                            v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                            height="18"
                          />
                        </span>
                      </span>
                    </td>
                    <td data-col-name="company-ogrn">
                      <span class="nowrap">
                        <span class="sm:inline-block sm:vertical-align-middle">{{ company.ogrn }}</span>
                        <span v-if="company.ogrn" @click.prevent class="text-gray-500 ml-1 pt-1 hidden sm:inline-block sm:vertical-align-middle">
                          <svg-clipboard
                            v-tooltip="{content: 'Копировать'}"
                            v-clipboard="() => company.ogrn"
                            v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                            height="18"
                          />
                        </span>
                      </span>
                    </td>
                    <td data-col-name="company-status" v-html="statusFormat(company)"></td>
                    <td data-col-name="company-date-reg">
                      {{ company.date_reg | dateFormat }}
                    </td>
                  </router-link>
                  </tbody>
                </table>

                <line-loader v-if="loading"/>

              </div>
            </div>
          </div>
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
        <yo-table-result-not-found v-else />
      </template>

    </template>


  </div>
</template>

<script>
import LineLoader from "@/components/_ui/Loaders/LineLoader/line-loader.vue";
import {format, parseISO} from "date-fns";
import YoNumberItemsPerPage from "@/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import SmartFilter from "@/App/Admin/Pages/Broker/_components/SmartFilter.vue";
import YoTableResultNotFound from "@/components/_ui/YoTable/YoTableResultNotFound.vue";
import SvgClipboard from "@/components/svg/SvgClipboard.vue";
import YoCursorPagination from "@/components/_ui/YoPagination/YoCursorPagination.vue";

export default {
  name: 'Companies',
  components: {
    YoCursorPagination,
    SvgClipboard, YoTableResultNotFound, SmartFilter, YoNumberItemsPerPage, LineLoader},
  data() {
    return {
      loading: false,
      companies: [],
      filter: [],
      next: null,
      previous: null,
      cursor: null,
      perPage: 50,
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
    this.cursor = localStorage.getItem('broker.border.cursor') ?? this.cursor;
    this.perPage = parseInt(localStorage.getItem('broker.border.perPage') ?? this.perPage, 10);
  },
  methods: {
    async getCompanies() {
      this.loading = true;
      const result = await BrokerCompanyService.borderList(this.filter, this.perPage, this.cursor).catch(error => {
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
      localStorage.setItem('broker.border.cursor', value);
    },
    statusFormat(company) {
      switch (company.status) {
        case 'ACTUAL':
          return '<div class="tag tag_bg-success mb-2">Действующая</div>'
            + (company.egrul_status_name ? `<small class="text-gray-400 sm:inline-block">${company.egrul_status_name}</small>` : '');
        case 'BAD':
          return '<div class="tag tag_bg-warning mb-2">Не действующая</div>'
            + (company.egrul_status_name ? `<small class="text-warning sm:inline-block">${company.egrul_status_name}</small>` : '');
        case 'LIQUIDATED':
          return '<div class="tag tag_bg-warning mb-2">Ликвидирована</div>'
            + (company.egrul_status_name ? `<small class="text-warning sm:inline-block">${company.egrul_status_name}</small>` : '');
        default:
          return '<div class="tag tag_bg-default">Нет данных</div>'
            + (company.egrul_status_name ? `<small class="text-gray-400 sm:inline-block">${company.egrul_status_name}</small>` : '');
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
      localStorage.setItem('broker.border.perPage', this.perPage);
    },
  },
};
</script>

<style scoped>

</style>
