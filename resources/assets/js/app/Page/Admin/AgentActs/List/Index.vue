<template>
  <div class="content">

    <div class="content-wrapper content_lg-width">
      <!--      <div class="row mt-2 mb-4">-->
      <!--        <div class="col-12">-->
      <!--          <widgets :statistic="statistic"/>-->
      <!--        </div>-->
      <!--      </div>-->
      <div class="grid grid-cols-12 gap-6 mt-8">
        <div class="col-span-12 lg:col-span-9">
          <agent-acts-filter @change="filterOnChange" />
          <agent-acts :acts="acts" />
          <template v-if="loading">
            <line-loader class="intro-y"/>
          </template>
          <template v-if="acts.length === 0 && !loading">
            <yo-table-result-not-found
              :icon="'docs'"
              :message="'Ничего не нашли'"
              class="intro-y"
            />
          </template>
          <yo-pagination
            v-if="acts.length !== 0"
            v-model="page"
            :pageCount="pagination.lastPage"
            class="intro-y"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import Widgets from "./Widgets.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import AgentActsService from "@/js/api/Admin/AgentActsService";
import AgentActsFilter from "@app/Page/Admin/AgentActs/List/AgentActsFilter.vue";
import AgentActs from "@app/Page/Admin/AgentActs/List/AgentActs.vue";

export default {
  name: "Index",
  components: {
    AgentActs,
    AgentActsFilter,
    Loader,
    Widgets,
    LineLoader,
    YoTableResultNotFound,
    YoPagination
  },
  data() {
    return {
      acts: [],
      loading: false,
      statistic: {
        actCount: 0,
        countBids: 0,
        sumAgentCommission: 0,
        sumBids: 0
      },
      page: 1,
      itemsPerPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
    }
  },
  methods: {
    filterOnChange(filter) {
      this.loadActs(filter);
    },
    async loadActs(filter) {
      this.loading = true;
      const result = await AgentActsService.getActs({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
        filter,
        sort: this.sort,
      });
      this.loading = false;
      if (!result) {
        return;
      }
      this.acts = result.items;
      this.pagination = {
        total: result.total,
        lastPage: result.lastPage,
      };
    },
  },
}
</script>

