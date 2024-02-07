<template>
  <div class="content">
    <div class="content-wrapper">
      <agent-acts :acts="acts" />
      <template v-if="loading">
        <line-loader/>
      </template>
      <template v-if="acts.length === 0 && !loading">
        <yo-table-result-not-found :icon="'docs'" :message="'Ничего не нашли'"/>
      </template>
      <div v-if="acts.length !== 0" class="flex flex-col sm:flex-row justify-space-between ">
        <yo-pagination
          v-model="page"
          :pageCount="pagination.lastPage"
          class="intro-y"
        />
        <yo-number-items-per-page v-model="itemsPerPage"/>
      </div>
    </div>
  </div>
</template>

<script>
import AgentActsService from "@/js/api/AgentActsService";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import AgentActs from "@app/Page/AgentAct/AgentActs.vue";

export default {
  name: 'Index',
  components: {
    AgentActs,
    YoNumberItemsPerPage,
    YoPagination,
    LineLoader,
    YoTableResultNotFound
  },
  data() {
    return {
      acts: [],
      page: 1,
      itemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      loading: false,
    }
  },
  async created() {
    await this.loadActs();
  },
  methods: {
    async loadActs() {
      this.loading = true;
      const result = await AgentActsService.getActs({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
      });
      if (result) {
        this.acts = result.items;
        this.pagination = {
          total: result.total,
          lastPage: result.lastPage,
        };
      }
      this.loading = false;
    },
  },
};
</script>

<style lang="scss">
@import 'style';
</style>
