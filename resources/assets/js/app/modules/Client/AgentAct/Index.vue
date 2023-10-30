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

    <div v-if="showAgentProfileFillAlert" class="content-wrapper">
      <div class="alert alert-danger mt-10">
        Для работы в системе необходимо заполнить профиль, загрузить и подписать
        документы в разделе "Настройки" -
        <router-link :to="{ name: 'setting-index' }">
          Перейти в настройки
        </router-link>
      </div>
    </div>
    <div v-else class="content-wrapper">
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

            <a :href="paymentInvoiceUrl(act.id)" class="flex items-center mb-3">
              <div class="file mr-5">
                <a class="w-7 file__icon file__icon--directory"></a>
              </div>

              Счет
              <svg-download class="lucide w-4 h-4 ml-3"/>
            </a>
            <a
              v-if="showInvoiceLink"
              :href="invoiceUrl(act.id)"
              class="flex items-center"
            >
              <div class="file mr-5">
                <a class="w-7 file__icon file__icon--directory"></a>
              </div>

              Счет-фактура
              <svg-download class="lucide w-4 h-4 ml-3"/>
            </a>

              <div class="flex items-cente mt-4">
                <button
                  v-if="agentSigned(act)"
                  @click="showCertificate(act, 'agent')"
                  class="btn btn-primary btn-sm flex items-center"
                >
                  <svg-key class="lucide w-4 h-4 mr-3"/>
                  ЭЦП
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
import EcpMixin from "@app/modules/Base/AgentActs/mixins/ecp";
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

  mixins: [EcpMixin],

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

    showInvoiceLink() {
      return this.agentTaxationSystem === TAX_SYSTEMS.OSN;
    },

    isCurrentAgentIsActive() {
      return this.$store.getters['user/isAgent']
        && this.$store.getters['user/agent/isActive'];
    },

    showAgentProfileFillAlert() {
      return !this.isCurrentAgentIsActive;
    },
  },

  async created() {
    await this.loadActs();
  },

  methods: {

    downloadActUrl(actId) {
      const endpoint = `/auth/agent/acts/${ actId }/download?t=${ Date.now() }`;
      return this.$server.downloadUrl(endpoint);
    },
    /**
     * Ссылка на счет
     */
    paymentInvoiceUrl(actId) {
      const endpoint = `/auth/agent/acts/${ actId }/download-payment-invoice?t=${ Date.now() }`;
      return this.$server.downloadUrl(endpoint);
    },

    /**
     * Ссылка на счет-фактуру
     */
    invoiceUrl(actId) {
      const endpoint = `/auth/agent/acts/${ actId }/download-invoice?t=${ Date.now() }`;
      return this.$server.downloadUrl(endpoint);
    },

    async loadActs() {
      if (!this.isCurrentAgentIsActive){
        return;
      }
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

    agentSigned(act) {
      // TODO: сделать константы
      return (act.sig_flag & 1) !== 0;
    },
    bankSigned(act) {
      // TODO: сделать константы
      return (act.sig_flag & 2) !== 0;
    },
    showSignButton(act) {
      if (this.$store.getters["user/isAdmin"] && !this.bankSigned(act)) {
        return this.canSignAct(act);
      }
      if (this.$store.getters['user/isAgent'] && !this.agentSigned(act)) {
        return true;
      }
      return false;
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
