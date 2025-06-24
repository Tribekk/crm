<template>
  <div>
    <div class="row my-6">
      <div class="col-12 flex items-center justify-space-between">
        <div class="form-group font-bold">
          Генерация документа
        </div>
        <button
          v-if="isEditable && !!currentOrganizationId"
          @click.prevent="add"
          class="btn btn-outline-success btn-sm"
        >
          Добавить генератор
        </button>
      </div>
    </div>
    <template v-if="organizations.length !== 0">
      <div class="flex items-center gap-2">
        <button
          v-for="organization in organizations"
          class="btn btn-sm"
          :class="{
            'btn-primary': currentOrganizationId === organization.id,
            'btn-outline-secondary': currentOrganizationId !== organization.id
          }"
          @click="checkOrganization(organization)"
        >
          {{ organization.title }}
        </button>
      </div>
      <div v-for="(generator, i) in currentGenerators" class="box p-5 mt-2">
        <div class="w-100">
          <div class="row mt-2 mb-4">
            <div class="col-12 flex items-center justify-end">
              <button
                v-if="i !== 0"
                @click.prevent="up(i)"
                class="btn btn-outline-secondary btn-sm mr-1"
                v-tooltip="'Повысить приоритет'"
              >
                <i class="pi pi-angle-up" />
              </button>
              <button
                v-if="i !== generators.length - 1"
                @click.prevent="down(i)"
                class="btn btn-outline-secondary btn-sm mr-1"
                v-tooltip="'Понизить приоритет'"
              >
                <i class="pi pi-angle-down" />
              </button>
              <button
                v-if="generator.removable"
                @click.prevent="restore(i)"
                class="btn btn-outline-success btn-sm"
              >
                Восстановить генератор
              </button>
              <button
                v-else
                @click.prevent="remove(i)"
                class="btn btn-outline-danger btn-sm"
              >
                Удалить генератор
              </button>
            </div>
          </div>
          <div class="row mt-2" :class="{'opacity-25': generator.removable}">
            <div class="col-12 col-md-3">
              <div class="form-group">
                <label>Наименование</label>
                <input
                  v-model="generator.title"
                  :disabled="!isEditable || generator.removable"
                  autocomplete="off"
                  class="form-control"
                  type="text"
                >
              </div>
            </div>
            <div class="col-12 col-md-3">
              <div class="form-group">
                <label>Генератор</label>
                <yo-select
                  v-model="generator.generator"
                  :list="documentGenerators"
                  :disabled="!isEditable || generator.removable"
                  option-key="title"
                  value-key="value"
                />
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="form-group">
                <label>Шаблон</label>
                <div class="flex justify-end items-baseline">
                  <input
                    v-if="!!generator.file"
                    v-model="generator.file.name"
                    disabled
                    class="form-control mr-2"
                    type="text"
                  >
                  <input
                    v-else
                    v-model="generator.filename"
                    disabled
                    class="form-control mr-2"
                    type="text"
                  >
                  <button
                    v-if="!!generator.template"
                    @click.prevent="downloadTemplate(generator)"
                    class="btn mr-1 mb-3"
                    v-tooltip="'Скачать шаблон'"
                    :disabled="generator.removable"
                  >
                    <i class="pi pi-download"/>
                  </button>
                  <yo-file
                    classList="btn mr-1 mb-3"
                    v-tooltip="'Загрузить шаблон'"
                    @input="(file) => uploadTemplate(i, file)"
                    :disabled="!isEditable || generator.removable"
                  />
                  <button
                    v-if="!!generator.template || !!generator.file"
                    class="btn mb-3"
                    v-tooltip="'Удалить шаблон'"
                    :disabled="!isEditable || generator.removable"
                    @click="removeTemplate(i)"
                  >
                    <i class="pi pi-trash"/>
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="row mt-2" :class="{'opacity-25': generator.removable}">
            <div class="col-12 mb-2">
              <div class="form-group font-bold">
                <label>Правила</label>
              </div>
            </div>
<!--            <div class="col-12 col-md-4">-->
<!--              <div class="form-group">-->
<!--                <label>Организация (исполнитель)</label>-->
<!--                <yo-select-->
<!--                  v-model="generator.rule_organization"-->
<!--                  :list="organizations"-->
<!--                  :disabled="!isEditable || generator.removable"-->
<!--                  option-key="title"-->
<!--                  value-key="id"-->
<!--                />-->
<!--              </div>-->
<!--            </div>-->
            <div class="col-12 col-md-4">
              <div class="form-group">
                <label>Пакет документов</label>
                <yo-select
                  v-model="generator.rule_package"
                  :list="documentPackages"
                  :disabled="!isEditable || generator.removable"
                  option-key="title"
                  value-key="value"
                />
              </div>
            </div>
            <div class="col-12 col-md-4">
              <div class="form-group">
                <label>Метод генерации</label>
                <yo-select
                  v-model="generator.method"
                  :list="documentGeneratorMethods"
                  :disabled="!isEditable || generator.removable"
                  option-key="title"
                  value-key="value"
                />
              </div>
            </div>
            <div class="col-12 col-md-4">
              <div class="form-group">
                <label>ОПФ заказчика</label>
                <yo-select
                  v-model="generator.rule_legal_form"
                  :list="opfList"
                  :disabled="!isEditable || generator.removable"
                  option-key="title"
                  value-key="value"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>
