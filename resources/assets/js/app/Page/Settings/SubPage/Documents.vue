<template>
  <div class="box"  id="agentProfileDocuments">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b">
      <h2 class="font-medium text-base mr-auto">
        Пакет документов
      </h2>
    </div>
    <div class="p-5">

      <div v-for="document in documents" :key="document.name" class="flex items-center mb-4">
        <div class="file">
          <a class="w-8 file__icon file__icon--directory"></a>
        </div>
        <div class="ml-4 w-2/3">
          <p class="font-medium">
            {{ document.isRequired ? `${ document.title }&nbsp;*` : document.title }}
          </p>
          <div class="flex items-center text-slate-500 text-xs mt-0.5">
            <a
              v-if="document.sigPath && document.sigPath !== ''"
              @click="showCertificate({document})"
              class="flex items-center"
            >
              [
              <svg-sign class="lucide w-3 h-3 mr-2"/>
              ЭЦП ]
            </a>
          </div>
        </div>
        <div class="ml-auto">
          <div
            v-if="document.uploaded"
            @click="downloadDocument(document)"
            class="btn btn-success btn-sm"
          >
            <svg-download class="lucide w-4 h-4 mr-2"/>
            Скачать
          </div>
          <a
            v-if="document.canBeGenerated === true && !(document.sigPath && document.sigPath !== '')"
            @click="generate(document)"
            class="btn btn-primary btn-sm"
          >
            <svg-refresh class="lucide w-4 h-4 mr-2"/>
            Обновить
          </a>

          <div v-if="document.canBeUploaded && ($store.getters['user/agent/isNew'] || $store.getters['user/agent/needSignFile'])">
            <input
              @input="uploadDocument(document, $event)"
              :ref="`file_${document.name}`"
              :name="document.name"
              :required="document.isRequired"
              type="file"
              hidden
            >
            <a
              @click="$refs[`file_${document.name}`][0].click()"
              class="dropdown-item"
            >
              <svg-upload class="lucide w-4 h-4 mr-2"/>
              Загрузить
            </a>
          </div>

        </div>

      </div>
      <div v-if="$store.getters['user/agent/isNew'] || $store.getters['user/agent/needSignFile']"
           class="card-row __between __b-top text-right">
        <ecp-buttons
          @sign="chooseCertificateToSign"
          :documents="documents"
        />
      </div>
    </div>
  </div>

</template>

<script>
import ApiAgentDocumentService from "@/js/api/AgentDocumentService";
import SvgUpload from "@app/components/svg/SvgUpload.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import EcpButtons from "@app/modules/Base/AgentDocument/EcpButtons.vue";
import EcpMixin from "@app/modules/Base/AgentDocument/mixins/ecp";
import SvgSign from "@app/components/svg/SvgSign.vue";

export default {
  name: 'Documents',
  components: { SvgSign, SvgDownload, SvgRefresh, SvgUpload, EcpButtons},
  mixins: [EcpMixin],
  data() {
    return {
      documents: [],
      serverHost: process.env.VUE_APP_API_HOST,
    }
  },
  created() {
    this.loadDocuments();
  },
  methods: {
    async loadDocuments() {
      const result = await ApiAgentDocumentService.getAuthDocuments();
      if (result) {
        this.documents = result.package;
      }
    },
    /**
     * Скачать документ
     * @param document
     */
    downloadDocument(document) {
      window.location.href = this.serverHost + `/api/v1/auth/agent/documents/download?document=${ document.name }`
    },
    /**
     * Загрузка документа
     */
    async uploadDocument(document, e) {
      const data = new FormData();
      data.append('filename', document.name);
      data.append('file', e.target.files[0]);
      const result = await ApiAgentDocumentService.uploadDocument(data);
      if (result) {
        document.path = result.path;
        document.fileName = result.fileName;
        document.uploaded = result.uploaded;
      }
    },
    /**
     * Генерировать заявление агента
     *
     * @param document
     * @returns {Promise<void>}
     */
    async generate(document) {
      const result = await ApiAgentDocumentService.generateAuthDocument(document.name)
      if (result) {
        document.path = result.path;
        document.fileName = result.fileName;
        document.uploaded = result.uploaded;
      }
    },
  },
};
</script>

<style lang="scss" scoped>
</style>
