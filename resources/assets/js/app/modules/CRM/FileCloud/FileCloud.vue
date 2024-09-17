<template>
  <div>
    <div class="mt-4 flex items-baseline justify-space-between">
      <bread-crumbs />
      <create-company />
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
          <h2 class="text-base text-gray-800">{{ item.name }}</h2>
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
          <h2 class="text-base text-gray-800">{{ item.name }}</h2>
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
          <h2 class="text-base text-gray-800">{{ item.name }}</h2>
        </div>
      </template>
      <template v-else-if="isCompanyDirectory">
        <div
          v-for="item in files"
          :key="item.id"
          class="disk-folder disk-item text-center cursor-pointer"
        >
          <file-icon :extension="item.extension" />
          <h2 class="text-base text-gray-800 mt-2">{{ item.name }}</h2>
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

export default {
  name: "FileCloud",
  components: {FileIcon, CreateCompany, BreadCrumbs},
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
    }),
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
    }),
    ...mapMutations({
      setDepartment: 'fileCloud/setDepartment',
      setUser: 'fileCloud/setUser',
      setCompany: 'fileCloud/setCompany',
    }),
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
