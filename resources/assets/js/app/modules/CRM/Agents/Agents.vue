<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Мои агенты</h1>
      </div>
      <div v-if="$store.getters['user/hasPermission']('agent.write')" class="text-right">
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
            <th-sort :sort="sort" @sort="onSort" name="name" label="Наименование" />
            <th-sort :sort="sort" @sort="onSort" name="fio" label="Контакт" />
            <th-sort :sort="sort" @sort="onSort" name="contact_phone" label="Телефон" />
          </tr>
          </thead>
          <tbody>
          <tr v-for="(agent) in agents" class="cursor-pointer" @click="show(agent)">
            <td>
              {{ agent.name }}
              <div v-if="agent.entity.inn" class="text-sm text-gray-400 mt-2">
                ИНН {{ agent.entity.inn }}
                <i
                  v-if="agent.entity.inn"
                  v-clipboard="() => agent.entity.inn"
                  v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                  v-tooltip="{content:'Скопировать ИНН'}"
                  class="pi pi-copy text-gray-400 cursor-pointer"
                  @click.prevent
                />
              </div>
            </td>
            <td>
              {{ agent.last_name }} {{ agent.first_name }} {{ agent.middlename }}
            </td>
            <td>
              {{ agent.contact_phone }}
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
import {integerStorage, objectStorage, remember} from "@/js/api/utils/storage";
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
        column: 'name',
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
        remember('crm.agents.page', this.page)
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
      remember('crm.agents.page', value);
    },
    perPageChange(value) {
      this.page = 1
      this.debounced()
      remember('crm.agents.perPage', value)
      remember('crm.agents.page', this.page)
    },
    searchFilterChange() {
      remember('crm.agents.page', this.page)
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
