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
          <div class="form-group mb-4">
            <input
              v-model="filter.agentName"
              type="text"
              class="form-control w-full box px-2"
              placeholder="Поиск актов агента"
            >
          </div>
          <div v-for="(act, key) in items" :key="key" class="box mb-5">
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
              <div class="col-span-12 lg:col-span-6 flex flex-col lg:block  sm:border-r ">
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
              <div class="col-span-12 lg:col-span-6 border-t lg:border-t-0 sm:px-5 pt-5 sm:pt-0">
                <div class="row form-group">
                  <div class="col-4">
                    Акт
                  </div>
                  <div class="col-8 text-right">
                    <a :href="downloadActUrl(act.id)" class="self-vertical-align-middle">
                      <yo-button
                        :href="downloadActUrl(act.id)"
                        label="Скачать"
                        class-list="btn-outline-primary btn-sm"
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
                      class-list="btn-outline-primary btn-sm ml-2 self-vertical-align-middle"
                    />
                  </div>
                </div>
              </div>
            </div>
            <div class="items-center border-t p-5">
              <div>
                <input
                  v-if="canChangePaidStatus"
                  v-model="act.is_accepted"
                  @change="toggleAcceptedStatus(key)"
                  type="checkbox"
                  class="switch warning_background mr-4"
                  checked
                >
                Принято
                <small class="text-gray-400" v-if="act.is_accepted">
                  ({{ act.accepted | dateFormat }})
                </small>
              </div>
              <div class="mt-2">
                <input
                  v-if="canChangePaidStatus"
                  v-model="act.is_paid"
                  @change="togglePaidStatus(key)"
                  type="checkbox"
                  class="switch warning_background mr-4"
                  checked
                >
                Оплачено
                <small class="text-gray-400" v-if="act.is_paid">
                  ({{ act.paid_at | dateFormat }})
                </small>
              </div>
            </div>
          </div>
          <template v-if="loading">
            <line-loader class="intro-y"/>
          </template>
          <template v-if="items.length === 0 && !loading">
            <yo-table-result-not-found
              :icon="'docs'"
              :message="'Ничего не нашли'"
              class="intro-y"
            />
          </template>

          <yo-pagination
            v-if="items.length !== 0"
            v-model="page"
            :pageCount="pagination.lastPage"
            class="intro-y"
          />

          <activity-history-modal
            ref="modalActivity"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import {mapGetters} from 'vuex';
import {ru} from "date-fns/locale";
import {format, parseISO} from "date-fns";
import tableFilterMixin from "@app/mixins/table-filter";
import {localeMonthList, localeSum} from "@app/util/helper";
import Month from "../Filters/Month.vue";
import Year from "../Filters/Year.vue";
import Widgets from "./Widgets.vue";
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SvgTrash from "@app/components/svg/SvgTrash.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import SvgSearch from "@app/components/svg/SvgSearch.vue";
import SvgMoreHorizontal from "@app/components/svg/SvgMoreHorizontal.vue";
import SvgEdit from "@app/components/svg/SvgEdit.vue";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import SvgKey from "@app/components/svg/SvgKey.vue";
import SvgFileText from "@app/components/svg/SvgFileText.vue";
import SvgCirclePlus from "@app/components/svg/SvgCirclePlus.vue";
import AgentActsService from "@/js/api/Admin/AgentActsService";
import ActivityHistoryModal from "@app/components/Business/ActivityHistoryModal/Index.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import SvgRoundSuccess from "@app/components/svg/SvgRoundSuccess.vue";

export default {
  name: "Index",
  components: {
    SvgRoundSuccess,
    YoCheckbox,
    SvgCirclePlus,
    Modal,
    ActivityHistoryModal,
    SvgFileText,
    SvgTrash,
    Loader,
    SvgKey,
    SvgDownload,
    SvgEdit,
    SvgMoreHorizontal,
    SvgSearch,
    SvgRefresh,
    Year,
    Month,
    Widgets,
    LineLoader, YoTableResultNotFound, YoPagination
  },

  mixins: [tableFilterMixin],

  filters: {
    sum: localeSum,
    dateFormat(v) {
      if (!v) return '-';
      return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    },
    formatDateMountYear(value) {
      const monthYear = value.toString().split('.')
      const month = ru.localize.month(monthYear[0] - 1)
      return `${month} ${monthYear[1]}`
    },
  },
  data() {
    return {
      loading: false,
      filter: {
        agentName: null,
      },
      statistic: {
        actCount: 0,
        countBids: 0,
        sumAgentCommission: 0,
        sumBids: 0
      },
    }
  },
  async created() {
    this.blockWatcher = true;
    const localFilter = JSON.parse(localStorage.getItem(this.cacheName + '.filter'));
    this.filter.agentName = localFilter?.agentName || this.filter.agentName;
    await this.loadActs();
    this.blockWatcher = false;
  },
  computed: {
    ...mapGetters('user', ['hasPermission']),
    canChangePaidStatus() {
      return this.hasPermission('agent-acts.update-paid');
    },
    cacheName() {
      return `agent-acts-${this.type}`;
    },
    currentYear() {
      return new Date().getFullYear();
    },
    currentMonth() {
      return new Date().getMonth() + 1;
    },
  },
  methods: {
    downloadActUrl(actId) {
      const endpoint = `/api/acts/${actId}/download?t=${Date.now()}`;
      return this.$server.downloadUrl(endpoint);
    },
    async loadActs() {
      this.loading = true;
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      // this.loadStatistic();
      const result = await AgentActsService.getActs({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
        filter: this.filter,
        sort: this.sort,
      });
      if (result) {
        this.items = result.items;
      }
      this.afterActsLoad(result);
      this.loading = false;
    },
    afterActsLoad(response) {
      this.pagination = {
        total: response.total,
        lastPage: response.lastPage,
      };
    },
    async generate(index) {
      this.loading = true;
      const result = await AgentActsService.generate(this.items[index].id);
      this.loading = false;
      if (!result) {
        this.$toast.error('При генерации акта произошла ошибка');
        return;
      }
      this.$toast.success('Акт успешно сгенерирован');
      this.items.splice(index, 1, result);
    },
    async toggleAcceptedStatus(index) {
      this.$loader.show();
      try {
        await AgentActsService.toggleAcceptedStatus(this.items[index].id)
        this.$toast.success('Статус изменен');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },
    async togglePaidStatus(index) {
      this.$loader.show();
      try {
        await AgentActsService.togglePaidStatus(this.items[index].id)
        this.$toast.success('Статус оплаты изменен');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },
  },
  watch: {
    'filter.agentName'() {
      this.delayedSearchResult()
    },
  },

}
</script>

