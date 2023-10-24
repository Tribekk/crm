import Vue from 'vue';

import CertificateListModal from "@app/components/Business/Ecp/CertificateListModal.vue";
import CertificateInfoModal from "@app/components/Business/Ecp/CertificateInfoModal.vue";

import {Ecp as EcpPlugin} from "@app/plugins/ecp";

export default class {

  #ecpListComponent;

  #ecpInfoComponent;

  #ecpListMounted = false;

  #ecpInfoMounted = false;

  #selectedCertificate = null;

  #certificates;

  #signerDTO;

  constructor() {
    this.ecpListComponent = new (Vue.extend(CertificateListModal))();
    this.ecpInfoComponent = new (Vue.extend(CertificateInfoModal))();
    this.certificates = [];
    this.listenEvents();
  }

  getEcpListComponent() {
    return this.ecpListComponent;
  }

  getSelectedCertificate() {
    return this.selectedCertificate;
  }

  getCertificates() {
    return this.certificates;
  }

  async showCertificates() {
    if (!this.ecpListMounted) {
      this.mountModalIntoDom();
    }
    if (this.getCertificates().length === 0) {
      await this.initPlugin();
    }
    this.ecpListComponent.show(this.getCertificates());
  }

  mountModalIntoDom() {
    const div = document.createElement('div')
    div.id = 'ecp-modal';
    document.body.appendChild(div);
    this.ecpListComponent.$mount('#ecp-modal');
    this.ecpListMounted = true;
  }

  mountEcpInfoModal() {
    const div = document.createElement('div')
    div.id = 'ecp-info-modal';
    document.body.appendChild(div);
    this.ecpInfoComponent.$mount('#ecp-info-modal');
    this.ecpInfoMounted = true;
  }

  showCertificateInfo(certificate, document, url, validationUrl = null) {
    if (!this.ecpInfoMounted) {
      this.mountEcpInfoModal();
    }
    this.ecpInfoComponent.show(certificate, document, url, validationUrl);
  }

  listenEvents() {
    this.getEcpListComponent().$on('sign', () => {
      this.selectedCertificate = this.getEcpListComponent().selectedCertificate;
    })
  }

  initPlugin() {
    return EcpPlugin.init()
      .then(certificates => {
        this.certificates = certificates || [];
      })
      .catch(e => {
        console.error(e);
      })
  }

  sign(thumbprint, base64) {
    return EcpPlugin.sign(thumbprint, base64);
  }

  coSign(thumbprint, base64) {
    return EcpPlugin.coSign(thumbprint, base64);
  }

  signHash(thumbprint, hash) {
    return EcpPlugin.signHash(thumbprint, hash);
  }

  /**
   * @param {SignerDTO} signerDTO
   */
  setSigner(signerDTO) {
    this.signerDTO = signerDTO;
    this.ecpListComponent.$props.signerDTO = this.signerDTO;
  }

  setValidationMethod(method) {
    this.ecpListComponent.$props.validationMethod = method;
  }
}
