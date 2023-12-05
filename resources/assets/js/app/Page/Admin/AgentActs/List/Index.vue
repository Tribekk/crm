<template>
  <div class="content">

    <div class="content-wrapper content_lg-width">
      <div class="row mt-2 mb-4">
        <div class="col-12">
          <widgets :statistic="statistic"/>
        </div>
      </div>

      <div class="grid grid-cols-12 gap-6 mt-8">
        <div class="col-span-12 lg:col-span-3">
          <h2 class="intro-y text-lg font-medium mr-auto mt-2">
            {{ this.lastSelectedMonthTitle }}
          </h2>
          <div class="intro-y box bg-gray p-5 mt-6">
            <div class="mt-2">
              <yo-checkbox
                v-model="filter.isCustomPeriod"
                class="mt-3 mb-3"
                label="Выбрать период"
                @input="setDataRangeDefault"
              />

              <template v-if="!filter.isCustomPeriod">
                <month
                  v-model.number="filter.month"
                  :with-all-option="true"
                  :disabled="filter.year === null"
                />

                <year
                  v-model.number="filter.year"
                  class="mt-2"
                  :with-all-option="true"
                />
              </template>

              <template v-if="filter.isCustomPeriod">
                <div class="flex">
                  <month
                    v-model.number="filter.dateRange.fromMonth"
                    class="mr-3 flex-1"
                    label="с"
                    @input="checkValuesDataRange"
                  />

                  <year
                    v-model.number="filter.dateRange.fromYear"
                    class="mt-6"
                    label=""
                    @input="checkValuesDataRange"
                  />
                </div>

                <div class="flex">
                  <month
                    v-model.number="filter.dateRange.toMonth"
                    class="mr-3 flex-1"
                    label="по"
                    @input="checkValuesDataRange"
                  />

                  <year
                    v-model.number="filter.dateRange.toYear"
                    class="mt-6"
                    label=""
                    @input="checkValuesDataRange"
                  />
                </div>

                <button
                  @click="applyDataRangeFilter"
                  class="btn btn-primary shadow-md w-full mt-3"
                >
                  Применить
                </button>
              </template>

              <div class="form-group mt-2">
                <label>Организация</label>
                <select
                  v-model="filter.type"
                  class="form-select"
                >
                  <option value="ALL">Все</option>
                  <option value="INTEGRATOR">Интегратор</option>
                  <option value="INTEGRATOR_M">Интегратор М</option>

                </select>
              </div>
              <label class="flex items-center mt-2 py-2 rounded-md font-medium cursor-pointer">
                <input
                  v-model="filter.paid"
                  type="checkbox"
                  class="mr-4"
                >
                Оплаченные
              </label>

              <label class="flex items-center py-2 rounded-md font-mediumcursor-pointer">
                <input
                  v-model="filter.signed"
                  type="checkbox"
                  class="mr-4"
                >
                Подписанные
              </label>

              <label class="flex items-center py-2 rounded-md font-mediumcursor-pointer">
                <input
                  v-model="filter.unsigned"
                  type="checkbox"
                  class="mr-4"
                >
                Неподписанные
              </label>

              <label v-if="$store.getters['user/hasPermission']('agent-acts.show-empty')"
                     class="flex items-center py-2 rounded-md font-mediumcursor-pointer">
                <input
                  v-model="filter.empty"
                  type="checkbox"
                  class="mr-4"
                >
                Нулевые акты
              </label>

              <div
                v-if="issetFilter"
                @click="resetFilter"
                class="btn btn-outline-pending text-slate-600 w-full mt-1"
              >
                <svg-trash class="lucide w-4 h-4 mr-2"/>
                Очистить фильтр
              </div>
            </div>
          </div>

          <button
            v-if="canGenerateActsRange"
            @click="confirmFilteredActsGenerate"
            class="btn btn-primary shadow-md w-full mt-3"
            :disabled="filter.isCustomPeriod"
            v-tooltip="filter.isCustomPeriod ? 'Не доступно, если выбран период' : null"
          >
            <svg-refresh class="lucide w-4 h-4 mr-2"/>
            Сгенерировать
          </button>

          <template v-if="canHideActs && filter.month && filter.year">
            <button
              v-if="currentMonthHiddenForAgents"
              @click="toggleMonthHidden"
              class="btn btn-outline-success text-slate-600 w-full mt-3"
            >
              Открыть {{ lastSelectedMonthTitle }}
            </button>
            <button
              v-else
              @click="toggleMonthHidden"
              class="btn btn-outline-pending text-slate-600 w-full mt-3"
            >
              Скрыть {{ lastSelectedMonthTitle }}
            </button>
          </template>

          <button
            v-if="canCreateAct"
            @click="$refs.addActModal.show()"
            class="btn btn-success shadow-md w-full mt-3"
          >
            <svg-circle-plus class="lucide w-4 h-4 mr-2"/>
            Добавить акт
          </button>

        </div>
        <div class="col-span-12 lg:col-span-9">

          <div class="intro-y flex flex-col-reverse sm:flex-row items-center">
            <div class="w-full sm:w-auto relative mr-auto mt-3 sm:mt-0">
              <input
                v-model="filter.agentName"
                type="text"
                class="form-control w-full sm:w-64 box px-10"
                placeholder="Поиск агента "
              >
              <svg-search class="lucide w-4 h-4 absolute my-auto inset-y-0 ml-3 left-0 z-10 text-slate-500"/>
            </div>
            <div class="w-full sm:w-auto flex">
              <button
                v-if="canSignActs"
                @click="signSelectedActs"
                class="btn btn-primary shadow-md mr-2"
              >
                Подписать выбранные
              </button>
            </div>
          </div>

          <div v-for="(act, key) in items" :key="key" class="intro-y box mt-5">
            <loader v-if="act.generated"/>
            <div class="flex items-center border-b p-5">
              <div class="flex mr-auto">
                <label class="flex items-center font-medium text-base">
                  <input
                    v-model="selectedActs"
                    :value="act.id"
                    type="checkbox"
                    class="mr-3"
                  >
                  {{ act.agent.shortName }}
                </label>
              </div>
              <div class="dropdown ml-auto">

                <v-dropdown :placement="'bottom-end'">
                  <a class="dropdown-toggle w-5 h-5 block">
                    <svg-more-horizontal class="lucide w-5 h-5 text-slate-500 cursor-pointer"/>
                  </a>
                  <template #popper>
                    <div class="dropdown-menu">
                      <div class="dropdown-content">
                        <a
                          v-if="canRefreshAct"
                          @click="refreshAct(act.id, key)"
                          title="Сгенерировать акт заново"
                          class="dropdown-item"
                        >
                          <svg-refresh class="lucide w-4 h-4 mr-2"/>
                          Перегенерировать
                        </a>
                        <a
                          @click="$refs.editAct.show(act)"
                          title="Сгенерировать акт заново"
                          class="dropdown-item"
                        >
                          <svg-edit class="lucide w-4 h-4 mr-2"/>
                          Редактировать
                        </a>
                        <a
                          v-if="$store.getters['user/hasPermission'](['log-users.read'])"
                          @click="$refs.modalActivity.show(act.id, 'App\\Models\\AgentAct')"
                          title="История акта"
                          class="dropdown-item"
                        >
                          <svg-file-text class="lucide w-4 h-4 mr-2"/>
                          История
                        </a>
                      </div>
                    </div>
                  </template>
                </v-dropdown>
              </div>
            </div>
            <div class="grid grid-cols-12 gap-6 p-5">
              <div class="col-span-12 lg:col-span-4 2xl:col-span-3 flex lg:block  border-r ">
                <div class="flex flex-col justify-center items-center lg:items-start">
                  <div class="truncate sm:whitespace-normal flex items-center mt-2">
                    <div class="text-slate-500 mr-3">Период:</div>
                    <span class="capitalize">{{ act.date | formatDateMountYear }}</span>
                  </div>
                  <div class="truncate sm:whitespace-normal flex items-center mt-2">
                    <div class="text-slate-500 mr-3">КВ:</div>
                    {{ act.commission | sum }} ₽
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
              <div class="grid col-span-12 lg:col-span-8 2xl:col-span-9">
                <div class="col-span-12 lg:col-span-6 2xl:col-span-7 border-t lg:border-t-0 px-5">

                  <div class="flex items-center mb-3">
                    <div class="file mr-5">
                      <a :href="actUrl(act.id)" target="_blank" class="w-6 file__icon file__icon--directory"></a>
                    </div>
                    <a :href="actUrl(act.id)" class="flex items-center text-inherit">
                      Акт
                      <svg-download class="lucide w-4 h-4 ml-3"/>
                    </a>
                  </div>

                  <div class="flex items-center mb-3">
                    <div class="file mr-5">
                      <a :href="paymentInvoiceUrl(act.id)" target="_blank"
                         class="w-6 file__icon file__icon--directory"></a>
                    </div>

                    <a :href="paymentInvoiceUrl(act.id)" class="flex items-center text-inherit">
                      Счет
                      <svg-download class="lucide w-4 h-4 ml-3"/>
                    </a>
                  </div>

                  <div v-if="actShouldHaveInvoice(act)" class="flex items-center">
                    <div class="file mr-5">
                      <a :href="invoiceUrl(act.id)" target="_blank" class="w-6 file__icon file__icon--directory"></a>
                    </div>

                    <a :href="invoiceUrl(act.id)" target="_blank" class="flex items-center">
                      Счет-фактура
                      <svg-download class="lucide w-4 h-4 ml-3"/>
                    </a>
                  </div>
                </div>

                <div class="col-span-12 lg:col-span-6 2xl:col-span-5 border-t lg:border-t-0 px-5">

                  <div class="flex items-center">
                    <input
                      v-if="canChangePaidStatus"
                      v-model="act.is_paid"
                      @change="togglePaidStatus(act)"
                      :disabled="actPayToggleDisabled(act)"
                      :title="actPayToggleTitle(act)"
                      type="checkbox"
                      class="switch warning_background mr-4"
                      checked
                    >
                    Оплачено
                  </div>

                  <div
                    v-if="act.is_paid"
                    class="mt-4 flex items-center text-green-700"
                  >
                    {{ act.paid_at | dateFormat }}
                  </div>

                </div>
                <div class="col-span-12 px-5 pt-4">
                  <div class="flex items-center">
                    <button
                      v-if="actSignedByAgent(act)"
                      @click="showCertificate(act, 'agent')"
                      class="btn btn-primary btn-sm flex items-center"
                    >
                      <svg-key class="lucide w-4 h-4 mr-3"/>
                      ЭЦП Агента
                    </button>

                    <button
                      v-if="bankSigned(act)"
                      @click="showCertificate(act, 'bank')"
                      class="btn btn-primary btn-sm flex items-center"
                    >
                      <svg-key class="lucide w-4 h-4 mr-3"/>
                      ЭЦП YoFin
                    </button>

                    <button
                      v-if="showSignButton(act)"
                      @click="chooseCertificateToSign(act)"
                      class="btn btn-primary btn-sm"
                    >
                      Подписать
                    </button>
                  </div>
                </div>
              </div>

            </div>
            <div class="p-5 tag-list">
              <div v-for="(tag, keyTag) in act.tags" :key="keyTag" class="tag tag_bg-primary">
                {{ getTagTitle(tag) }}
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

    <edit-act-modal
      ref="editAct"
    />

    <add-act-modal
      @created="loadItems"
      ref="addActModal"
    />

    <modal ref="confirmGenerateModal">
      <template v-slot:title>
        Генерация актов
      </template>
      <template v-slot:body>
        Будут сгенерированы акты за {{ selectedMonthTitle }} {{ filter.year }} года
        <div class="form-group mt-2">
          <input v-model="filter.withManual" type="checkbox" id="withManual">
          <label for="withManual">Обновить акты загруженные в ручную</label>
        </div>
      </template>
      <template v-slot:footer>
        <button @click="generateFilteredActs()" class="btn btn-primary">
          Сгенерировать
        </button>
        <button @click="$refs.confirmGenerateModal.hide()" class="btn  _outline-light">
          Закрыть
        </button>
      </template>
    </modal>
  </div>
