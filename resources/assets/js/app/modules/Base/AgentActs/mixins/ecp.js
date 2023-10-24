import Ecp from "@app/components/Business/Ecp";
import AgentActsService from "@/js/api/AgentActsService";
import {SignerDTO} from "@app/components/Business/Ecp/CertificateService";
import {mapGetters} from "vuex";

export default {

  computed: {
    ...mapGetters({
      agentInn: 'user/agent/inn',
      isAgent: 'user/isAgent',
      checkEcpWhenActSigning: 'user/agent/checkEcpWhenActSigning'
    })
  },

  data() {
    return {
      ecp: new Ecp(),
      signEvent: null,
    }
  },

  created() {
    if (this.isAgent && this.checkEcpWhenActSigning) {
      let signerDto =  new SignerDTO({
        companyInn: this.agentInn,
        companyShortName: null,
        companyFullName: null,
        signerInn: null,
        signerFio: null,
        signerPosition: null,
      });
      this.ecp.setSigner(signerDto)
      this.ecp.setValidationMethod('light')
    }
  },
  methods: {
    async chooseCertificateToSign(acts) {
      this.$loader.show();
      await this.ecp.showCertificates();
      this.$loader.hide();

      let actsToSign = acts;
      if (!Array.isArray(acts)) {
        actsToSign = [acts];
      }

      if (this.signEvent) {
        this.ecp.getEcpListComponent().$off('sign', this.signEvent);
      }

      this.signEvent = () => this.signActs(actsToSign);
      this.ecp.getEcpListComponent().$on('sign', this.signEvent);
    },

    showCertificate(act, type) {
      const certificate = act.certificates ? act.certificates[type] : {};
      const document = act.confirmed ? act.confirmed[type] : {};
      const url = this.$server.downloadUrl(`/auth/agent/acts/${act.id}/download-signed`);
      this.ecp.showCertificateInfo(certificate, document, url);
    },

    async signActs(acts) {
      this.$loader.show();
      try {
        for (const act of acts) {
          if (!this.shouldSignAct(act)) {
            continue;
          }
          await this.signAct(act, false);
        }
        this.$toast.success('Успешно подписано');
        await this.loadActs();
      } catch (e) {
        console.error(e);
        this.$toast.error('Ошибка подписания');
      }
      this.$loader.hide();
    },

    shouldSignAct(act) {
      if (this.side === 'bank') {
        // TODO: добавить константы
        return (act.sig_flag & 2) === 0;
      }
      if (this.side === 'agent') {
        // TODO: добавить константы
        return (act.sig_flag & 1) === 0;
      }
      return false;
    },

    async signAct(act) {

      const base64 = await AgentActsService.getActBase64(act.id);
      const certificate = this.ecp.getSelectedCertificate();
      const {thumbprint} = certificate;

      let signature;

      if (act.sig_flag === 0) {
        signature = await this.ecp.sign(thumbprint, base64);
      } else {
        signature = await this.ecp.coSign(thumbprint, base64);
      }

      const data = {
        type: this.side,
        signature: signature,
        certificate: certificate,
      };
      await AgentActsService.saveSignature(act.id, data);
    },
  }

}
