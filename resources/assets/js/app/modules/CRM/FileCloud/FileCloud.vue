<template>
  <div
    :class="{
      'file-form': (isCompanyDirectory || isCompanyFolderDirectory) && !readonly,
      'file-form-dragging': (isCompanyDirectory || isCompanyFolderDirectory) && isDragging
    }"
    @dragover="dragover"
    @dragleave="dragleave"
    @drop="drop"
  >
    <div class="mt-4 flex items-center justify-space-between">
      <bread-crumbs/>
      <div class="flex items-center">
        <file-cloud-sort @change="loadFiles"/>
        <create-company v-if="canCreateCompany"/>
        <div v-else class="flex items-center">
          <button
            v-if="canCreateDirectory"
            @click="createDirectory"
            class="ml-4 btn btn-sm cursor-pointer"
          >
            <i class="pi pi-plus text-xs mr-2"/>
            Новая папка
          </button>
          <yo-file
            v-if="canUploadFile"
            @input="upload"
            label="Загрузить файл"
            :multiple="false"
            classList="ml-4 btn btn-sm cursor-pointer btn-primary"
          />
          <button
            v-if="showToHome"
            @click="toHome"
            class="ml-4 btn btn-sm cursor-pointer"
          >
            <i class="pi pi-home text-xs mr-2"/>
            В свою папку
          </button>
        </div>
      </div>
    </div>
    <root-directory v-if="isRootDirectory"/>
    <department-directory v-else-if="isDepartmentDirectory"/>
    <user-directory v-else-if="isUserDirectory"  :readonly="readonly" />
    <company-directory v-else :readonly="readonly" @select="files => $emit('select', files)"/>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";
import BreadCrumbs from "@app/modules/CRM/FileCloud/BreadCrumbs.vue";
import CreateCompany from "@app/modules/CRM/FileCloud/CreateCompany.vue";
import YoFile from "@app/components/_ui/YoFile.vue";
import RootDirectory from "@app/modules/CRM/FileCloud/RootDirectory.vue";
import DepartmentDirectory from "@app/modules/CRM/FileCloud/DepartmentDirectory.vue";
import UserDirectory from "@app/modules/CRM/FileCloud/UserDirectory.vue";
import CompanyDirectory from "@app/modules/CRM/FileCloud/CompanyDirectory.vue";
import FileCloudSort from "@app/modules/CRM/FileCloud/FileCloudSort.vue";

export default {
  name: "FileCloud",
  components: {
    FileCloudSort,
    CompanyDirectory,
    UserDirectory,
    DepartmentDirectory,
    RootDirectory,
    YoFile,
    CreateCompany,
    BreadCrumbs
  },
  props: {
    readonly: {
      type: Boolean,
      default: false,
    },
  },
  computed: {
    ...mapGetters({
      department: 'fileCloud/department',
      user: 'fileCloud/user',
      company: 'fileCloud/company',
      folder: 'fileCloud/folder',
      files: 'fileCloud/files',
      currentDirectory: 'fileCloud/currentDirectory',
      isRootDirectory: 'fileCloud/isRootDirectory',
      isDepartmentDirectory: 'fileCloud/isDepartmentDirectory',
      isUserDirectory: 'fileCloud/isUserDirectory',
      isCompanyDirectory: 'fileCloud/isCompanyDirectory',
      isCompanyFolderDirectory: 'fileCloud/isCompanyFolderDirectory',
      userId: 'user/id',
      userName: 'user/fioStr',
      departmentId: 'user/departmentId',
      departmentName: 'user/departmentName',
    }),
    canCreateCompany() {
      return this.isUserDirectory && this.userId === this.user.id && !this.readonly;
    },
    canCreateDirectory() {
      return (this.isCompanyDirectory || this.isCompanyFolderDirectory)
        && !this.readonly;
    },
    canUploadFile() {
      return (this.isCompanyDirectory || this.isCompanyFolderDirectory)
        && this.userId === this.user.id && !this.readonly;
    },
    showToHome() {
      return this.home !== this.currentDirectory && !!this.departmentId;
    },
    home() {
      return `${this.departmentId}/${this.userId}`;
    },
  },
  data() {
    return {
      isDragging: false,
    };
  },
  async mounted() {
    this.restoreStorage();
    await this.loadFiles();
  },
  methods: {
    ...mapActions({
      loadFiles: 'fileCloud/loadFiles',
      selectDepartment: 'fileCloud/selectDepartment',
      selectUser: 'fileCloud/selectUser',
      selectCompany: 'fileCloud/selectCompany',
      createFolder: 'fileCloud/createFolder',
      uploadFile: 'fileCloud/uploadFile',
      uploadFiles: 'fileCloud/uploadFiles',
    }),
    ...mapMutations({
      setDepartment: 'fileCloud/setDepartment',
      setUser: 'fileCloud/setUser',
      setCompany: 'fileCloud/setCompany',
      setFolder: 'fileCloud/setFolder',
    }),
    toHome() {
      this.selectDepartment({
        id: this.departmentId,
        name: this.departmentName,
      });
      this.selectUser({
        id: this.userId,
        name: this.userName,
      });
      this.selectCompany(null);
      this.setFolder(null);
    },
    createDirectory() {
      this.$loader.show();
      this.createFolder()
      this.$loader.hide();
    },
    upload(file) {
      this.$loader.show();
      this.uploadFile(file);
      this.$loader.hide();
    },
    dragover(e) {
      e.preventDefault();
      if (!(this.isCompanyDirectory || this.isCompanyFolderDirectory) || this.readonly) {
        return;
      }
      this.isDragging = true;
    },
    dragleave() {
      if (!(this.isCompanyDirectory || this.isCompanyFolderDirectory) || this.readonly) {
        return;
      }
      this.isDragging = false;
    },
    drop(e) {
      e.preventDefault();
      if (!(this.isCompanyDirectory || this.isCompanyFolderDirectory) || this.readonly) {
        return;
      }
      this.isDragging = false;
      this.uploadFiles(e.dataTransfer.files);
    },
    restoreStorage() {
      if (localStorage.getItem('file-cloud.department')) {
        this.setDepartment(JSON.parse(localStorage.getItem('file-cloud.department')))
      }
      if (localStorage.getItem('file-cloud.user')) {
        this.setUser(JSON.parse(localStorage.getItem('file-cloud.user')))
      }
      if (localStorage.getItem('file-cloud.company')) {
        this.setCompany(JSON.parse(localStorage.getItem('file-cloud.company')))
      }
      if (localStorage.getItem('file-cloud.folder')) {
        this.setFolder(JSON.parse(localStorage.getItem('file-cloud.folder')))
      }
    },
    setStorage() {
      localStorage.setItem('file-cloud.department', JSON.stringify(this.department));
      localStorage.setItem('file-cloud.user', JSON.stringify(this.user));
      localStorage.setItem('file-cloud.company', JSON.stringify(this.company));
      localStorage.setItem('file-cloud.folder', JSON.stringify(this.folder));
    },
  },
  watch: {
    department() {
      this.setStorage();
    },
    user() {
      this.setStorage();
    },
    company() {
      this.setStorage();
    },
    folder() {
      this.setStorage();
    },
  }
}
</script>

<style>
@import "style.scss";
</style>
