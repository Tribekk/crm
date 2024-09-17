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
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";
import BreadCrumbs from "@app/modules/CRM/FileCloud/BreadCrumbs.vue";
import CreateCompany from "@app/modules/CRM/FileCloud/CreateCompany.vue";

export default {
  name: "FileCloud",
  components: {CreateCompany, BreadCrumbs},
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
  data() {
    return {}
  },
  async mounted() {
    await this.loadFiles();
  },
  beforeDestroy() {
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
  },
}
</script>

<style>
@import "style.scss";
</style>
