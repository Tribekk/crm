<template>
  <div class="content">
    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">
        <return-route route="directory-documents" title="Список документов"/>
      </div>
    </div>
    <div class="content-wrapper content_lg-width">
      <div class="box px-5 pt-5 mt-5">
        <div class="flex">
          <div
            class="flex flex-1 flex-col lg:flex-row pb-5 -mx-5">
            <div class="flex flex-1 px-5 items-center justify-center lg:justify-start">
              <div class="ml-5">
                <div class="truncate sm:whitespace-normal text-lg">
                  {{ isNew ? 'Создание нового документа' : document.title }}
                  <div class="text-slate-500 dark:text-gray-400 text-sm">{{ document.type_title }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="box p-5 mt-5">
        <div class="w-100">
          <div class="row">
            <div class="col-12 col-md-4 mb-2">
              <div class="form-group">
                <label>Объект</label>
                <yo-select
                  v-model="document.object"
                  :list="documentObjects"
                  option-key="title"
                  value-key="value"
                />
              </div>
            </div>
            <div class="col-12 col-md-4 mb-2">
              <div class="form-group">
                <label>Тип документа</label>
                <yo-select
                  v-model="document.type"
                  :list="documentTypes"
                  option-key="title"
                  value-key="value"
                />
              </div>
            </div>
            <div class="col-12 col-md-4 mb-2">
              <div class="form-group">
                <label>Наименование</label>
                <input
                  v-model="document.title"
                  :disabled="!isEditable"
                  autocomplete="off"
                  class="form-control"
                  type="text"
                >
              </div>
            </div>
            <div class="col-12 col-md-4 mb-2">
              <div class="form-group">
                <label>Метод генерации</label>
                <yo-select
                  v-model="document.method"
                  :list="documentGeneratorMethods"
                  :disabled="!isEditable"
                  option-key="title"
                  value-key="value"
                />
              </div>
            </div>
            <div v-if="document.method === 'AFTER'" class="col-12 col-md-4 mb-2">
              <div class="form-group">
                <label>Генерировать после</label>
                <yo-select
                  v-model="document.after_document_id"
                  :list="documentsList"
                  :disabled="!isEditable"
                  option-key="title"
                  value-key="id"
                />
              </div>
            </div>
            <div class="col-12 col-md-4 mb-2">
              <div class="form-group">
                <label>Рамочный договор</label>
                <yo-select
                  v-model="document.rule_framework_agreement"
                  :list="ruleFrameworkAgreementList"
                  :disabled="!isEditable"
                  option-key="title"
                  value-key="value"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
      <document-generators
        v-if="!isNew"
        :id="documentId"
        ref="documentGenerators"
      />
      <div v-if="isEditable" class="flex gap-2 mt-4 justify-end">
        <button class="btn btn-primary" @click="save">Сохранить</button>
        <button class="btn" @click="reset">Отмена</button>
      </div>
    </div>
  </div>
</template>
<script>

import ReturnRoute from "@app/components/ReturnRoute.vue";
import ApiListService from "@/js/api/List/ListService";
import ApiDocumentService from "@/js/api/Directories/DocumentService";
import YoSelect from "@/js/api/components/YoSelect.vue";
import DocumentGenerators from "@app/Page/Directories/Documents/DocumentGenerators.vue";

export default {
  name: "SingleDocument",
  components: {DocumentGenerators, YoSelect, ReturnRoute},
  data() {
    return {
      document: {},
      documentTypes: [],
      documentObjects: [],
      documentGeneratorMethods: [],
      documents: [],
      ruleFrameworkAgreementList: [
        {
          title: 'Не задано',
          value: false,
        },
        {
          title: 'Если нет рамочного договора',
          value: true,
        },
      ]
    }
  },
  computed: {
    documentId() {
      return this.$route.params.id ?? null;
    },
    isNew() {
      return !this.documentId;
    },
    isEditable() {
      return this.$store.getters['user/hasPermission'](['directory.write'])
    },
    documentsList() {
      return this.documents.filter(document => document.id !== this.document.id)
    },
  },
  async created() {
    await this.loadLists()
    await this.load()
  },
  methods: {
    loadLists() {
      ApiListService.documentTypes().then(list => this.documentTypes = list)
      ApiListService.documentObjects().then(list => this.documentObjects = list)
      ApiListService.documentGeneratorMethods().then(list => this.documentGeneratorMethods = list)
      ApiDocumentService.getAll().then(list => this.documents = list)
    },
    load() {
      if (this.isNew) {
        this.document = {};
        return;
      }
      return ApiDocumentService.show(this.documentId).then(response => this.document = { ...response })
    },
    async save() {
      this.$loader.show()
      if (this.isNew) {
        const response = await ApiDocumentService.create(this.document);
        this.$loader.hide()
        this.$router.push({name: 'directory-single-document', params: {id: response.id}})
        return
      }
      await ApiDocumentService.update(this.documentId, this.document);
      await this.$refs.documentGenerators.save();
      this.$loader.hide()
      this.$toast.success('Сохранено')
      await this.load()
    },
    reset() {
      this.load()
      this.$refs.documentGenerators.reset()
    },
  }
}
</script>
