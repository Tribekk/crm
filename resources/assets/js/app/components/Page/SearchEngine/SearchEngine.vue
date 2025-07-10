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
      <div v-for="item in deals">
        <router-link :to="{name: 'crm-deal', params: {id: item.id}}" @click.native="clear">
          <search-engine-item
            class="cursor-pointer"
            :value="item"
          />
        </router-link>
      </div>
      <div v-if="deals.length > 0" class="text-right">
        <router-link
          :to="{name: 'crm-deals', query: {search: this.text.trim()}}"
          @click.native="clear"
          class="p-4 text-decoration-underline cursor-pointer"
        >
          все сделки
        </router-link>
      </div>
      <template v-for="item in companies">
        <div class="flex items-center justify-space-between">
          <router-link :to="{name: 'crm-company', params: {id: item.id}}" @click.native="clear">
            <search-engine-item
              class="cursor-pointer"
              :value="item"
            />
          </router-link>
          <div class="text-right">
            <button
              @click="createDeal(item)"
              class="btn btn-sm btn-primary ml-2"
              v-tooltip='`Создать сделку для "${item.title}"`'
            >
              создать сделку
            </button>
          </div>
        </div>
      </template>
      <div v-if="companies.length > 0" class="text-right">
        <router-link
          :to="{name: 'crm-companies', query: {search: this.text.trim() }}"
          @click.native="clear"
          class="p-4 text-decoration-underline cursor-pointer"
        >
          все компании
        </router-link>
      </div>
      <div v-for="item in tasks">
        <router-link :to="{name: 'task', params: {id: item.id}}" @click.native="clear">
          <search-engine-item
            class="cursor-pointer"
            :value="item"
          />
        </router-link>
      </div>
      <div v-if="tasks.length > 0" class="text-right">
        <router-link
          :to="{name: 'tasks', query: {search: this.text.trim() }}"
          @click.native="clear"
          class="p-4 text-decoration-underline cursor-pointer"
        >
          все задачи
        </router-link>
      </div>
      <template v-for="item in brokers">
        <div class="flex items-center">
          <router-link :to="{name: 'broker-company', params: {id: item.id}}" @click.native="clear">
            <search-engine-item
              class="cursor-pointer"
              :value="item"
            />
          </router-link>
          <button
              @click="createDealByBroker(item)"
              class="btn btn-sm btn-primary ml-2"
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
    async createDeal(item) {
      this.$loader.show()
      const company = await CrmCompanyService.getCompany(item.id);
      this.$loader.hide()
      await this.$router.push({
        name: 'crm-deal-create',
        params: {company}
      })
      this.clear()
    },
    async createDealByBroker(item) {
      this.$loader.show()
      this.$server.get('/company/broker/' + item.id).then(response => {
        const entity = {
            address: response.data?.data?.address?.str ?? null,
            brokerId: response.data?.data?.brokerId ?? null,
            director: response.data?.data?.director ?? {},
            founders: response.data?.data?.founders ?? [],
            fullName: response.data?.data?.fullName ?? null,
            shortName: response.data?.data?.shortName ?? null,
            inn: response.data?.data?.inn ?? null,
            kpp: response.data?.data?.kpp ?? null,
            ogrn: response.data?.data?.ogrn ?? null,
            registrationDate: response.data?.data?.registrationDate ?? null,
        };
        this.$router.push({
          name: 'crm-deal-create',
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

