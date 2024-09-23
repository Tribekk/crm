<template>
  <div
    @contextmenu.prevent="e => showDirectoryContextMenu(e)"
    class="content px-4 disk-content flex flex-wrap my-8"
  >
    <div
      v-for="item in files"
      :key="item.id"
      class="disk-folder disk-item text-center cursor-pointer py-4 px-8"
      :class="{'selected': (!!selectedDirectory && selectedDirectory.id === item.id) }"
      v-tooltip="'Перейти в папку компании'"
      @dblclick="selectCompany(item)"
      @contextmenu.prevent.stop="(event) => showMenu(event, item)"
    >
      <i class="pi pi-folder text-8xl text-gray-400 mb-2"/>
      <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";
import YoContextMenu from "@app/components/_ui/YoContextMenu";

export default {
  name: "UserDirectory",
  props: {
    readonly: {
      type: Boolean,
      default: false,
    },
  },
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
      companyBuffer: 'fileCloud/companyBuffer',
      isEmptyCompanyBuffer: 'fileCloud/isEmptyCompanyBuffer',
      userId: 'user/id',
      departmentId: 'user/departmentId',
    }),
    isAllowedToPaste() {
      return !this.isEmptyCompanyBuffer && this.userId === this.user.id
    },
  },
  methods: {
    ...mapActions({
      selectCompany: 'fileCloud/selectCompany',
      copyDirectory: 'fileCloud/copyDirectory',
      loadFiles: 'fileCloud/loadFiles',
    }),
    ...mapMutations({
      fillCompanyBuffer: 'fileCloud/fillCompanyBuffer',
    }),
    showMenu(event, directory) {
      if (this.readonly) {
        return;
      }
      if (this.userId === this.user.id) {
        return false
      }
      this.selectedDirectory = { ...directory };
      YoContextMenu.show(
        event,
        [
          {label: 'Копировать себе', icon: 'file-import', handle: this.copyTo},
          {label: 'Копировать', icon: 'copy', handle: this.copyToBuffer},
        ]
      )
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
    async paste() {
      if (!this.isAllowedToPaste) {
        return
      }
      await this.copyDirectory({
        companyDirectory: this.companyBuffer,
        userDirectory: `${this.departmentId}/${this.userId}`,
      });
      await this.loadFiles()
      this.$toast.success('Папка компании успешно скопирована в вашу папку');
    },
    refreshDirectory() {
      this.loadFiles()
    },
    async copyTo() {
      await this.copyDirectory({
        companyDirectory: `${this.currentDirectory}/${this.selectedDirectory.id}`,
        userDirectory: `${this.departmentId}/${this.userId}`,
      });
      this.$toast.success('Папка компании успешно скопирована в вашу папку');
    },
    copyToBuffer() {
      this.fillCompanyBuffer(`${this.currentDirectory}/${this.selectedDirectory.id}`)
    },
  },
}
</script>
