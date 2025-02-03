<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">Наша организация</div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.organizationId"
          :list="organizations"
          option-key="title"
          value-key="id"
        />
      </div>
    </div>
    <template v-if="!!originalDeal.organizationId">
      <hr/>
      <div v-for="document in documents" class="p-4 mt-2 grid grid-cols-3 gap-2 items-center">
        <div class="col-span-1 font-bold mb-4">
          {{ document.title }}
        </div>
        <div class="col-span-2 text-right mb-4 flex justify-end">
<!--          <yo-file-->
<!--            classList="btn btn-sm mr-1"-->
<!--            label="загрузить"-->
<!--            @input="(file) => upload(document.document_id, file)"-->
<!--          />-->
          <button v-tooltip="'Генерировать все'" class="btn btn-sm mr-1" @click="generateByDocument(document)">
            <i class="pi pi-refresh"/>
          </button>
        </div>
        <div v-for="item in document.documents" class="col-span-3">
          <div class="grid grid-cols-3 items-center">
            <div class="col-span-2">
              <span
                v-tooltip="'Скачать документ'"
                class="text-decoration-underline cursor-pointer"
                @click.prevent="download(item)"
              >
                {{ item.title }} №{{ item.number }} от {{ item.date | dateFormat }}
              </span>
            </div>
            <div class="col-span-1 text-right">
              <button v-tooltip="'Скачать документ'" class="btn btn-sm mr-1" @click="download(item)">
                <i class="pi pi-download"/>
              </button>
              <button v-if="!item.generator" v-tooltip="'Удалить документ'" class="btn btn-sm mr-1"
                      @click="remove(item)">
                <i class="pi pi-trash"/>
              </button>
              <button v-if="!!item.generator" v-tooltip="'Заново генерировать по шаблону'" class="btn btn-sm mr-1"
                      @click="generate(item)">
                <i class="pi pi-refresh"/>
              </button>
            </div>
            <div class="col-span-3 text-sm text-gray-400">
              {{ item.generator ? 'сгенерирован' : 'загружен' }}
              {{ item.updated_at | dateTimeFilterAwesome }}
            </div>
            <div v-if="!!item.generator" class="col-span-3 text-sm text-gray-400">
              по шаблону "{{ item.generator }}"
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";
import CrmDocumentService from "@/js/api/CRM/CrmDocumentService";
import {dateFormat, dateTimeFilterAwesome} from "@app/util/filters";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import YoFile from "@app/components/_ui/YoFile.vue";

export default {
  name: "AccountingDocumentsSection",
  components: {
    YoFile,
    YoSelect
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      originalDeal: 'deal/originalDeal',
    }),
  },
  filters: {
    dateFormat,
    dateTimeFilterAwesome
  },
  created() {
    this.loadOrganizations();
    this.loadDocuments();
  },
  data() {
    return {
      organizations: [],
      documents: [],
    }
  },
  methods: {
    dateFormat,
    async loadOrganizations() {
      this.organizations = await ApiOrganizationService.all() ?? [];
    },
    async loadDocuments() {
      this.documents = await CrmDocumentService.getAccountDocuments(this.deal.id) ?? [];
    },
    async upload(id, file) {
      this.$loader.show();
      await CrmDocumentService.uploadAccountDocument(this.deal.id, id, file);
      this.$loader.hide();
      this.loadDocuments();
    },
    async generate(document) {
      ConfirmModal.show({
        title: 'Генерация документа',
        message: `Вы уверены, что хотите заново сгенерировать документ "${document.filename}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          ConfirmModal.hide();
          this.$loader.show();
          await CrmDocumentService.generateAccountDocument(this.deal.id, document.id);
          this.$loader.hide();
          this.loadDocuments();
        }
      });
    },
    async generateByDocument(document) {
      ConfirmModal.show({
        title: `${document.title}`,
        message: `Вы уверены, что хотите заново сгенерировать документ "${document.title}" для всех шаблонов?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          ConfirmModal.hide();
          this.$loader.show();
          await CrmDocumentService.generateAccountDocumentByDocument(this.deal.id, document.document_id);
          this.$loader.hide();
          this.loadDocuments();
        }
      });
    },
    download(document) {
      CrmDocumentService.downloadAccountDocument(this.deal.id, document);
    },
    async remove(document) {
      ConfirmModal.show({
        title: 'Удаление документа',
        message: `Вы уверены, что хотите удалить документ "${document.filename}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          ConfirmModal.hide();
          this.$loader.show();
          await CrmDocumentService.deleteAccountDocument(this.deal.id, document);
          this.$loader.hide();
          this.loadDocuments();
        }
      });
    },
  },
  watch: {
    'deal.id': function () {
      this.loadDocuments();
    }
  },
}
</script>
