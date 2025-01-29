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
          <th>Системный объект</th>
          <th>Тип документа</th>
          <th>Наименование</th>
          <th v-if="$store.getters['user/hasPermission']('directory.write')"></th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="document in documents">
          <td>{{ document.object_title }}</td>
          <td>{{ document.type_title }}</td>
          <td>{{ document.title }}</td>
          <td class="text-right">
            <router-link
              :to="{name:'directory-single-document', params:{id:document.id}}"
              class="btn btn-outline-primary"
            >
              Редактировать
            </router-link>
            <span v-tooltip="document.object_count > 0 ? 'Есть загруженные/сгенерированные документы' : 'Удалить'">
              <yo-button
                v-if="$store.getters['user/hasPermission']('directory.write')"
                class="ml-1"
                label="Удалить"
                @click="showConfirmRemoval(document)"
                :disabled="document.object_count > 0"
              />
            </span>
          </td>
        </tr>
        </tbody>
      </table>
      <div v-else class="alert alert-warning">
        Справочник документов пуст.
<!--        <span v-if="$store.getters['user/hasPermission']('directory.write')" class="text-underline cursor-pointer"-->
<!--              @click="showAddTaskTypeModal">-->
<!--          Добавить документ-->
<!--        </span>-->
      </div>
      <div class="text-right">
        <router-link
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
import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";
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
  }
}
</script>
