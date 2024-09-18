<template>
  <div class="content px-4 disk-content flex flex-wrap my-8">
    <div
      v-for="item in files"
      :key="item.id"
      class="disk-folder disk-item text-center cursor-pointer py-4 px-8"
      :class="{'selected': (!!selectedDirectory && selectedDirectory.id === item.id) }"
      v-tooltip="'Перейти в папку компании'"
      @dblclick="selectCompany(item)"
      @contextmenu.prevent="(event) => showMenu(event, item)"
    >
      <i class="pi pi-folder text-8xl text-gray-400 mb-2"/>
      <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";
import YoContextMenu from "@app/components/_ui/YoContextMenu";

export default {
  name: "UserDirectory",
  filters: {},
  data() {
    return {
      selectedDirectory: null,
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
    canCopy() {
      return this.userId !== this.user.id;
    },
  },
  methods: {
    ...mapActions({
      selectCompany: 'fileCloud/selectCompany',
      copyDirectory: 'fileCloud/copyDirectory',
    }),
    showMenu(event, directory) {
      if (!this.canCopy) {
        return;
      }
      this.selectedDirectory = { ...directory };
      YoContextMenu.show(event, [{label: 'Копировать себе', icon: 'copy', handle: this.copy}]);
    },
    async copy() {
      await this.copyDirectory({
        companyDirectory: `${this.currentDirectory}/${this.selectedDirectory.id}`,
        userDirectory: `${this.departmentId}/${this.userId}`,
      });
      this.$toast.success('Папка компании успешно скопирована в вашу папку');
    },
  },
}
</script>
