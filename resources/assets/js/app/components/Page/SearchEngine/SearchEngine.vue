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
      <search-engine-item
        v-for="item in deals"
        @click="toDeal(item)"
        class="cursor-pointer"
        :value="item"
      />
      <div v-if="deals.length > 0" class="text-right">
        <button @click="allDeals" class="p-4 text-decoration-underline cursor-pointer">
          все сделки
        </button>
      </div>
      <search-engine-item
        v-for="item in companies"
        @click="toCompany(item)"
        class="cursor-pointer"
        :value="item"
      />
      <div v-if="companies.length > 0" class="text-right">
        <button @click="allCompanies" class="p-4 text-decoration-underline cursor-pointer">
          все компании
        </button>
      </div>
      <search-engine-item
        v-for="item in tasks"
        @click="toTask(item)"
        class="cursor-pointer"
        :value="item"
      />
      <div v-if="tasks.length > 0" class="text-right">
        <button @click="allTasks" class="p-4 text-decoration-underline cursor-pointer">
          все задачи
        </button>
      </div>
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
  },
};
</script>

<style lang="scss" scoped>
@import 'style';
</style>

