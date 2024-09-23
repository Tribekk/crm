<template>
  <div class="p-4 mt-2">
    <div class="flex items-center justify-end w-100 mb-4">
      <yo-file
        @input="upload"
        label="Загрузить файлы"
        :multiple="true"
        classList="btn btn-sm cursor-pointer btn-primary inline-block mr-2"
      />
      <button class="btn btn-primary btn-sm inline-block">
        <i class="pi pi-plus-circle mr-2"/>
        Прикрепить файлы
      </button>
    </div>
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
</template>
<script>

import {mapActions, mapGetters} from "vuex";
import YoFile from "@app/components/_ui/YoFile.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "FilesSection",
  components: {YoFile},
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
