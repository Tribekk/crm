<template>
  <modal ref="editAct" :click-outside="false">
    <template v-slot:title>
      {{ act.agent.fullName }} - {{ act.date }}
    </template>
    <template v-slot:body>
      <ValidationObserver ref="editActForm">
        <div class="grid grid-cols-12 gap-2">
          <div class="col-span-4">

            <label class="form-label" for="commission">КВ</label>
            <validation-provider name="commission" rules="required" v-slot="v">
              <input
                v-model="act.commission"
                @change="changeActCommission(act)"
                :class="{_error:v.failed}"
                class="form-control"
                type="text"
                id="commission"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>

          </div>

          <div class="col-span-4">

            <label class="form-label" for="sum">Сумма БГ</label>
            <validation-provider name="sum" rules="required" v-slot="v">
              <input
                v-model="act.sum"
                @change="changeActBidSum(act)"
                :class="{_error:v.failed}"
                class="form-control"
                type="text"
                id="sum"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>

          </div>

          <div class="col-span-4">

            <label class="form-label" for="count">Кол-во заявок</label>
            <validation-provider name="count" rules="required" v-slot="v">
              <input
                v-model="act.count"
                @change="changeActBidCount(act)"
                :class="{_error:v.failed}"
                class="form-control"
                type="number"
                id="count"
              >
              <span class="error_text">{{ v.errors[0] }}</span>
            </validation-provider>

          </div>

          <div class="col-span-12 flex items-center mb-3 mt-2">
            <div class="file mr-5">
              <a :href="actUrl(act.id)" class="w-7 file__icon file__icon--directory"></a>
            </div>
            <a :href="actUrl(act.id)" class="flex items-center">
              Акт
            </a>
            <a :href="actUrl(act.id)" class="btn btn-success btn-sm shadow-md mr-2 ml-3 ">
              <svg-download class="lucide w-4 h-4 mr-2"/>
              Скачать
            </a>
            <a
              v-if="canRefreshAct"
              @click="refreshAct(act.id)"
              class="btn btn-success btn-sm shadow-md mr-2 ml-3 btn-sm"
            >
              <svg-download class="lucide w-4 h-4 mr-2"/>
              Сгенерировать
            </a>
            <label class="btn btn-primary btn-sm shadow-md mr-2 ml-3 btn-sm">
              <input
                @change="e => uploadAct(act.id, e)"
                :accept="'.docx'"
                type="file"
                class="hidden"
              >
              <svg-upload class="lucide w-4 h-4 mr-2"/>
              Загрузить
            </label>
          </div>

          <div class="col-span-12 flex items-center mb-3">
            <div class="file mr-5">
              <a :href="paymentInvoiceUrl(act.id)" class="w-7 file__icon file__icon--directory"></a>
            </div>

            <a :href="paymentInvoiceUrl(act.id)" class="flex items-center">
              Счет
            </a>
            <a :href="paymentInvoiceUrl(act.id)" class="btn btn-success btn-sm shadow-md mr-2 ml-3 btn-sm">
              <svg-download class="lucide w-4 h-4 mr-2"/>
              Скачать
            </a>
            <a
              v-if="canRefreshAct"
              @click="refreshPaymentInvoice(act.id)"
              class="btn btn-success btn-sm shadow-md mr-2 ml-3 btn-sm"
            >
              <svg-download class="lucide w-4 h-4 mr-2"/>
              Сгенерировать
            </a>
            <label class="btn btn-primary btn-sm shadow-md mr-2 ml-3 btn-sm">
              <input
                @change="e => uploadPaymentInvoice(act.id, e)"
                :accept="'.docx'"
                type="file"
                class="hidden"
              >
              <svg-upload class="lucide w-4 h-4 mr-2"/>
              Загрузить
            </label>
          </div>

          <div v-if="actShouldHaveInvoice(act)" class="col-span-12 flex items-center mb-3">
            <div class="file mr-5">
              <a :href="invoiceUrl(act.id)" class="w-7 file__icon file__icon--directory"></a>
            </div>

            <a :href="invoiceUrl(act.id)" class="flex items-center">
              Счет-фактура
            </a>
            <a :href="actUrl(act.id)" class="btn btn-success btn-sm shadow-md mr-2 ml-3 btn-sm">
              <svg-download class="lucide w-4 h-4 mr-2"/>
              Скачать
            </a>

            <label class="btn btn-primary btn-sm shadow-md mr-2 ml-3 btn-sm">
              <input
                @change="e => uploadInvoice(act.id, e)"
                :accept="'.xlsx'"
                type="file"
                class="hidden"
              >
              <svg-upload class="lucide w-4 h-4 mr-2"/>
              Загрузить
            </label>
          </div>
        </div>
      </ValidationObserver>
    </template>
  </modal>
