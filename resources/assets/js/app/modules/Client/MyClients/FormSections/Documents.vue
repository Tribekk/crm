<template>
  <accordion
    :state="state"
    title="Документы"
    description="Учредительные документы и документы подтверждающие финансово-хозяйственную деятельности"
  >
    <div class="row">
      <div
        v-for="document in documentListEnum"
        :key="document.name"
        class="col-sm-12"
      >
        <document
          :class="{'border-uploaded': document.uploaded}"
          @input="files => upload(document, files[0])"
          :document="document"
          :title="document.title"
          :show-download-button="false"
        >
        </document>
      </div>
    </div>
  </accordion>
</template>

<script>
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import {SectionsStateEnum} from "@/js/api/Enums/EnumList";
import Document from "@app/components/Business/Bid/_components/Document.vue";
import DocumentEnum from "@app/modules/Client/MyClients/Enums/DocumentEnum";
import Server from "@app/util/Server";
import {handleRequestException} from "@app/util/helper";
import _ from 'lodash'

export default {
  name: "Documents",

  components: {Document, Accordion},

  props: {
    uuid: {
      type: String,
      default: null,
    },
    fields: {
      type: Object,
      required: true,
    },
    state: {
      type: SectionsStateEnum
    }
  },

  data() {
      return {
        documentListEnum: []
      }
  },

  created() {
    this.createDocumentListEnum()
  },

  methods: {
    createDocumentListEnum() {
      this.documentListEnum = _.map(DocumentEnum, document => {
        document.isEditable = true
        document.canBeUploaded = true
        this.$set(document, 'uploaded', document.name in this.fields)
        return document
      })
    },
    async upload(document, file) {
      if (! this.uuid) {
        return
      }
      this.$loader.show();
      try {
        await this.uploadDocument(document, file)

        this.fields[document.name] = {
          uploaded: true,
          originalName: file.name,
        };
        this.$toast.success('Успешно');
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      this.$loader.hide();
    },

    async uploadDocument(document, file) {
      const form = new FormData();

      form.set('name', document.name);
      form.set('file', file);
      form.set('uuid', this.uuid);

      return await Server.post('/my-clients/upload', form)
        .then(() => {
          return Promise.resolve();
        })
        .catch((error) => {
          return Promise.reject(error);
        })
    }
  }
}
</script>

<style lang="scss" scoped>
  .border-uploaded {
    border-color: rgb(var(--color-green-500));
  }
</style>
