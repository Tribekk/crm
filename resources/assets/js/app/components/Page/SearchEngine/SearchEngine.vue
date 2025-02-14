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
      <div v-for="item in list">
        <router-link v-if="item.type === 'deal'" :to="{name:'crm-deal', params: {id: item.id}}">
          <search-engine-item :value="item" />
        </router-link>
        <router-link v-if="item.type === 'company'" :to="{name:'crm-company', params: {id: item.id}}">
          <search-engine-item :value="item" />
        </router-link>
        <router-link v-if="item.type === 'task'" :to="{name:'task', params: {id: item.id}}">
          <search-engine-item :value="item" />
        </router-link>
        <router-link v-if="item.type === 'comment'" :to="{name:'crm-deal', params: {id: item.id}}">
          <search-engine-item :value="item" />
        </router-link>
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
      limit: 4,
      debounce: _.debounce(this.search, 300, { trailing: true }),
    };
  },
  computed: {
    isEmpty() {
      return this.list.length === 0;
    }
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
    }
  },
};
</script>

<style lang="scss" scoped>
@import 'style';
</style>