</template>

<script>
import { extend, localize } from 'vee-validate';
import { ValidationProvider, ValidationObserver } from 'vee-validate';
import { required } from 'vee-validate/dist/rules';
import { mapGetters } from "vuex";
import ru_not from '@app/util/validate/messages-empty.json';
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import AgentActsService from "@/js/api/Admin/AgentActsService";
import { TAX_SYSTEMS } from '@app/util/constants';
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import SvgUpload from "@app/components/svg/SvgUpload.vue";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: "EditActModal",
  components: {
    SvgUpload,
    SvgDownload,
    Modal,
    ValidationProvider,
    ValidationObserver
  },
  data() {
    return {
      act: {}
    }
  },
  computed:{
    ...mapGetters('user', ['hasPermission']),
    canRefreshAct() {
      return this.hasPermission('agent-acts.refresh-act');
    },
  },
  methods: {
    hide() {
      this.$refs.editAct.hide()
    },
    show(act) {
      this.act = act;
      this.$refs.editAct.show()
    },

    async changeActBidCount(act) {
      this.$loader.show();
      try {
        await AgentActsService
          .changeActBidCount(act.id, {count: act.count})
        this.$toast.success('Количество изменено');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },

    async changeActBidSum(act) {
      this.$loader.show();
      try {
        await AgentActsService
          .changeActBidSum(act.id, {sum: act.sum})
        this.$toast.success('Сумма изменена');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },

    async changeActCommission(act) {
      this.$loader.show();
      try {
        await AgentActsService
          .changeActCommission(act.id, {commission: act.commission})
        this.$toast.success('Комиссия изменена');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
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
        this.$emit('changeAct');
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
        this.$emit('changeAct');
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
        this.$emit('changeAct');
        this.$toast.success('Счет-фактура успешно загружена');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },

    async updateAct() {
      this.$loader.show();
      try {
        await AgentActsService
          .updateAct(this.act.id, this.act)
        this.$toast.success('Акт изменен');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },

    async refreshAct(actId) {
      this.$set(this.act, 'generated', true)

      try {
        await AgentActsService.refreshAct(actId);
        this.$toast.success('Акт успешно обновлен');
        this.$set(this.act, 'generated', false)
      } catch (e) {
        this.$toast.error('Произошла ошибка генерации');
        console.error(e);
      }

      this.$loader.hide();
    },

    /**
     * Сгенерировать счет-фактуру
     *
     * @param actId
     * @returns {Promise<void>}
     */
    async refreshInvoice(actId) {
      this.$set(this.act, 'generated', true)

      try {
        await AgentActsService.refreshInvoice(actId);
        this.$toast.success('Счет-фактура успешно обновлена');
        this.$set(this.act, 'generated', false)
      } catch (e) {
        this.$toast.error('Произошла ошибка генерации');
        console.error(e);
      }

      this.$loader.hide();
    },

    /**
     * Сгенерировать счет
     *
     * @param actId
     * @returns {Promise<void>}
     */
    async refreshPaymentInvoice(actId) {
      this.$set(this.act, 'generated', true)

      try {
        await AgentActsService.refreshPaymentInvoice(actId);
        this.$toast.success('Счет успешно обновлен');
        this.$set(this.act, 'generated', false)
      } catch (e) {
        this.$toast.error('Произошла ошибка генерации');
        console.error(e);
      }

      this.$loader.hide();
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
      const endpoint = `/acts/download-invoice/${ actId }?t=${ Date.now() }`;
      return this.$server.downloadUrl(endpoint);
    },

    actShouldHaveInvoice(act) {
      return act.agent.taxationSystem === TAX_SYSTEMS.OSN;
    },

  }
}
</script>

<style scoped>

</style>
