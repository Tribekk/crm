import Ecp from "@app/components/Business/Ecp";
import AgentDocumentService from "@/js/api/AgentDocumentService";

export default {

  data() {
    return {
      ecp: new Ecp(),
      signEvent: null,
    }
  },

  methods: {
    /**
     * Выбираем сертификат для подписания
     *
     * @returns {Promise<void>}
     */
    async chooseCertificateToSign() {
      this.$loader.show();
      await this.ecp.showCertificates();
      this.$loader.hide();
      if (this.signEvent) {
        this.ecp.getEcpListComponent().$off('sign', this.signEvent);
      }
      this.signEvent = async () => this.signDocuments();
      await this.ecp.getEcpListComponent().$on('sign', this.signEvent);
    },

    /**
     * Подписываем документы
     *
     * @returns {Promise<void>}
     */
    async signDocuments() {
      this.$loader.show();
      try {
        const codeDocuments = await AgentDocumentService.codeDocuments();
        const certificate = this.ecp.getSelectedCertificate();
        const {thumbprint} = certificate;
        let signedDocuments = {};
        for (const document of codeDocuments) {
          signedDocuments[document.name] = await this.ecp.sign(thumbprint, document.code);
        }
        const response = await AgentDocumentService.saveSignedDocuments({signedDocuments, certificate});
        this.$toast.success('Заявление и документы успешно направлены на проверку');
        this.$store.commit('user/agent/setStatus', response.data.status);
        this.$store.commit('user/agent/setNeedSignFile', false);
      } catch (e) {
        this.$toast.error('Ошибка подписания');
      }
      this.$loader.hide();
    },

    /**
     * Сертификат подписанного агентом документа
     *
     * @param document
     * @param type
     */
    showCertificate({document}) {
      const certificate = document.sigCertificate || {};
      const confirmed = document.sigInfo || {};
      const url = this.$server.downloadUrl(`/agent/documents/download?document=${document.name}&signed=true`);
      this.ecp.showCertificateInfo(certificate, confirmed, url);
    },
  }

}
