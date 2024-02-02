<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'agent-act-index'}">Акты</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper">
      <div v-for="(act, key) in acts" :key="key" class="box mb-5">
        <div class="flex items-center border-b p-5">
          <h2 class="font-medium text-base mr-auto">
            Акт за {{ act.date }}
          </h2>

          <div v-if="act.is_paid" class="flex items-center text-green-700">
            <svg-round-success class="lucide w-4 h-4 mr-3"/>
            Оплачено
          </div>
        </div>
        <div class="grid grid-cols-12 gap-6 p-5">
          <div class="col-span-12 lg:col-span-4 2xl:col-span-3 flex flex-col lg:block  sm:border-r ">
            <div class="flex flex-col justify-center lg:items-start">
              <div class="truncate sm:whitespace-normal flex items-center">
                {{ BankAgreementTargetEnum.from(act.agreement_target).getTitle() }}
              </div>
              <div class="truncate sm:whitespace-normal flex items-center mt-2">
                <div class="text-slate-500 mr-3">КВ:</div>
                {{ act.sum | sum }} ₽
              </div>
              <div class="truncate sm:whitespace-normal flex items-center mt-2">
                <div class="text-slate-500 mr-3">Выдано заявок:</div>
                {{ act.count }}
              </div>
              <div class="truncate sm:whitespace-normal flex items-center  mt-2">
                <div class="text-slate-500 mr-3">На сумму:</div>
                {{ act.sum | sum }} ₽
              </div>
            </div>

          </div>
          <div class="col-span-12 lg:col-span-8 2xl:col-span-9 border-t lg:border-t-0 sm:px-5 pt-5 sm:pt-0">

            <a :href="downloadActUrl(act.id)" class="flex items-center mb-3">
              <div class="file mr-5">
                <a class="w-7 file__icon file__icon--directory"></a>
              </div>
              Акт
              <svg-download class="lucide w-4 h-4 ml-3"/>
            </a>
          </div>
        </div>
      </div>
      <template v-if="loading">
        <line-loader/>
      </template>
      <template v-if="acts.length === 0 && !loading">
        <yo-table-result-not-found
          :icon="'docs'"
          :message="'Ничего не нашли'"
        />
      </template>

      <div
        v-if="acts.length !== 0"
        class="flex flex-col sm:flex-row justify-space-between "
      >
        <yo-pagination
          v-model="page"
          :pageCount="pagination.lastPage"
          class="intro-y"
        />
        <yo-number-items-per-page
          v-model="itemsPerPage"
        />
      </div>

    </div>
  </div>
</template>

<script>
import AgentActsService from "@/js/api/AgentActsService";
import { localeSum } from '@app/util/helper';
import { mapGetters } from 'vuex';
import { TAX_SYSTEMS } from '@app/util/constants';
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import SvgRoundSuccess from "@app/components/svg/SvgRoundSuccess.vue";
import SvgKey from "@app/components/svg/SvgKey.vue";
import { BankAgreementTargetEnum } from "@/js/api/Enums/EnumList";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";

export default {
  name: 'Index',
  components: {
    YoNumberItemsPerPage,
    YoPagination,
    SvgKey,
    SvgRoundSuccess,
    SvgDownload, LineLoader, YoTableResultNotFound
  },

  filters: {
    sum: localeSum,
  },

  data() {
    return {
      BankAgreementTargetEnum,
      acts: [],
      page: 1,
      itemsPerPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      // Используется для подписания. Чтобы определить какая из сторон подписала акт
      side: 'agent',
      loading: false,
    }
  },

  computed: {
    ...mapGetters('user/agent', {agentTaxationSystem: 'taxationSystem'}),
  },

  async created() {
    await this.loadActs();
  },

  methods: {

    downloadActUrl(actId) {
      const endpoint = `/auth/agent/acts/${ actId }/download?t=${ Date.now() }`;
      return this.$server.downloadUrl(endpoint);
    },
    async loadActs() {
      this.loading = true;
      const result = await AgentActsService.getActs({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
      })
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
  watch: {
    'filter.month'() {
      if (!this.blockWatcher) {
        this.loadActs();
      }
    },
    'filter.year'() {
      if (!this.blockWatcher) {
        this.loadActs();
      }
    },
  },


};
</script>

<style lang="scss">
@import 'style';

</style>
