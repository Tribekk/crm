<template>
  <div>
    <button
      :disabled="isRootDirectory"
      class="btn btn-sm cursor-pointer ml-2 mb-2"
      @click="selectRoot"
    >
      Файловое хранилище
    </button>
    <template v-if="!isRootDirectory">
      <span class="ml-2 mb-2">/</span>
      <button
        :disabled="isDepartmentDirectory"
        class="ml-2 mb-2 btn btn-sm cursor-pointer"
        @click="selectDepartment(department)"
      >
        {{ department.name }}
      </button>
    </template>
    <template v-if="isUserDirectory || isCompanyDirectory || isCompanyFolderDirectory">
      <span class="ml-2 mb-2">/</span>
      <button
        :disabled="isUserDirectory"
        class="ml-2 mb-2 btn btn-sm cursor-pointer"
        @click="selectUser(user)"
      >
        {{ user.name }}
      </button>
    </template>
    <template v-if="isCompanyDirectory || isCompanyFolderDirectory">
      <span class="ml-2 mb-2">/</span>
      <button
        :disabled="isCompanyDirectory"
        class="ml-2 mb-2 btn btn-sm cursor-pointer"
        @click="selectCompany(company)"
      >
        {{ company.name }}
      </button>
    </template>
    <template v-if="isCompanyFolderDirectory">
      <template v-for="(item, i) in folders">
        <span class="ml-2 mb-2">/</span>
        <button
          :disabled="i === folders.length - 1"
          class="ml-2 mb-2 btn btn-sm cursor-pointer"
          @click="selectFolder(item)"
        >
          {{ item.name }}
        </button>
      </template>
    </template>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";

export default {
  name: "BreadCrumbs",
  filters: {},
  computed: {
    ...mapGetters({
      department: 'fileCloud/department',
      user: 'fileCloud/user',
      company: 'fileCloud/company',
      folder: 'fileCloud/folder',
      isRootDirectory: 'fileCloud/isRootDirectory',
      isDepartmentDirectory: 'fileCloud/isDepartmentDirectory',
      isUserDirectory: 'fileCloud/isUserDirectory',
      isCompanyDirectory: 'fileCloud/isCompanyDirectory',
      isCompanyFolderDirectory: 'fileCloud/isCompanyFolderDirectory',
    }),
    folders() {
      let parent = '';
      return this.folder.id.split('/').map(folder => {
        parent = !!parent ? `${parent}/${folder}` : folder;
        return {
          id: parent,
          name: folder
        };
      });
    },
  },
  methods: {
    ...mapMutations({
      setRoot: 'fileCloud/setRoot',
      setDepartment: 'fileCloud/setDepartment',
      setUser: 'fileCloud/setUser',
      setCompany: 'fileCloud/setCompany',
    }),
    ...mapActions({
      selectRoot: 'fileCloud/selectRoot',
      selectDepartment: 'fileCloud/selectDepartment',
      selectUser: 'fileCloud/selectUser',
      selectCompany: 'fileCloud/selectCompany',
      selectFolder: 'fileCloud/selectFolder',
    }),
  },
}
</script>

<style>
@import "style.scss";
</style>
