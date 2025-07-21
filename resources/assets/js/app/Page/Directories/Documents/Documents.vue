<template>
  <div class="content">
    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">
        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <return-route route="directories" title="Список справочников"/>
          </div>
        </div>
      </div>
    </div>
    <div class="content-wrapper">
      <table v-if="hasDocuments" class="table table-report table-bid-logs max-md:table-adaptive">
        <thead>
        <tr>
          <th v-if="$store.getters['user/hasPermission']('directory.write')"></th>
          <th>Системный объект</th>
          <th>Тип документа</th>
          <th>Наименование</th>
          <th v-if="$store.getters['user/hasPermission']('directory.write')"></th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(document, i) in documents">
          <td v-if="$store.getters['user/hasPermission']('directory.write')">
            <span v-tooltip="i === 0 ? '' : 'Повысить приоритет'">
              <button
                @click.prevent="up(i)"
                class="btn btn-outline-secondary btn-sm mr-1"
                :disabled="i === 0"
              >
              <i class="pi pi-angle-up" />
            </button>
            </span>
            <span v-tooltip="i === documents.length - 1 ? '' :  'Понизить приоритет'">
              <button
                @click.prevent="down(i)"
                class="btn btn-outline-secondary btn-sm mr-1"
                :disabled="i === documents.length - 1"
              >
                <i class="pi pi-angle-down" />
              </button>
            </span>
          </td>
          <td>{{ document.object_title }}</td>
          <td>{{ document.type_title }}</td>
          <td>{{ document.title }}</td>
          <td class="text-right">
            <router-link
              :to="{name:'directory-single-document', params:{id:document.id}}"
              class="btn btn-outline-primary btn-sm"
            >
              Редактировать
            </router-link>
            <span v-tooltip="document.object_count > 0 ? 'Есть загруженные/сгенерированные документы' : 'Удалить'">
              <button
                v-if="$store.getters['user/hasPermission']('directory.write')"
                class="btn btn-sm ml-1"
                label="Удалить"
                @click="showConfirmRemoval(document)"
                :disabled="document.object_count > 0"
              >
                Удалить
              </button>
            </span>
          </td>
        </tr>
        </tbody>
      </table>
      <div v-else class="alert alert-secondary">
        Справочник документов пуст. Вы можете
        <router-link
          v-if="$store.getters['user/hasPermission']('directory.write')"
          :to="{name:'directory-new-document'}"
          class="text-underline cursor-pointer text-black"
        >
          создать документ
        </router-link>
      </div>
      <div class="text-right">
        <router-link
          v-if="$store.getters['user/hasPermission']('directory.write')"
          :to="{name:'directory-new-document'}"
          class="btn btn-primary"
        >
          Создать документ
        </router-link>
      </div>
    </div>
  </div>
</template>
<script>

import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ReturnRoute from "@app/components/ReturnRoute.vue";
import ApiDocumentService from "@/js/api/Directories/DocumentService";

export default {
  name: "Documents",
  components: {ReturnRoute},
  computed: {
    hasDocuments() {
      return this.documents.length > 0
    },
  },
  data() {
    return {
      documents: [],
    }
  },
  created() {
    this.load()
  },
  methods: {
    load() {
      return ApiDocumentService.getAll().then(list => this.documents = list)
    },
    showConfirmRemoval(document) {
      return ConfirmModal.show({
        title: 'Удаление документа',
        message: `Вы уверены, что хотите удалить "${document.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await ApiDocumentService.delete(document.id).then(() => this.load())
          ConfirmModal.hide()
        },
      })
    },
    up(i) {
      if (i === 0) return;
      const previous = { ...this.documents[i - 1] };
      this.documents.splice(i - 1, 1, this.documents[i]);
      this.documents.splice(i, 1, previous);
      this.save();
    },
    down(i) {
      if (i === (this.documents.length - 1)) return;
      const next = { ...this.documents[i + 1] };
      this.documents.splice(i + 1, 1, this.documents[i]);
      this.documents.splice(i, 1, next);
      this.save();
    },
    save() {
      ApiDocumentService.priority(this.documents);
    },
  }
}
</script>
