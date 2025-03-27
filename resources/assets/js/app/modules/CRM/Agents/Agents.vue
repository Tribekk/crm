<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Мои агенты</h1>
      </div>
      <div class="text-right">
        <yo-button
          label="Добавить агента"
          @click="create"
        />
      </div>
    </div>
    <div class="row form-group items-center my-4">
      <div class="col-6">
        <div class="flex justify-space-between items-center">
          <input
            v-model="filter.search"
            autocomplete="off"
            class="form-control w-full box _md_small mr-2"
            placeholder="Быстрый поиск по наименованию компании, ИНН, ФИО агента"
            type="text"
            @input="debounced"
          >
          <yo-button
            :disabled="!filter.search"
            class="btn btn-sm mr-4"
            label="Очистить"
            @click="searchFilterClear"
          />
        </div>
      </div>
    </div>
    <div class="py-4 pr-2 mt-6">
      <div class="overflow-x-auto px-2">
        <table class="table table-report table-agents max-md:table-adaptive sm:mt-2">
          <thead>
          <tr>
            <th-sort :sort="sort" @sort="onSort" name="entities.short_name" label="Наименование" />
            <th-sort :sort="sort" @sort="onSort" name="entities.inn" label="ИНН" />
            <th-sort :sort="sort" @sort="onSort" name="last_name" label="Фамилия" />
            <th-sort :sort="sort" @sort="onSort" name="first_name" label="Имя" />
            <th-sort :sort="sort" @sort="onSort" name="birth_date" label="Дата рождения" />
          </tr>
          </thead>
          <tbody>
          <tr v-for="(agent) in agents" class="cursor-pointer" @click="show(agent)">
            <td>
              {{ agent.entity.short_name }}
            </td>
            <td>
              {{ agent.entity.inn }}
              <i
                v-if="agent.entity.inn"
                v-clipboard="() => agent.entity.inn"
                v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                v-tooltip="{content:'Скопировать ИНН'}"
                class="pi pi-copy text-gray-400 cursor-pointer"
                @click.prevent
              />
            </td>
            <td>
              {{ agent.last_name }}
            </td>
            <td>
              {{ agent.first_name }}
            </td>
            <td>
              {{ agent.birth_date | dateFormat }}
            </td>
          </tr>
          </tbody>
        </table>
      </div>
      <div class="flex flex-col sm:flex-row justify-space-between mb-2">
        <yo-pagination
          v-model="page"
          :pageCount="pagination.lastPage"
          class="intro-y"
          @input="pageChange"
        />
        <yo-number-items-per-page
          v-model="perPage"
          @input="perPageChange"
        />
      </div>
    </div>
  </div>
</template>
<script>
import _ from 'lodash';
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import {integerStorage, objectStorage} from "@/js/api/utils/storage";
import ApiAgentService from "@/js/api/AgentService";
import ThSort from "@/js/api/components/Table/ThSort.vue";
import {dateFormat} from "@/js/api/filters/filters";

export default {
  name: "Agents",
  data() {
    return {
      agents: [],
      filter: {
        search: null,
      },
      sort: {
        direction: 'asc',
        column: 'entities.short_name',
      },
      page: 1,
      perPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      debounced: _.debounce(this.loadAgents, 150, {trailing: true}),
    };
  },
  filters: {
    dateFormat
  },
  components: {
    ThSort,
    YoNumberItemsPerPage,
    YoPagination,
  },
  async mounted() {
    this.page = integerStorage('crm.agents.page', this.page)
    this.perPage = integerStorage('crm.agents.perPage', this.perPage)
    this.sort = objectStorage('crm.agents.sort', this.sort)
    this.filter = objectStorage('crm.agents.filter', this.filter)
    await this.loadAgents()
  },
  methods: {
    async loadAgents() {
      this.$loader.show();
      const response = await ApiAgentService.getByCriteria(
        this.filter,
        this.sort,
        this.page,
        this.perPage
      )
      this.agents = response.items ?? [];
      this.pagination = {
        total: response.total,
        lastPage: response.lastPage
      };
      this.$loader.hide();
      if (this.page > this.pagination.lastPage) {
        this.page = 1
        localStorage.setItem('crm.agents.page', this.page)
        await this.loadAgents()
      }
    },
    show(agent) {
      this.$router.push({name: 'agent', params: {id: agent.id} })
    },
    create() {
      this.$router.push({name: 'create-agent'})
    },
    pageChange(value) {
      this.debounced();
      localStorage.setItem('crm.agents.page', value);
    },
    perPageChange(value) {
      this.page = 1
      this.debounced()
      localStorage.setItem('crm.agents.perPage', value)
      localStorage.setItem('crm.agents.page', this.page)
    },
    searchFilterChange() {
      localStorage.setItem('crm.agents.page', this.page)
      this.debounced()
    },
    searchFilterClear() {
      this.filter = {search: null}
      this.debounced()
    },
    onSort(column, direction) {
      this.sort = { column, direction };
      this.debounced()
    },
  },
}
</script>