<script>

import ApiListService from "@/js/api/List/ListService";
import ApiDocumentGeneratorService from "@/js/api/Directories/DocumentGeneratorService";
import YoSelect from "@/js/api/components/YoSelect.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import YoFile from "@app/components/_ui/YoFile.vue";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";
import {remember, storage} from "@/js/api/utils/storage";

export default {
  name: "DocumentGenerators",
  components: {YoFile, YoSelect},
  props: {
    id: {
      type: String,
      required: true
    }
  },
  computed: {
    isEditable() {
      return this.$store.getters['user/hasPermission'](['directory.write'])
    },
    currentGenerators() {
      if (!this.currentOrganizationId) {
        return []
      }
      return this.generators.filter(item => item.rule_organization === this.currentOrganizationId)
    },
  },
  data() {
    return {
      generators: [],
      documentGenerators: [],
      opfList: [],
      documentGeneratorMethods: [],
      documentPackages: [],
      organizations: [],
      currentOrganizationId: null,
    }
  },
  async created() {
    this.$loader.show()
    Promise.all([
      this.loadLists(),
      this.loadOrganizations(),
    ]).then(async () => {
      await this.load()
      this.$loader.hide()
    })
  },
  methods: {
    async loadLists() {
      ApiListService.documentGenerators().then(list => this.documentGenerators = list)
      ApiListService.opfList().then(list => this.opfList = list)
      ApiListService.documentGeneratorMethods().then(list => this.documentGeneratorMethods = list)
      ApiListService.documentPackages().then(list => this.documentPackages = list)
    },
    async loadOrganizations() {
      await ApiOrganizationService.all().then(list => {
        if (list.length === 0) return
        this.organizations = list
        this.currentOrganizationId = storage('directories.documents.generators', list[0].id)
        if (!this.organizations.find(item => item.id === this.currentOrganizationId)) {
          this.currentOrganizationId = list[0].id
        }
      })
    },
    checkOrganization(organization) {
      this.currentOrganizationId = organization.id
      remember('directories.documents.generators', this.currentOrganizationId)
    },
    load() {
      return ApiDocumentGeneratorService.getAll(this.id).then(response => this.generators = response)
    },
    add() {
      this.generators.unshift({
        document_id: this.id,
        rule_organization: this.currentOrganizationId
      });
    },
    up(i) {
      if (i === 0) return;
      const previous = { ...this.generators[i - 1] };
      this.generators.splice(i - 1, 1, this.generators[i]);
      this.generators.splice(i, 1, previous);
    },
    down(i) {
      if (i === (this.generators.length - 1)) return;
      const next = { ...this.generators[i + 1] };
      this.generators.splice(i + 1, 1, this.generators[i]);
      this.generators.splice(i, 1, next);
    },
    remove(i) {
      let generator = this.generators[i];
      return ConfirmModal.show({
        title: 'Удаление генератора',
        message: `Вы уверены, что хотите удалить генератор "${generator.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          generator = {...generator, removable: true};
          this.generators.splice(i, 1, generator);
          ConfirmModal.hide()
        },
      })
    },
    restore(i) {
      let generator = this.generators[i];
      generator = {...generator, removable: false};
      this.generators.splice(i, 1, generator);
    },
    downloadTemplate(generator) {
      ApiDocumentGeneratorService.download(generator)
    },
    async uploadTemplate(i, file) {
      let generator = this.generators[i];
      const response = await ApiDocumentGeneratorService.upload(file)
      generator = { ...generator, ...response };
      this.generators.splice(i, 1, generator);
    },
    removeTemplate(i) {
      let generator = this.generators[i];
      return ConfirmModal.show({
        title: 'Удаление файла шаблона',
        message: `Вы уверены, что хотите удалить файл шаблона для генератора "${generator.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          generator = {...generator, template: null, file: null};
          this.generators.splice(i, 1, generator);
          ConfirmModal.hide()
        },
      })
    },
    async save() {
      await ApiDocumentGeneratorService.update(this.generators);
      await this.load()
    },
    reset() {
      this.load()
    },
  }
}
</script>
