<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Мои компании</h1>
      </div>
      <div class="text-right">
        <yo-button
          label="Добавить компанию"
          @click="showAddCompanyModal"
        />
      </div>
    </div>
    <div class="row form-group items-center my-4">
      <div class="col-6">
        <div class="flex justify-space-between items-center">
          <input
            @input="searchFilterChange"
            v-model="searchFilter"
            class="form-control w-full box _md_small mr-2"
            type="text"
            autocomplete="off"
            placeholder="Быстрый поиск по наименованию компании, ИНН, КПП"
            :disabled="loading"
          >
          <yo-button
            @click="searchFilterClear"
            class="btn btn-sm mr-4"
            label="Очистить"
            :disabled="loading || !searchFilter"
          />
        </div>
      </div>
      <div class="col-6 flex gap-1 items-center justify-end">
        <yo-button
          @click="onlyMyCompaniesFilterChange"
          :class="{'btn-primary':onlyMyCompaniesFilter}"
          class="btn btn-sm"
          label="Только мои компании"
          :disabled="loading"
        />
        <smart-filter
          @change="filterChange"
          :list="filterList"
          :disabled="loading"
          ref="smartFilter"
          name="crm.companies"
        />
      </div>
    </div>
    <div class="py-4 pr-2 mt-6">
      <template v-if="!loading">
        <div class="overflow-x-auto px-2">
          <table class="table table-report table-agents max-md:table-adaptive sm:mt-2">
            <thead>
            <tr>
              <th @click="sortByKey('name')">
                <div class="flex items-center">
                  Наименование
                  <i :class="getSortClass('name')" class="ml-2 cursor-pointer"></i>
                </div>
              </th>
              <th @click="sortByKey('inn')">
                <div class="flex items-center">
                  ИНН
                  <i :class="getSortClass('inn')" class="ml-2 cursor-pointer"></i>
                </div>
              </th>
              <th @click="sortByKey('ogrn')">
                <div class="flex items-center">
                  ОГРН
                  <i :class="getSortClass('ogrn')" class="ml-2 cursor-pointer"></i>
                </div>
              </th>
              <th @click="sortByKey('createdAt')">
                <div class="flex items-center">
                  Дата создания
                  <i :class="getSortClass('createdAt')" class="ml-2 cursor-pointer"></i>
                </div>
              </th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(company) in companies" class="cursor-pointer">
              <td>
                <router-link
                    :to="{name: 'crm-company', params: {id: company.id}}"
                    class="bid-number text-lg text-inherit text-underline"
                >
                  {{ company.entity.fullName }}
                </router-link>
              </td>
              <td>
                {{ company.entity.inn }}
                <i
                    @click.prevent
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content:'Скопировать ИНН'}"
                    v-clipboard="() => company.entity.inn"
                    v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                />
              </td>
              <td>
                {{ company.entity.ogrn }}
                <i
                  @click.prevent
                  class="pi pi-copy text-gray-400 cursor-pointer"
                  v-tooltip="{content:'Скопировать ОГРН'}"
                  v-clipboard="() => company.entity.ogrn"
                  v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                />
              </td>
              <td>
                {{ company.createdAt | dateTimeFilter }}
              </td>
            </tr>
            </tbody>
          </table>
        </div>
        <div class="flex flex-col sm:flex-row justify-space-between mb-2">
          <yo-pagination
              @input="pageChange"
              v-model="page"
              :pageCount="pagination.lastPage"
              class="intro-y"
          />
          <yo-number-items-per-page
              @input="perPageChange"
              v-model="perPage"
          />
        </div>
      </template>
      <line-loader v-else/>
    </div>
  </div>
</template>
<script>
import {dateTimeFilter} from "@app/util/filters";
import _ from 'lodash';
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import SvgUserPlus from "@app/components/svg/SvgUserPlus.vue";
import ViewStyle from "@app/components/_ui/ViewStyle/ViewStyle.vue";

