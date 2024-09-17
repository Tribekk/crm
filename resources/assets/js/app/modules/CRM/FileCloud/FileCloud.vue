<template>
  <div
    :class="{'file-form': isCompanyDirectory, 'file-form-dragging': isCompanyDirectory && isDragging}"
    @dragover="dragover"
    @dragleave="dragleave"
    @drop="drop"
  >
    <div class="mt-4 flex items-baseline justify-space-between">
      <bread-crumbs />
      <create-company v-if="canCreateCompany" />
      <yo-file
        v-if="canUploadFile"
        @input="upload"
        label="Загрузить файл"
        :multiple="false"
        classList="ml-4 btn btn-sm cursor-pointer btn-primary"
      />
    </div>
    <div class="content px-4 disk-content flex flex-wrap gap-8">
      <template v-if="isRootDirectory">
        <div
          v-for="item in files"
          :key="item.id"
          class="disk-folder disk-item text-center cursor-pointer"
          v-tooltip="'Перейти в папку подразделения'"
          @dblclick="selectDepartment(item)"
        >
          <i class="pi pi-folder text-8xl text-gray-400 mb-2"/>
          <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
        </div>
      </template>
      <template v-else-if="isDepartmentDirectory">
        <div
          v-for="item in files"
          :key="item.id"
          class="disk-folder disk-item text-center cursor-pointer"
          v-tooltip="'Перейти в папку пользователя'"
          @dblclick="selectUser(item)"
        >
          <i class="pi pi-folder text-8xl text-gray-400 mb-2"/>
          <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
        </div>
      </template>
      <template v-else-if="isUserDirectory">
        <div
          v-for="item in files"
          :key="item.id"
          class="disk-folder disk-item text-center cursor-pointer"
          v-tooltip="'Перейти в папку компании'"
          @dblclick="selectCompany(item)"
        >
          <i class="pi pi-folder text-8xl text-gray-400 mb-2"/>
          <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
        </div>
      </template>
      <template v-else-if="isCompanyDirectory">
        <div
          v-for="item in files"
          :key="item.id"
          class="disk-folder disk-item text-center cursor-pointer"
        >
          <file-icon :extension="item.extension" />
          <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
        </div>
      </template>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";
import BreadCrumbs from "@app/modules/CRM/FileCloud/BreadCrumbs.vue";
import CreateCompany from "@app/modules/CRM/FileCloud/CreateCompany.vue";
import FileIcon from "@app/modules/CRM/FileCloud/FileIcon.vue";
import YoFile from "@app/components/_ui/YoFile.vue";

export default {
  name: "FileCloud",
  components: {YoFile, FileIcon, CreateCompany, BreadCrumbs},
  filters: {},
  computed: {
    ...mapGetters({
      department: 'fileCloud/department',
      user: 'fileCloud/user',
      company: 'fileCloud/company',
      files: 'fileCloud/files',
      isRootDirectory: 'fileCloud/isRootDirectory',
      isDepartmentDirectory: 'fileCloud/isDepartmentDirectory',
      isUserDirectory: 'fileCloud/isUserDirectory',
      isCompanyDirectory: 'fileCloud/isCompanyDirectory',
      userId: 'user/id',
    }),
    canCreateCompany() {
      return this.isUserDirectory && this.userId === this.user.id;
    },
    canUploadFile() {
      return this.isCompanyDirectory && this.userId === this.user.id;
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
      uploadFile: 'fileCloud/uploadFile',
      uploadFiles: 'fileCloud/uploadFiles',
    }),
    ...mapMutations({
      setDepartment: 'fileCloud/setDepartment',
      setUser: 'fileCloud/setUser',
      setCompany: 'fileCloud/setCompany',
    }),
    upload(file) {
      this.$loader.show();
      this.uploadFile(file);
      this.$loader.hide();
    },
    dragover(e) {
      e.preventDefault();
      if (!this.isCompanyDirectory) {
        return;
      }
      this.isDragging = true;
    },
    dragleave() {
      if (!this.isCompanyDirectory) {
        return;
      }
      this.isDragging = false;
    },
    drop(e) {
      e.preventDefault();
      if (!this.isCompanyDirectory) {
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
    },
    setStorage() {
      localStorage.setItem('file-cloud.department', JSON.stringify(this.department));
      localStorage.setItem('file-cloud.user', JSON.stringify(this.user));
      localStorage.setItem('file-cloud.company', JSON.stringify(this.company));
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
  }
}
</script>

<style>
@import "style.scss";
</style>
