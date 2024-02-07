<template>
  <div class="box mb-5">
    <div class="flex items-center border-b p-5">
      <h2 class="font-medium text-base mr-auto">
        Акт за {{ act.date }}
      </h2>
      <div class="flex items-center text-gray-400">
        {{ act.agent.user.fio }}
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
      <div class="col-span-12 lg:col-span-7 border-t lg:border-t-0 pt-5 sm:pt-0">
        <div class="row form-group">
          <div class="col-4">Акт</div>
          <div class="col-8 text-right flex justify-end">
            <a :href="download" class="self-vertical-align-middle">
              <yo-button
                :href="download"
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
              @click="generate"
              label="Генерировать"
              class-list="btn-outline-primary btn-sm ml-2 self-vertical-align-middle mb-1"
            />
            <yo-file
              v-if="!act.accepted"
              @input="upload"
              label="Загрузить"
              :multiple="false"
              classList="btn btn-outline-primary btn-sm ml-2 self-vertical-align-middle mb-1"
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
</template>

<script>

import {localeSum} from "@app/util/helper";
import {format, parseISO} from "date-fns";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import AgentActsService from "@/js/api/Admin/AgentActsService";
import {mapGetters} from "vuex";
import YoFile from "@app/components/_ui/YoFile.vue";

export default {
  name: "AgentSingleAct",
  components: {YoFile, SvgDownload},
  props: {
    act: {
      type: Object,
      required: true
    },
  },
  filters: {
    sum: localeSum,
    dateFormat(v) {
      if (!v) return '-';
      return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    },
  },
  computed: {
    ...mapGetters('user', ['hasPermission']),
    download() {
      return AgentActsService.download(this.act.id);
    },
    canChangePaidStatus() {
      return this.hasPermission('agent-acts.update-paid');
    },
  },
  methods: {
    /**
     * Генерировать акт
     *
     * @returns {Promise<void>}
     */
    async generate() {
      this.$loader.show();
      const result = await AgentActsService.generate(this.act.id);
      this.$loader.hide();
      if (!result) {
        this.$toast.error('При генерации акта произошла ошибка');
        return;
      }
      this.$toast.success('Акт успешно сгенерирован');
      this.$emit('change', result);
    },
    /**
     * Загрузить акт
     *
     * @returns {Promise<void>}
     */
    async upload(files) {
      files = !files.length ? [files] : files;
      this.$loader.show();
      const result = await AgentActsService.upload(this.act.id, files);
      this.$loader.hide();
      if (!result) {
        this.$toast.error('При загрузке акта произошла ошибка');
        return;
      }
      this.$toast.success('Акт успешно загружен');
      this.$emit('change', result);
    },
    /**
     * Переключить статус утверждения акта
     *
     * @returns {Promise<void>}
     */
    async toggleAcceptedStatus() {
      this.$loader.show();
      const result = await AgentActsService.toggleAcceptedStatus(this.act.id);
      this.$loader.hide();
      this.$toast.success('Статус изменен');
      this.$emit('change', result);
    },
    /**
     * Переключить статус оплаты акта
     *
     * @returns {Promise<void>}
     */
    async togglePaidStatus() {
      this.$loader.show();
      const result = await AgentActsService.togglePaidStatus(this.act.id);
      this.$loader.hide();
      this.$toast.success('Статус оплаты изменен');
      this.$emit('change', result);
    },
  },
}
</script>

