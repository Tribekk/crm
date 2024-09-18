<template>
  <div class="content px-4 disk-content flex flex-wrap my-8">
    <div
      v-for="item in files"
      :key="item.id"
      class="disk-folder disk-item text-center cursor-pointer py-4 px-8"
      v-tooltip="'Перейти в папку подразделения'"
      @dblclick="selectDepartment(item)"
    >
      <i class="pi pi-folder text-8xl text-gray-400 mb-2"/>
      <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";

export default {
  name: "RootDirectory",
  filters: {},
  computed: {
    ...mapGetters({
      files: 'fileCloud/files',
    }),
  },
  methods: {
    ...mapActions({
      selectDepartment: 'fileCloud/selectDepartment',
    }),
  },
}
</script>
