<template>
  <div class="box p-4 mt-5 ">
    <div v-for="document in documents" :key="document.name" class="flex items-center mb-4">
      <div class="file">
        <a class="w-8 file__icon file__icon--directory"></a>
      </div>
      <div class="ml-4">
        <label class="font-medium flex items-center">
          {{ document.isRequired ? `${ document.title }&nbsp;*` : document.title }}
          <a
            v-if="document.uploaded"
            class="ml-4 text-green-700 flex items-center"
            :href="serverHost + `/api/v1/agents/${agent.id}/documents/download?document=${document.name}`"
          >
            [
            <svg-download class="lucide w-4 h-4 mr-2"/>
            скачать
            ]
          </a>
        </label>
        <div class="flex items-center text-slate-500 text-xs mt-0.5">
          40 KB

          <a
            v-if="document.sigPath && document.sigPath !== ''" @click="showCertificate(document)"
            class="ml-2 flex items-center"
          >

            [ <svg-sign class="lucide w-3 h-3 mr-2"/> ЭЦП ]
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Ecp from "@app/components/Business/Ecp";
import ApiAgentDocumentService from "@/js/api/AgentDocumentService";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import SvgSign from "@app/components/svg/SvgSign.vue";

export default {
  name: 'Documents',
  components: { SvgSign, SvgDownload },
  props: {
    agent: {
      required: true
    },
  },
  data() {
    return {
      ecp: new Ecp(),
      documents: [],
      serverHost: process.env.VUE_APP_API_HOST,
    }
  },
  created() {
    this.loadDocuments();
  },
  methods: {
    async loadDocuments() {
      const result = await ApiAgentDocumentService.getDocuments(this.agent.id);
      if (result) {
        this.documents = result.package;
      }
    },
    showCertificate(document) {
      const url = this.$server.downloadUrl(`/agents/${this.agent.id}/documents/download?document=${document.name}&signed=true`);
      this.ecp.showCertificateInfo(document.sigCertificate, document, url);
    },
  }
};
</script>

<style lang="scss" scoped>
.document-list {
  display: flex;

  .document-title {
    flex: 1;
    max-width: 60%;
  }

  .action-list {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    *{
      margin-right: 5px
    }
  }

}

@media (max-width: 480px) {
  .document-list {
    flex-direction: column;
    .document-title {
      max-width: 100%;
    }
    .action-list {
      margin-top: 10px;
      justify-content: flex-start;
      *{
        margin-right: 10px
      }
    }
  }
}

</style>
