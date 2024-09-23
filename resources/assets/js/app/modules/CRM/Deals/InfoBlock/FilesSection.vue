<template>
  <div class="p-4 mt-2">
    <div class="flex items-center justify-end w-100 mb-4">
      <yo-file
        @input="upload"
        label="Загрузить файлы"
        :multiple="true"
        classList="btn btn-sm cursor-pointer btn-primary inline-block mr-2"
      />
      <button @click="$refs.fileCloudModal.show()" class="btn btn-primary btn-sm inline-block">
        <i class="pi pi-plus-circle mr-2"/>
        Прикрепить файлы
      </button>
    </div>
    <div
      class="file-form p-4"
      :class="{'file-form-dragging': isDragging}"
      @dragover="dragover"
      @dragleave="dragleave"
      @drop="drop"
    >
      <div
        v-for="attachment in dealAttachments"
        :key="attachment.id"
        class="flex gap-3 justify-space-between mt-2"
      >
        <div>
          {{ attachment.title }}
        </div>
        <div class="text-right">
          <button @click.prevent="download(attachment)" class="btn btn-sm inline-block mr-2" v-tooltip="'Скачать'">
            <i class="pi pi-download"/>
          </button>
          <button @click="deleteAttachment(attachment)" class="btn btn-sm inline-block" v-tooltip="'Удалить'">
            <i class="pi pi-trash"/>
          </button>
        </div>
      </div>
    </div>
    <modal id="file-cloud-modal" ref="fileCloudModal" size="full">
      <template v-slot:body>
        <file-cloud :readonly="true" @select="selectFiles"/>
      </template>
      <template v-slot:footer>
        <button @click="applySelectedFiles" class="btn _sm btn-primary mr-2">
          Прикрепить
        </button>
        <button @click="hideFileCloudModal" class="btn _sm _primary">
          Отменить
        </button>
      </template>
    </modal>
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";
import YoFile from "@app/components/_ui/YoFile.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import FileCloud from "@app/modules/CRM/FileCloud/FileCloud.vue";
import CompanyDirectory from "@app/modules/CRM/FileCloud/CompanyDirectory.vue";

export default {
  name: "FilesSection",
  components: {CompanyDirectory, FileCloud, Modal, YoFile},
  data() {
    return {
      isDragging: false,
      selectedFiles: [],
    };
  },
  computed: {
    ...mapGetters({
      dealAttachments: 'deal/dealAttachments',
    }),
    dealId() {
      return this.$route.params.id
    },
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
  },
  methods: {
    ...mapActions({
      loadDealAttachments: 'deal/loadDealAttachments',
      uploadDealAttachments: 'deal/uploadDealAttachments',
      addDealAttachmentsFromCloud: 'deal/addDealAttachmentsFromCloud',
      deleteDealAttachments: 'deal/deleteDealAttachments',
      downloadDealAttachment: 'deal/downloadDealAttachment',
    }),
    dragover(e) {
      e.preventDefault();
      this.isDragging = true;
    },
    dragleave() {
      this.isDragging = false;
    },
    drop(e) {
      e.preventDefault();
      this.isDragging = false;
      this.upload(e.dataTransfer.files);
    },
    async upload(files) {
      this.$loader.show();
      await this.uploadDealAttachments({dealId: this.dealId, files});
      this.$loader.hide();
    },
    download(attachment) {
      this.downloadDealAttachment({dealId: this.dealId, attachment});
    },
    deleteAttachment(attachment) {
      return ConfirmModal.show({
        title: 'Удаление файла',
        message: `Вы уверены, что хотите удалить файл "${attachment.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.deleteDealAttachments({
            dealId: this.dealId,
            attachmentIds: [attachment.id]
          });
          ConfirmModal.hide();
        },
      })
    },
    selectFiles(files) {
      this.selectedFiles = files;
    },
    applySelectedFiles() {
      this.addDealAttachmentsFromCloud({
        dealId: this.dealId,
        sourceLocations: this.selectedFiles
      });
      this.hideFileCloudModal();
    },
    hideFileCloudModal() {
      this.selectedFiles = [];
      this.$refs.fileCloudModal.hide();
    },
  },
  created() {
    this.loadDealAttachments(this.dealId);
  },
  watch: {
    dealId: {
      immediate: true,
      async handler(dealId) {
        if (!this.isNewDeal && dealId) {
          await this.loadDealAttachments(dealId);
        }
      }
    }
  }
}
</script>

<style scoped lang="scss">


.file-form {
  min-height: calc(100% - 260px);;
  position: relative;
  border: 1px dashed rgb(var(--color-gray-300));

  &.file-form-dragging {
    &:before {
      position: absolute;
      content: "";
      width: 100%;
      display: block;
      top: 0;
      right: 0;
      height: 100%;
      animation-name: awesome-background;
      animation-duration: 0.5s;
      animation-iteration-count: 1;
      background: rgb(245, 47, 169);
      background: radial-gradient(circle, rgba(245, 47, 169, 0.15) 0%, rgba(25, 190, 244, 0.1) 25%, rgba(25, 190, 244, 0) 80%, rgba(25, 190, 244, 0) 100%);
    }
  }
}
</style>
