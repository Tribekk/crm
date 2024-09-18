<template>
  <div class="content px-4 disk-content flex flex-wrap gap-8">
    <div
      v-for="item in files"
      :key="item.id"
      class="disk-folder disk-item text-center cursor-pointer"
      @contextmenu.prevent="(event) => showMenu(event, item)"
      @dblclick="downloadFile(item)"
    >
      <file-icon :extension="item.extension"/>
      <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
    </div>
    <modal id="file-cloud-select-company" ref="fileCloudSelectCompany" :scrollable="false">
      <template v-slot:title>
        Укажите, куда необходимо копировать
        {{ selectedFiles.length > 1 ? 'файлы' : 'файл' }}
      </template>
      <template v-slot:body>
        <div class="row form-group">
          <div class="col-12">
            <yo-input-drop-down-v2
              v-model="selectedCompany"
              :is-filterable="false"
              :is-expandable-on-empty-result="false"
              :remote-search="searchCompanies"
              :has-arrow="false"
              value-key="id"
              label-key="entity.fullName"
              placeholder="Введите наименование"
            />
          </div>
        </div>
      </template>
      <template v-slot:footer>
        <button @click="selectCompany" :disabled="!selectedCompany.id" class="btn _sm btn-primary mr-2">
          Выбрать
        </button>
        <button @click="$refs.fileCloudSelectCompany.hide()" class="btn _sm _primary">
          Отмена
        </button>
      </template>
    </modal>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";
import FileIcon from "@app/modules/CRM/FileCloud/FileIcon.vue";
import YoContextMenu from "@app/components/_ui/YoContextMenu";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import PromptModal from "@app/components/_ui/Modals/PromptModal";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "CompanyDirectory",
  components: {Modal, YoInputDropDownV2, FileIcon},
  filters: {},
  data() {
    return {
      selectedCompany: {
        entity: {
          fullName: null,
          inn: null,
          ogrn: null,
        },
        id: null
      },
      selectedFiles: [],
    };
  },
  computed: {
    ...mapGetters({
      currentDirectory: 'fileCloud/currentDirectory',
      files: 'fileCloud/files',
      user: 'fileCloud/user',
      userId: 'user/id',
      departmentId: 'user/departmentId',
    }),
    canEdit() {
      return this.userId === this.user.id;
    },
    items() {
      let items = [
        {label: 'Скачать', icon: 'download', handle: this.download},
      ];
      if (this.canEdit) {
        items.push({label: 'Удалить', icon: 'trash', handle: this.delete});
        items.push({label: 'Переименовать', icon: 'file-edit', handle: this.rename});
      } else {
        items.push({label: 'Копировать себе', icon: 'copy', handle: this.copy});
      }
      return items;
    },
  },
  methods: {
    ...mapActions({
      downloadFile: 'fileCloud/downloadFile',
      deleteFile: 'fileCloud/deleteFile',
      renameFile: 'fileCloud/renameFile',
      copyFiles: 'fileCloud/copyFiles',
    }),
    showMenu(event, file) {
      YoContextMenu.show(event, this.items, file);
    },
    searchCompanies(query) {
      if (!String(query).trim()) {
        return Promise.resolve([]);
      }
      return CrmService.searchCompanies(query).then(list => list);
    },
    download(file) {
      if (!file.name) {
        return;
      }
      this.downloadFile(file);
    },
    delete(file) {
      if (!file.name) {
        return;
      }
      return ConfirmModal.show({
        title: 'Удаление файла',
        message: `Вы уверены, что хотите удалить файл "${file.name}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.deleteFile(file);
          ConfirmModal.hide()
        },
      })
    },
    rename(file) {
      if (!file.name) {
        return;
      }
      return PromptModal.show({
        title: file.name,
        message: 'Введите новое имя файла',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        isString: true,
        declineHandler: () => {
          PromptModal.hide();
        },
        confirmHandler: async (name) => {
          await this.renameFile({file, name});
          PromptModal.hide();
        },
        clickOutside: true,
      });
    },
    copy(file) {
      if (!file.name) {
        return;
      }
      this.selectedFiles = [`${this.currentDirectory}/${file.name}`];
      this.$refs.fileCloudSelectCompany.show();
    },
    async selectCompany() {
      await this.copyFiles({
        files: this.selectedFiles,
        companyDirectory: `${this.departmentId}/${this.userId}/${this.selectedCompany.id}`
      });
      if (this.selectedFiles.length > 1) {
        this.$toast.success('Файлы успешно скопированы');
      } else {
        this.$toast.success('Файл успешно скопирован');
      }
      this.$refs.fileCloudSelectCompany.hide();
    }
  },
}
</script>
