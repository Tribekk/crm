<template>
  <div class="search-engine">
    <div class="box">
      <input
        v-model="text"
        @input="debounce"
        type="text"
        class="form-control"
        placeholder="Поиск по базе компаний, сделок, задач"
      />
    </div>
    <div v-if="loaded" class="search-engine-result box mt-2 p-2">
      <button class="pi pi-times search-engine-closed" v-tooltip="'Закрыть'" @click="clear" />
      <div v-for="item in deals" @click="toDeal(item)">
        <search-engine-item
          class="cursor-pointer"
          :value="item"
        />
      </div>
      <div v-if="deals.length > 0" class="text-right">
        <button @click="allDeals" class="p-4 text-decoration-underline cursor-pointer">
          все сделки
        </button>
      </div>
      <template v-for="item in companies">
        <div>
          <div @click="toCompany(item)">
            <search-engine-item
              class="cursor-pointer"
              :value="item"
            />
          </div>
          <div class="text-right">
            <button
              v-if="hasCrmBoards"
              @click="createDeal(item)"
              class="btn btn-sm ml-2"
              v-tooltip='`Создать сделку для "${item.title}"`'
            >
              создать сделку
            </button>
          </div>
        </div>
      </template>
      <div v-if="companies.length > 0" class="text-right">
        <button @click="allCompanies" class="p-4 text-decoration-underline cursor-pointer">
          все компании
        </button>
      </div>
      <div v-for="item in tasks" @click="toTask(item)">
        <search-engine-item
          class="cursor-pointer"
          :value="item"
        />
      </div>
      <div v-if="tasks.length > 0" class="text-right">
        <button @click="allTasks" class="p-4 text-decoration-underline cursor-pointer">
          все задачи
        </button>
      </div>
      <template v-for="item in brokers">
        <div class="flex items-center">
          <div @click="toBroker(item)">
            <search-engine-item
              class="cursor-pointer"
              :value="item"
            />
          </div>
          <button
              v-if="hasCrmBoards"
              @click="createDealByBroker(item)"
              class="btn btn-sm ml-2"
              v-tooltip='`Создать сделку для "${item.title}"`'
          >
            создать сделку
          </button>
        </div>
      </template>
      <div v-if="isEmpty" class="text-gray-400 p-3">
        ничего не найдено
      </div>
    </div>
    <div v-if="loaded" class="search-engine-wrapper" @click="clear"></div>
  </div>
</template>

<script>

import CrmSearchEngineService from "@/js/api/CRM/CrmSearchEngineService";
import _ from "lodash";
import SearchEngineItem from "@app/components/Page/SearchEngine/SearchEngineItem.vue";
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";
import {mapGetters} from "vuex";

export default {
  name: 'SearchEngine',
  components: {SearchEngineItem},
  data() {
    return {
      list: [],
      loaded: false,
      text: null,
      limit: 5,
      debounce: _.debounce(this.search, 300, { trailing: true }),
    };
  },
  computed: {
    ...mapGetters({
      crmBoards: 'crmBoards',
    }),
    hasCrmBoards() {
      return this.crmBoards.length > 0;
    },
    isEmpty() {
      return this.list.length === 0;
    },
    deals() {
      return this.list.filter(item => item.type === 'deal');
    },
    companies() {
      return this.list.filter(item => item.type === 'company');
    },
    tasks() {
      return this.list.filter(item => item.type === 'task');
    },
    brokers() {
      return this.list.filter(item => item.type === 'broker');
    },
  },
  methods: {
    async search() {
      if (!this.text) return
      this.loaded = false
      this.list = await CrmSearchEngineService.search({
        search: this.text,
        limit: this.limit
      })
      this.loaded = true
      document.body.classList.add('no-scroll')
    },
    clear() {
      this.text = null;
      this.list = [];
      this.loaded = false;
      document.body.classList.remove('no-scroll')
    },
    toDeal(item) {
      this.$router.push({name: 'crm-deal', params: {id: item.id}})
      this.clear();
    },
    allDeals() {
      this.$router.push({name: 'crm-deals', query: {search: this.text.trim() }})
      this.clear();
    },
    toCompany(item) {
      this.$router.push({name: 'crm-company', params: {id: item.id}})
      this.clear();
    },
    allCompanies() {
      this.$router.push({name: 'crm-companies', query: {search: this.text.trim() }})
      this.clear();
    },
    toTask(item) {
      this.$router.push({name: 'task', params: {id: item.id}})
      this.clear();
    },
    allTasks() {
      this.$router.push({name: 'tasks', query: {search: this.text.trim() }})
      this.clear();
    },
    toBroker(item) {
      this.$router.push({name: 'broker-company', params: {id: item.id}})
      this.clear();
    },
    async createDeal(item) {
      this.$loader.show()
      const company = await CrmCompanyService.getCompany(item.id);
      this.$loader.hide()
      await this.$router.push({
        name: 'crm-new-deal',
        query: {boardId: this.crmBoards[0].id},
        params: {company}
      })
      this.clear()
    },
    async createDealByBroker(item) {
      this.$loader.show()
      this.$server.get('/company/broker/' + item.id).then(response => {
        const entity = response.data.data;
        this.$router.push({
          name: 'crm-new-deal',
          query: {boardId: this.crmBoards[0].id},
          params: {company: {entity}}
        })
      }).finally(() => this.$loader.hide());
      this.clear()
    },
  },
};
</script>

<style lang="scss" scoped>
@import 'style';
</style>

