<template>
  <div class="content">
    <div class="content-wrapper">
      <div v-for="(act, key) in acts" :key="key" class="box mb-5">
        <div class="flex items-center border-b p-5">
          <h2 class="font-medium text-base mr-auto">
            Акт за {{ act.date }}
          </h2>
          <div v-if="act.is_paid" class="flex items-center text-green-700">
            <svg-round-success class="lucide w-4 h-4 mr-3"/>
            Оплачен {{ act.paid_at | dateFormat }}
          </div>
          <div v-else-if="act.accepted" class="flex items-center text-green-700">
            <svg-round-success class="lucide w-4 h-4 mr-3"/>
            Утвержден {{ act.accepted | dateFormat }}
          </div>
        </div>
        <div class="grid grid-cols-12 gap-6 p-5">
          <div class="col-span-12 lg:col-span-5 flex flex-col lg:block  sm:border-r ">
            <div class="flex flex-col justify-center lg:items-start">
              <div class="truncate sm:whitespace-normal flex items-center mt-2">
                <div class="text-slate-500 mr-3">КВ:</div>
                {{ act.commission | sum }} ₽
              </div>
              <div v-if="act.commission_tax" class="truncate sm:whitespace-normal flex items-center mt-2">
                <div class="text-slate-500 mr-3">В т.ч. НДС:</div>
                {{ act.commission_tax | sum }} ₽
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
          <div class="col-span-12 lg:col-span-7 border-t lg:border-t-0 sm:px-5 pt-5 sm:pt-0">
            <div class="row form-group">
              <div class="col-4">
                Акт
              </div>
              <div class="col-8 text-right">
                <a :href="downloadActUrl(act.id)" class="self-vertical-align-middle">
                  <yo-button
                    :href="downloadActUrl(act.id)"
                    label="Скачать"
                    class-list="btn-outline-primary btn-sm mb-1"
                  >
                    <template #before-icon>
                      <svg-download class="lucide w-4 h-4 mr-3"/>
                    </template>
                  </yo-button>
                </a>
                <yo-button
                  v-if="!act.accepted"
                  @click="generate(key)"
                  label="Генерировать"
                  class-list="btn-outline-primary btn-sm ml-2 self-vertical-align-middle mb-1"
                />
              </div>
            </div>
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
import {localeSum} from '@app/util/helper';
import {mapGetters} from 'vuex';
import {TAX_SYSTEMS} from '@app/util/constants';
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import SvgRoundSuccess from "@app/components/svg/SvgRoundSuccess.vue";
import SvgKey from "@app/components/svg/SvgKey.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoFile from "@app/components/_ui/YoFile.vue";
import {format, parseISO} from "date-fns";

export default {
  name: 'Index',
  components: {
    YoFile,
    YoNumberItemsPerPage,
    YoPagination,
    SvgKey,
    SvgRoundSuccess,
    SvgDownload, LineLoader, YoTableResultNotFound
  },

  filters: {
    sum: localeSum,
    dateFormat(v) {
      if (!v) return '-';
      return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    },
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

  computed: {
    ...mapGetters('user/agent', {agentTaxationSystem: 'taxationSystem'}),
  },

  async created() {
    await this.loadActs();
  },

  methods: {
    downloadActUrl(actId) {
      const endpoint = `/api/auth/agent/acts/${actId}/download?t=${Date.now()}`;
      return this.$server.downloadUrl(endpoint);
    },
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
    async generate(index) {
      this.loading = true;
      const result = await AgentActsService.generate(this.acts[index].id);
      this.loading = false;
      if (!result) {
        this.$toast.error('При генерации акта произошла ошибка');
        return;
      }
      this.$toast.success('Акт успешно сгенерирован');
      this.acts.splice(index, 1, result);
    },
  },
};
</script>

<style lang="scss">
@import 'style';
</style>
