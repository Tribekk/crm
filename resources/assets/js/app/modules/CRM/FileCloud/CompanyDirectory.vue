<template>
  <div
      @contextmenu.prevent="e => showDirectoryContextMenu(e)"
      class="content px-4 disk-content flex flex-wrap my-8"
  >
    <!-- Список файлов -->
    <div
        v-for="item in files"
        :key="item.id"
        class="disk-folder disk-item text-center cursor-pointer py-4 px-8"
        :class="{'selected': selectedFilesNames.includes(item.name)}"
        @contextmenu.prevent.stop="(event) => showMenu(event, item)"
        @dblclick="download(item)"
        @click.exact="selectSingleFile(item)"
        @click.ctrl="selectFile(item)"
    >
      <file-icon :extension="item.extension"/>
      <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
    </div>
    <!-- Модальное окно с выбором компании -->
    <modal id="file-cloud-select-company" ref="fileCloudSelectCompany" :scrollable="false">
      <template v-slot:title>
        Укажите, куда необходимо копировать
        {{ isSingleFileSelected ? 'файл' : 'файлы' }}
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
    <!-- Всплывающая панель -->
    <div v-if="hasSelectedFiles && !this.readonly" class="disk-folder-panel p-4">
      <div class="disk-folder-panel__content p-4 flex items-baseline justify-space-between">
        <div>
          <b v-if="isSingleFileSelected">{{ singleSelectedFile.name }}</b>
          <b v-else>Выбрано: {{ selectedFiles.length }}</b>
        </div>
        <div class="text-right">
          <button
              v-for="(item, i) in items"
              :key="i"
              v-if="item.isShow !== false"
              @click="handle(item)"
              class="btn btn-sm mr-2"
              v-tooltip="item.label"
          >
            <i v-if="item.icon" :class="`pi pi-${item.icon} mr-2`"/>
            <span v-html="item.label"/>
          </button>
          <button @click="clearSelectedFiles" class="btn btn-sm mr-2" v-tooltip="'Снять выделение'">
            <i class="pi pi-times"/>
          </button>
        </div>
      </div>
    </div>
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
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";