export default {
  name: "Companies",
  data() {
    return {
      companies: [],
      loading: false,
      filter: [],
      onlyMyCompaniesFilter: false,
      searchFilter: null,
      sort: {
        direction: 'desc',
        column: 'createdAt',
      },
      page: 1,
      perPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      loadCompaniesDebounced: _.debounce(this.loadCompanies, 150, {trailing: true}),
      filterList: {
        name: {label: 'Наименование', value: 'name'},
        inn: {label: 'ИНН', value: 'inn'},
        ogrn: {label: 'ОГРН', value: 'ogrn'},
      },
    };
  },
  components: {
    ViewStyle,
    SvgUserPlus,
    SmartFilter,
    YoNumberItemsPerPage, YoPagination, LineLoader
  },
  filters: {
    dateTimeFilter
  },
  async mounted() {
    this.page = parseInt(localStorage.getItem('crm.companies.page') ?? this.page, 10);
    this.perPage = parseInt(localStorage.getItem('crm.companies.perPage') ?? this.perPage, 10);
    if (localStorage.getItem('crm.companies.sort')) {
      this.sort = JSON.parse(localStorage.getItem('crm.companies.sort'));
    }
    if (localStorage.getItem('crm.companies.searchFilter')) {
      this.searchFilter = localStorage.getItem('crm.companies.searchFilter');
    }
    if (localStorage.getItem('crm.companies.onlyMyCompaniesFilter')) {
      this.onlyMyCompaniesFilter = localStorage.getItem('crm.companies.onlyMyCompaniesFilter') === 'true';
    }
    await this.loadCompanies()
  },
  methods: {
    async loadCompanies() {
      this.loading = true;
      const response = await CrmCompanyService.companies(
        { ...this.filter, search: this.searchFilter, onlyMy: this.onlyMyCompaniesFilter },
        this.page,
        this.perPage,
        this.sort
      );
      this.companies = response.items ?? [];
      this.pagination = {
        total: response.total,
        lastPage: response.lastPage
      };
      this.loading = false;
    },
    onlyMyCompaniesFilterChange(value) {
      this.onlyMyCompaniesFilter = !this.onlyMyCompaniesFilter;
      localStorage.setItem('crm.companies.onlyMyCompaniesFilter', this.onlyMyCompaniesFilter);
      this.loadCompaniesDebounced();
    },
    pageChange(value) {
      this.loadCompaniesDebounced();
      localStorage.setItem('crm.companies.page', value);
    },
    perPageChange(value) {
      this.page = 1;
      this.loadCompaniesDebounced();
      localStorage.setItem('crm.companies.perPage', value);
      localStorage.setItem('crm.companies.page', this.page);
    },
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.page = 1;
      this.filter = {...value};
      this.loadCompaniesDebounced();
    },
    searchFilterChange() {
      localStorage.setItem('crm.companies.searchFilter', this.searchFilter);
      this.loadCompaniesDebounced();
    },
    searchFilterClear() {
      this.searchFilter = null;
      localStorage.removeItem('crm.companies.searchFilter');
      this.loadCompaniesDebounced();
    },
    sortByKey(key) {
      if (this.sort.column === key) {
        this.sort.direction = this.sort.direction === 'asc' ? 'desc' : 'asc';
      } else {
        this.sort.column = key;
        this.sort.direction = 'desc';
      }
      this.loadCompaniesDebounced();
      localStorage.setItem('crm.companies.sort', JSON.stringify(this.sort));
    },
    getSortClass(key) {
      if (this.sort.column === key) {
        return this.sort.direction === 'desc' ? 'pi pi-sort-amount-down text-black text-sm mx-1'
            : 'pi pi-sort-amount-down-alt text-black text-sm mx-1'
      }
      return 'pi pi-sort-amount-down text-gray-300 text-sm mx-1';
    },
    showAddCompanyModal() {
      this.$router.push({name: 'crm-new-company'})
    },
  },
}
</script>
