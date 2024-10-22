<template>
  <div>
    <button
      class="btn btn-sm cursor-pointer ml-2 mb-2"
      :disabled="isRootDirectory"
      @click="selectRoot"
    >
      Файловое хранилище
    </button>
    <template v-if="!isRootDirectory">
      <span class="ml-2 mb-2">/</span>
      <button
        class="ml-2 mb-2 btn btn-sm cursor-pointer"
        :disabled="isDepartmentDirectory"
        @click="selectDepartment(department)"
      >
        {{ department.name }}
      </button>
    </template>
    <template v-if="isUserDirectory || isCompanyDirectory">
      <span class="ml-2 mb-2">/</span>
      <button
        class="ml-2 mb-2 btn btn-sm cursor-pointer"
        :disabled="isUserDirectory"
        @click="selectUser(user)"
      >
        {{ user.name }}
      </button>
    </template>
    <template v-if="isCompanyDirectory">
      <span class="ml-2 mb-2">/</span>
      <button class="ml-2 mb-2 btn btn-sm cursor-pointer" disabled>
        {{ company.name }}
      </button>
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
      isRootDirectory: 'fileCloud/isRootDirectory',
      isDepartmentDirectory: 'fileCloud/isDepartmentDirectory',
      isUserDirectory: 'fileCloud/isUserDirectory',
      isCompanyDirectory: 'fileCloud/isCompanyDirectory',
    }),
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
    }),
  },
}
</script>

<style>
@import "style.scss";
</style>