export default {
  name: "CompanyDirectory",
  components: {Modal, YoInputDropDownV2, FileIcon},
  props: {
    readonly: {
      type: Boolean,
      default: false,
    },
  },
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
  async created() {
    const company = await CrmCompanyService.getCompany(this.company.id);
    if (!company) {
      return;
    }
    this.selectedCompany = {
      entity: {
        fullName: company.entity.fullName,
        inn: company.entity.inn,
        ogrn: company.entity.ogrn,
      },
      id: company.id
    };
  },
  computed: {
    ...mapGetters({
      currentDirectory: 'fileCloud/currentDirectory',
      files: 'fileCloud/files',
      department: 'fileCloud/department',
      user: 'fileCloud/user',
      company: 'fileCloud/company',
      fileBuffer: 'fileCloud/fileBuffer',
      isEmptyFileBuffer: 'fileCloud/isEmptyFileBuffer',
      userId: 'user/id',
      departmentId: 'user/departmentId',
    }),
    canEdit() {
      return this.userId === this.user.id;
    },
    items() {
      let items = [
        {label: 'Скачать', icon: 'download', handle: this.downloadSelectedFiles},
        {label: 'Копировать себе', icon: 'file-import', handle: this.copyTo},
        {label: 'Копировать', icon: 'copy', handle: this.copyToBuffer},
      ];
      if (this.canEdit) {
        items.push({label: 'Удалить', icon: 'trash', handle: this.delete});
        items.push({label: 'Переименовать', icon: 'file-edit', handle: this.rename, isShow: this.isSingleFileSelected});
      }
      return items;
    },
    selectedFilesNames() {
      return this.selectedFiles.map(file => file.name);
    },
    hasSelectedFiles() {
      return this.selectedFiles.length > 0;
    },
    isSingleFileSelected() {
      return this.selectedFiles.length === 1;
    },
    isManyFileSelectedFile() {
      return this.selectedFiles.length > 0;
    },
    singleSelectedFile() {
      if (!this.hasSelectedFiles) {
        return null;
      }
      return this.selectedFiles[0];
    },
    isAllowedToPaste() {
      return !this.isEmptyFileBuffer && this.userId === this.user.id
    },
  },
  methods: {
    ...mapActions({
      downloadFile: 'fileCloud/downloadFile',
      deleteFiles: 'fileCloud/deleteFiles',
      renameFile: 'fileCloud/renameFile',
      copyFiles: 'fileCloud/copyFiles',
      loadFiles: 'fileCloud/loadFiles',
    }),
    ...mapMutations({
      fillFileBuffer: 'fileCloud/fillFileBuffer',
    }),
    showMenu(event, file) {
      if (this.readonly) {
        return;
      }
      YoContextMenu.show(event, this.items);
      this.selectedFiles = [file];
    },
    searchCompanies(query) {
      if (!String(query).trim()) {
        return Promise.resolve([]);
      }
      return CrmCompanyService.searchCompanies(query).then(list => list);
    },
    selectSingleFile(file) {
      if (!file.name) {
        return;
      }
      this.selectedFiles = this.selectedFilesNames.includes(file.name) ? [] : [file];
    },
    selectFile(file) {
      if (!file.name) {
        return;
      }
      this.selectedFiles.push(file);
    },
    clearSelectedFiles() {
      this.selectedFiles = [];
    },
    handle(item) {
      if (!item.handle) {
        return;
      }
      item.handle();
    },
    download(file) {
      if (this.readonly) {
        return;
      }
      this.downloadFile(file)
    },
    downloadSelectedFiles() {
      if (!this.hasSelectedFiles) {
        return;
      }
      this.selectedFiles.forEach(file => this.downloadFile(file));
    },
    delete() {
      if (!this.hasSelectedFiles) {
        return;
      }
      return ConfirmModal.show({
        title: this.isSingleFileSelected ? 'Удаление файла' : 'Удаление файлов',
        message: this.isSingleFileSelected
            ? `Вы уверены, что хотите удалить файл "${this.singleSelectedFile.name}"?`
            : `Вы уверены, что хотите удалить все выбранные файлы?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.deleteFiles(this.selectedFiles);
          ConfirmModal.hide();
          this.clearSelectedFiles()
        },
      })
    },
    rename() {
      if (!this.isSingleFileSelected) {
        return;
      }
      return PromptModal.show({
        title: this.singleSelectedFile.name,
        message: 'Введите новое имя файла',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        isString: true,
        declineHandler: () => {
          PromptModal.hide();
        },
        confirmHandler: async (name) => {
          await this.renameFile({file: this.singleSelectedFile, name});
          let file = {...this.singleSelectedFile, id: name, name: name};
          this.clearSelectedFiles();
          this.selectSingleFile(file);
          PromptModal.hide();
        },
        clickOutside: true,
      });
    },
    copyTo() {
      if (!this.hasSelectedFiles) {
        return;
      }
      this.$refs.fileCloudSelectCompany.show();
    },
    copyToBuffer() {
      this.fillFileBuffer(this.selectedFilesNames.map(name => `${this.currentDirectory}/${name}`))
    },
    async paste() {
      if (!this.isAllowedToPaste) {
        return
      }
      await this.copyFiles({
        files: this.fileBuffer,
        companyDirectory: `${this.department.id}/${this.user.id}/${this.company.id}`
      }).catch(e => {
        if (e.response?.status === 403) {
          this.$toast.error('Вы не можете вставлять файлы в чужую директорию')
        }
      })
      await this.loadFiles()
    },
    refreshDirectory() {
      this.loadFiles()
    },
    showDirectoryContextMenu(event) {
      if (this.readonly) {
        return;
      }
      let items = [
        {label: 'Обновить', icon: 'refresh', handle: this.refreshDirectory},
      ];
      if (this.isAllowedToPaste) {
        items.push({label: 'Вставить', icon: 'file-import', handle: this.paste})
      }
      YoContextMenu.show(event, items);
    },
    async selectCompany() {
      await this.copyFiles({
        files: this.selectedFilesNames.map(name => `${this.currentDirectory}/${name}`),
        companyDirectory: `${this.departmentId}/${this.userId}/${this.selectedCompany.id}`
      });
      this.$toast.success(this.isSingleFileSelected ? 'Файл успешно скопирован' : 'Файлы успешно скопированы');
      this.$refs.fileCloudSelectCompany.hide();
    }
  },
  watch: {
    selectedFiles() {
      this.$emit('select', this.selectedFilesNames.map(name => `${this.currentDirectory}/${name}`));
    }
  },
}
</script>
