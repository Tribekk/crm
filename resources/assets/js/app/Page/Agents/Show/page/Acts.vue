<template>
  <div class="content-wrapper">
    <div class="intro-y box mt-5">
      <div class="flex items-center border-b p-5">
        <input
          @click.prevent="toggleCheckEcpWhenActSigning"
          v-model="agent.checkEcpWhenActSigning"
          type="checkbox"
          class="switch warning_background"
          id="ecpCheckToggle"
        >
        <label for="ecpCheckToggle">
          Проверка ЭЦП при подписании актов
        </label>
      </div>
    </div>
    <div v-for="(act, key) in acts" :key="key" class="intro-y box mt-5">
      <div class="flex items-center border-b p-5">
        <h2 class="flex items-center font-medium text-base mr-auto">
          {{ act.date }}
        </h2>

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
                    @click="refreshAct(act.id)"
                    title="Сгенерировать акт заново"
                    class="dropdown-item"
                  >
                    <svg-refresh class="lucide w-4 h-4 mr-2"/>
                    Обновить акт
                  </a>
                  <a
                    @click="$refs.editAct.show(act)"
                    title="Сгенерировать акт заново"
                    class="dropdown-item"
                  >
                    <svg-edit class="lucide w-4 h-4 mr-2"/>
                    Редактировать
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
            <div class="truncate sm:whitespace-normal flex items-center">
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
        <div class="col-span-12 lg:col-span-4 2xl:col-span-5 border-t lg:border-t-0 px-5">

          <div class="flex items-center mb-3 mt-2 sm:mt-0">
            <div class="file mr-5">
              <a :href="actUrl(act.id)" class="w-6 file__icon file__icon--directory"></a>
            </div>
            <a :href="actUrl(act.id)" class="flex items-center">
              Акт
              <svg-download class="lucide w-4 h-4 ml-3"/>
            </a>
          </div>

          <div class="flex items-center mb-3">
            <div class="file mr-5">
              <a :href="paymentInvoiceUrl(act.id)" class="w-6 file__icon file__icon--directory"></a>
            </div>

            <a :href="paymentInvoiceUrl(act.id)" class="flex items-center">
              Счет
              <svg-download class="lucide w-4 h-4 ml-3"/>
            </a>
          </div>

          <div v-if="showInvoiceLink" class="flex items-center">
            <div class="file mr-5">
              <a :href="invoiceUrl(act.id)" class="w-6 file__icon file__icon--directory"></a>
            </div>

            <a :href="invoiceUrl(act.id)" class="flex items-center">
              Счет-фактура
              <svg-download class="lucide w-4 h-4 ml-3"/>
            </a>
          </div>
        </div>

        <div class="col-span-12 lg:col-span-4 2xl:col-span-4 border-t lg:border-t-0 px-5">

          <div class="flex items-center mt-2 sm:mt-0">
            <input
              v-if="canChangePaidStatus"
              v-model="act.is_paid"
              @change="togglePaidStatus(act)"
              :disabled="actPayToggleDisabled(act)"
              :title="actPayToggleTitle(act)"
              type="checkbox"
              class="switch warning_background"
              id="actPayToggle"
              checked
            >
            <label for="actPayToggle">
              Оплачено
            </label>
          </div>

          <div
            v-if="act.is_paid"
            class="mt-4 flex items-center text-green-700"
          >
            {{ act.paid_at }}
          </div>

          <div class="mt-4">
            <button
              v-if="agentSigned(act)"
              @click="showCertificate(act, 'agent')"
              class="btn btn-primary btn-sm "
            >
              <svg-key class="lucide w-4 h-4 mr-3"/>
              ЭЦП Агента
            </button>

            <button
              v-if="bankSigned(act)"
              @click="showCertificate(act, 'bank')"
              class="btn btn-primary btn-sm"
            >
              <svg-key class="lucide w-4 h-4 mr-3"/>
              ЭЦП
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
      <line-loader class="intro-y"/>
    </template>
    <template v-if="acts.length === 0 && !loading">
      <yo-table-result-not-found
        :icon="'docs'"
        :message="'Ничего не нашли'"
        class="intro-y"
      />
    </template>
    <edit-act-modal
      ref="editAct"
    />

  </div>
</template>

<script>
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import EcpMixin from "@app/modules/Base/AgentActs/mixins/ecp";
import { localeSum } from "@app/util/helper";
import { mapGetters } from "vuex";
import { TAX_SYSTEMS } from "@app/util/constants";
import AgentActsService from "@/js/api/AgentActsService";
import SvgMoreHorizontal from "@app/components/svg/SvgMoreHorizontal.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import SvgEdit from "@app/components/svg/SvgEdit.vue";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import SvgKey from "@app/components/svg/SvgKey.vue";
import ApiAgentService from "@/js/api/AgentService";
import EditActModal from "@app/components/Business/Agent/Act/EditActModal.vue";

export default {
  name: "Acts",
  components: {
    SvgKey,
    EditActModal,
    SvgDownload, SvgEdit, SvgRefresh, SvgMoreHorizontal, LineLoader, YoTableResultNotFound
  },

  mixins: [EcpMixin],
  props: {
    agent: {
      type: Object
    },
  },

  filters: {
    sum: localeSum,
  },

  data() {
    return {
      acts: [],
      // Используется для подписания. Чтобы определить какая из сторон подписала акт
      side: 'agent',
      loading: false,
    }
  },
  computed: {
    ...mapGetters('user', ['hasPermission']),

    canHideActs() {
      return this.hasPermission('agent-acts.hide-month');
    },

    canGenerateActsRange() {
      return this.hasPermission('agent-acts.generate-range');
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

    showInvoiceLink() {
      return this.agentTaxationSystem === TAX_SYSTEMS.OSN;
    },
  },

  created() {
    this.loadActs();
  },

  methods: {

    actUrl(actId) {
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
      console.log('loadActs');
      this.loading = true;

      await AgentActsService.getList({
        filter: {agent_id: this.agent.id}
      })
        .then(result=>{
          this.acts = result.items;
        })
        .finally(()=>{
          this.loading = false;
        });
    },

    agentSigned(act) {
      return (act.sig_flag & 1) !== 0;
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

    async toggleCheckEcpWhenActSigning() {
      await ApiAgentService.toggleCheckEcpWhenActSigning(this.agent.id)
        .then(() => {
          this.agent.checkEcpWhenActSigning = !this.agent.checkEcpWhenActSigning;
          this.$toast.success('Изменена проверка ЭЦП');
        })
        .catch(() => {
          this.$toast.error('Не удалось выставить проверку');
        })
    },

    async refreshAct(actId) {
      this.$loader.show();

      try {
        await AgentActsService.refreshAct(actId);
        this.$toast.success('Акт успешно обновлен');
        await this.loadItems();
      } catch (e) {
        this.$toast.error('Произошла ошибка генерации');
        console.error(e);
      }

      this.$loader.hide();
    },

    actSignedByAgent(act) {
      // TODO: константы
      return (act.sig_flag & 1) === 1;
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
  }
}
</script>

<style scoped>

</style>