</template>

<script>

import { mapGetters } from 'vuex';
import { ru } from "date-fns/locale";
import { format, parseISO } from "date-fns";
import tableFilterMixin from "@app/mixins/table-filter";
import { localeMonthList, localeSum } from "@app/util/helper";
import { TAX_SYSTEMS } from '@app/util/constants';
import { AgentActTags } from "@/js/api/Enums/EnumList";

import Month from "../Filters/Month.vue";
import Year from "../Filters/Year.vue";
import Widgets from "./Widgets.vue";
import AddActModal from "./AddActModal.vue";
import Ecp from "@app/components/Business/Ecp/index";

import EditActModal from "./EditActModal.vue";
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


export default {
  name: "Index",
  components: {
    YoCheckbox,
    SvgCirclePlus,
    AddActModal,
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
    EditActModal,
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
      return `${ month } ${ monthYear[1] }`
    },
  },

  data() {
    return {
      // Используется для подписания. Чтобы, определить какая из сторон подписала акт
      side: 'bank',
      loading: false,
      filter: {
        month: new Date().getMonth() + 1,
        year: new Date().getFullYear(),
        withManual: false,
        agentName: null,
        type: 'ALL',
        paid: null,
        signed: null,
        unsigned: null,
        empty: false,
        isCustomPeriod: false,
        dateRange: {
          fromMonth: null,
          fromYear: null,
          toMonth: null,
          toYear: null,
        },
      },
      selectedActs: [],
      currentMonthHiddenForAgents: false,
      statistic: {
        actCount: 0,
        actSignedCount: 0,
        countBids: 0,
        sumAgentCommission: 0,
        sumBids: 0
      },
      ecp: new Ecp(),
      signEvent: null,
    }
  },
  async created() {
    this.blockWatcher = true;
    const localFilter = JSON.parse(localStorage.getItem(this.cacheName + '.filter'));
    this.filter.month = localFilter?.month || this.filter.month;
    this.filter.type = localFilter?.type || this.filter.type;
    this.filter.agentName = localFilter?.agentName || this.filter.agentName;
    this.filter.year = localFilter?.year || this.filter.year;
    this.filter.paid = localFilter?.paid || this.filter.paid;
    this.filter.signed = localFilter?.signed || this.filter.signed;
    this.filter.empty = localFilter?.empty || this.filter.empty;
    await this.loadItems();
    this.blockWatcher = false;
  },

  computed: {

    ...mapGetters('user', ['hasPermission']),

    canHideActs() {
      return this.hasPermission('agent-acts.hide-month');
    },

    canGenerateActsRange() {
      return this.hasPermission('agent-acts.generate-range') && this.filter.year && this.filter.month;
    },

    canSignActs() {
      return this.hasPermission('agent-acts.sign');
    },

    canChangePaidStatus() {
      return this.hasPermission('agent-acts.update-paid');
    },

    canRefreshAct() {
      return this.hasPermission('agent-acts.refresh-act');
    },

    canUpdateAct() {
      return this.hasPermission('agent-acts.update');
    },

    canChangeCommission() {
      return this.hasPermission('agent-acts.update-commission');
    },

    canCreateAct() {
      return this.hasPermission('agent-acts.update');
    },

    selectedMonthTitle() {
      const month = localeMonthList()
        .find(month => month.id === this.filter.month)

      if (month) {
        return month.title;
      }
      return '';
    },
    lastSelectedMonthTitle() {
      return this.selectedMonthTitle + ' ' + this.filter.year + ' года';
    },

    cacheName() {
      return `agent-acts-${ this.type }`;
    },

    currentYear() {
      return new Date().getFullYear();
    },
    currentMonth() {
      return new Date().getMonth() + 1;
    },
    issetFilter() {
      return this.filter.agentName ||
        this.filter.paid ||
        this.filter.signed ||
        this.filter.month !== this.currentMonth ||
        this.filter.year !== this.currentYear
        ;
    },

  },

  methods: {
    async chooseCertificateToSign(acts) {
      this.$loader.show();
      await this.ecp.showCertificates();
      this.$loader.hide();

      let actsToSign = acts;
      if (!Array.isArray(acts)) {
        actsToSign = [acts];
      }

      if (this.signEvent) {
        this.ecp.getEcpListComponent().$off('sign', this.signEvent);
      }

      this.signEvent = () => this.signActs(actsToSign);
      this.ecp.getEcpListComponent().$on('sign', this.signEvent);
    },

    showCertificate(act, type) {
      const certificate = act.certificates ? act.certificates[type] : {};
      const document = act.confirmed ? act.confirmed[type] : {};
      const url = this.$server.downloadUrl(`/acts/${ act.id }/download-signed`);
      this.ecp.showCertificateInfo(certificate, document, url);
    },

    async signActs(acts) {
      this.$loader.show();
      try {
        for (const act of acts) {
          if (!this.shouldSignAct(act)) {
            continue;
          }
          await this.signAct(act, false);
        }
        this.$toast.success('Успешно подписано');
        this.loadItems();
      } catch (e) {
        console.error(e);
        this.$toast.error('Ошибка подписания');
      }
      this.$loader.hide();
    },

    shouldSignAct(act) {
      if (this.side === 'bank') {
        // TODO: добавить константы
        return (act.sig_flag & 2) === 0;
      }
      if (this.side === 'agent') {
        // TODO: добавить константы
        return (act.sig_flag & 1) === 0;
      }
      return false;
    },

    async signAct(act) {

      const base64 = await AgentActsService.getActBase64(act.id);
      const certificate = this.ecp.getSelectedCertificate();
      const {thumbprint} = certificate;

      let signature;

      if (act.sig_flag === 0) {
        signature = await this.ecp.sign(thumbprint, base64);
      } else {
        signature = await this.ecp.coSign(thumbprint, base64);
      }

      const data = {
        type: this.side,
        signature: signature,
        certificate: certificate,
      };
      await AgentActsService.saveSignature(act.id, data);
    },

    fillHiddenMonthFlag() {
      if (this.items.length === 0) {
        this.currentMonthHiddenForAgents = false;
        return;
      }
      const filter = (act) => act.hidden_for_agent === true;
      this.currentMonthHiddenForAgents = this.items.every(filter);
    },

    actUrl(actId) {
      const endpoint = `/acts/${ actId }/download?t=${ Date.now() }`;
      return this.$server.downloadUrl(endpoint);
    },

    paymentInvoiceUrl(actId) {
      const endpoint = `/acts/${ actId }/download-payment-invoice?t=${ Date.now() }`;
      return this.$server.downloadUrl(endpoint);
    },

    invoiceUrl(actId) {
      const endpoint = `/acts/${ actId }/download-invoice?t=${ Date.now() }`;
      return this.$server.downloadUrl(endpoint);
    },

    afterActsLoad(response) {
      this.fillHiddenMonthFlag();

      this.pagination = {
        total: response.total,
        lastPage: response.lastPage,
      };
    },

    async loadItems() {
      this.loading = true;
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      this.loadStatistic();
      const result = await AgentActsService.getList({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
        filter: this.filter,
        sort: this.sort,
      })
      if (result) {
        this.items = result.items;
      }

      this.afterActsLoad(result);
      this.loading = false;
    },

    async loadStatistic() {
      const result = await AgentActsService.getStatistic({
        filter: this.filter,
      })
      if (result) {
        this.statistic = result;
      }
    },

    async refreshAct(actId, key) {
      this.$set(this.items[key], 'generated', true)

      try {
        await AgentActsService.refreshDocuments(actId);
        this.$toast.success('Акт успешно обновлен');
        this.$set(this.items[key], 'generated', false)
        await this.loadItems();
      } catch (e) {
        this.$toast.error('Произошла ошибка генерации');
        console.error(e);
      }

      this.$loader.hide();
    },

    /**
     * Загрузка акта
     *
     * @param actId
     * @param e
     * @returns {Promise<void>}
     */
    async uploadAct(actId, e) {
      this.$loader.show();

      try {
        await AgentActsService.uploadAct(actId, e.target.files[0]);
        await this.loadItems();
        this.$toast.success('Акт успешно загружен');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },

    /**
     * Загрузка счета
     *
     * @param actId
     * @param e
     * @returns {Promise<void>}
     */
    async uploadPaymentInvoice(actId, e) {
      this.$loader.show();
      try {
        await AgentActsService.uploadPaymentInvoice(actId, e.target.files[0]);
        await this.loadItems();
        this.$toast.success('Счет успешно загружен');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },

    /**
     * Загузка счета-фактуры
     *
     * @param actId
     * @param e
     * @returns {Promise<void>}
     */
    async uploadInvoice(actId, e) {
      this.$loader.show();
      try {
        await AgentActsService.uploadInvoice(actId, e.target.files[0]);
        await this.loadItems();
        this.$toast.success('Счет-фактура успешно загружена');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },

    signSelectedActs() {
      if (this.selectedActs.length === 0) {
        return this.$toast.warning('Не выбрано ни одного акта');
      }
      const filter = (act) => this.selectedActs.includes(act.id);
      const actsToSign = this.items.filter(filter);
      this.chooseCertificateToSign(actsToSign);
    },

    confirmFilteredActsGenerate() {
      this.$refs.confirmGenerateModal.show();
    },

    async generateFilteredActs() {
      this.$refs.confirmGenerateModal.hide()
      const data = {
        month: this.filter.month,
        year: this.filter.year,
        withManual: this.filter.withManual,
      }
      this.$loader.show();
      try {
        await AgentActsService.generateActs(data);
        this.$toast.success('Успешно сгенерировано');
      } catch (e) {
        this.$toast.error('Ошибка генерации');
        console.error(e);
      }
      await this.loadItems();
      this.$loader.hide();
    },

    async toggleMonthHidden() {
      const data = {
        month: this.filter.month,
        year: this.filter.year,
        hidden: !this.currentMonthHiddenForAgents,
      }
      AgentActsService.hideMonthFromAgents(data)
        .then(() => {
          if (this.currentMonthHidden) {
            this.$toast.success('Акты открыты!')
          } else {
            this.$toast.success('Акты скрыты!')
          }
          this.currentMonthHiddenForAgents = !this.currentMonthHiddenForAgents
        })
    },

    async togglePaidStatus(act) {
      this.$loader.show();
      try {
        await AgentActsService
          .togglePaidStatus(act.id, {is_paid: act.is_paid})
        this.$toast.success('Статус оплаты изменен');
      } catch (e) {
        if (e.response && e.response.status === 400) {
          this.$toast.error(e.response.data.message);
        } else {
          this.$toast.error('Произошла ошибка');
        }
        console.error(e);
      }
      this.$loader.hide();
    },

    actSignedByAgent(act) {
      // TODO: константы
      return (act.sig_flag & 1) === 1;
    },

    bankSigned(act) {
      return (act.sig_flag & 2) !== 0;
    },

    showSignButton(act) {
      if (!this.bankSigned(act)) {
        return this.hasPermission('agent-acts.sign');
      }
      return false;
    },


    actPayToggleDisabled(act) {
      return !this.actSignedByAgent(act);
    },

    actPayToggleTitle(act) {
      if (!this.actSignedByAgent(act)) {
        return 'Акт еще не подписан агентом';
      }
      return '';
    },

    actInputFieldsDisabled(act) {
      if (!this.canChangeCommission) {
        return true;
      }
      return act.is_paid;
    },

    actShouldHaveInvoice(act) {
      return act.agent.taxationSystem === TAX_SYSTEMS.OSN;
    },

    filterChanged() {
      if (!this.blockWatcher) {
        this.page = 1;
        this.loadItems();
      }
    },
    getTagTitle(value) {
      return AgentActTags.from(value).title
    },

    setDataRangeDefault() {
      if (!this.filter.dateRange.from) {
        this.filter.dateRange.fromMonth = 1
        this.filter.dateRange.fromYear = this.filter.year
      }
      if (!this.filter.dateRange.to) {
        this.filter.dateRange.toMonth = this.filter.month
        this.filter.dateRange.toYear = this.filter.year
      }
      this.loadItems();
    },

    applyDataRangeFilter() {
      this.loadItems();
    },

    checkValuesDataRange() {
      if (this.filter.dateRange.fromYear > this.filter.dateRange.toYear) {
        this.filter.dateRange.toYear = this.filter.dateRange.fromYear
      }
      if (
        this.filter.dateRange.fromYear === this.filter.dateRange.toYear
        && this.filter.dateRange.toMonth < this.filter.dateRange.fromMonth
      ) {
        this.filter.dateRange.toMonth = this.filter.dateRange.fromMonth
      }
    }

  },

  watch: {
    'filter.paid'() {
      if (!this.blockWatcher) {
        this.loadItems();
      }
    },
    'filter.type'() {
      if (!this.blockWatcher) {
        this.loadItems();
      }
    },
    'filter.signed'() {
      if (!this.blockWatcher) {
        this.loadItems();
      }
    },
    'filter.unsigned'() {
      if (!this.blockWatcher) {
        this.loadItems();
      }
    },
    'filter.month'() {
      if (!this.blockWatcher) {
        this.loadItems();
      }
    },
    'filter.year'() {
      if (!this.blockWatcher) {
        if (this.filter.year === null) {
          this.filter.month = null
        }
        this.loadItems();
      }
    },
    'filter.empty'() {
      if (!this.blockWatcher) {
        this.loadItems();
      }
    },
    'filter.agentName'() {
      this.delayedSearchResult()
    },
  },

}
</script>
<style lang="scss">
@import 'style';

</style>
