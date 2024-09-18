<template>
  <div class="content px-4 disk-content flex flex-wrap gap-8">
    <div
      v-for="item in files"
      :key="item.id"
      class="disk-folder disk-item text-center cursor-pointer"
      @contextmenu.prevent="(event) => showMenu(event, item)"
    >
      <file-icon :extension="item.extension"/>
      <h2 class="text-base text-gray-800 word-break-all">{{ item.name }}</h2>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";
import FileIcon from "@app/modules/CRM/FileCloud/FileIcon.vue";
import YoContextMenu from "@app/components/_ui/YoContextMenu";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "CompanyDirectory",
  components: {FileIcon},
  filters: {},
  computed: {
    ...mapGetters({
      files: 'fileCloud/files',
    }),
  },
  data() {
    return {
      items: [
        {
          label: 'Скачать',
          icon: 'download',
          handle: this.download,
        },
        {
          label: 'Удалить',
          icon: 'trash',
          handle: this.delete,
        },
        // {
        //   label: 'Переименовать',
        //   icon: 'file-edit',
        //   handle: this.rename,
        // },
        // {
        //   label: 'Копировать себе',
        //   icon: 'copy',
        //   handle: this.copy,
        // },
      ],
    };
  },
  methods: {
    ...mapActions({
      downloadFile: 'fileCloud/downloadFile',
      deleteFile: 'fileCloud/deleteFile',
    }),
    showMenu(event, file) {
      YoContextMenu.show(event, this.items, file);
    },
    download(file) {
      if (!file.name) {
        return;
      }
      this.downloadFile(file);
    },
    delete(file) {
      if (!file.name) {
        return;
      }
      return ConfirmModal.show({
        title: 'Удаление файла',
        message: `Вы уверены, что хотите удалить файл "${file.name}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.deleteFile(file);
          ConfirmModal.hide()
        },
      })
    },
    rename(file) {
      if (!file.id) {
        return;
      }

    },
    copy(file) {
      if (!file.id) {
        return;
      }

    },
  },
}
</script>
