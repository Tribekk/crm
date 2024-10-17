<template>
  <div class="content">
<!--    <smart-filter-->
<!--      @change="filterChange"-->
<!--      :list="filterList"-->
<!--      :disabled="isTaskListLoading"-->
<!--      ref="smartFilter"-->
<!--      name="crm.tasks"-->
<!--    />-->
    <div class="py-4 pr-2 mt-6">
      <template v-if="!loading">
        <div class="overflow-x-auto px-2">
          <table class="table table-report table-agents max-md:table-adaptive sm:mt-2">
            <thead>
            <tr>
              <th>
                Наименование
              </th>
              <th>
                ИНН
              </th>
              <th>
                ОГРН
              </th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(company) in companies" @click="openCompany(company)" class="cursor-pointer">
              <td>
                {{ company.entity.fullName }}
              </td>
              <td>
                {{ company.entity.inn }}
              </td>
              <td>
                {{ company.entity.ogrn }}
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

export default {
  name: "Companies",
  data() {
    return {
      companies: [],
      loading: false,
      filter: [],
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
      loadTasksDebounced: _.debounce(this.loadCompanies, 150, {trailing: true})
    };
  },
  components: {
    YoNumberItemsPerPage, YoPagination, LineLoader
  },
  filters: {
    dateTimeFilter
  },
  async mounted() {
    this.page = parseInt(localStorage.getItem('crm.companies.page') ?? this.page, 10);
    this.perPage = parseInt(localStorage.getItem('crm.companies.perPage') ?? this.perPage, 10);
    await this.loadCompanies()
  },
  methods: {
    async loadCompanies() {
      this.loading = true;
      const response = await CrmCompanyService.companies(this.filter, this.page, this.perPage, this.sort);
      this.companies = response.items ?? [];
      this.pagination = {
        total: response.total,
        lastPage: response.lastPage
      };
      this.loading = false;
    },
    pageChange(value) {
      this.loadCompanies();
      localStorage.setItem('crm.companies.page', value);
    },
    perPageChange(value) {
      this.page = 1;
      this.loadCompanies();
      localStorage.setItem('crm.companies.perPage', value);
      localStorage.setItem('crm.companies.page', this.page);
    },
    openCompany(company) {
      this.$router.push({name: 'crm-company', params: {id: company.id}})
    },
  },
}
</script>
