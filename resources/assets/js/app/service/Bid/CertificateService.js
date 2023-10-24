import {isIp} from "@app/util/helper";
import {SignerDTO} from "@app/components/Business/Ecp/CertificateService";

export default class CertificateService {

  /**
   * @param {object} bid
   * @returns {SignerDTO}
   */
  static prepareClientValidationDTO(bid) {
    if (isIp(bid.principal.inn)) {
      return this.prepareIpValidationDTO(bid);
    }
    return this.prepareUlValidationDTO(bid);
  }

  /**
   * @param {object} bid
   * @returns {SignerDTO}
   */
  static prepareUlValidationDTO(bid) {
    const signer = bid.principal.director.is_signer
      ? bid.principal.director : bid.principal.signer;

    return new SignerDTO({
      companyInn: bid.principal.inn,
      companyShortName: bid.principal.short_name,
      companyFullName: bid.principal.full_name,
      signerInn: signer.inn,
      signerFio: `${signer.last_name} ${signer.first_name} ${signer.middle_name}`,
      signerPosition: signer.position,
    });
  }

  /**
   * @param {object} bid
   * @returns {SignerDTO}
   */
  static prepareIpValidationDTO(bid) {
    const signer = bid.principal.beneficiaries[0];

    return new SignerDTO({
      companyInn: bid.principal.inn,
      companyShortName: bid.principal.short_name,
      companyFullName: bid.principal.full_name,
      signerInn: signer.inn,
      signerFio: `${signer.last_name} ${signer.first_name} ${signer.middle_name}`,
      signerPosition: null,
    });
  }

}

export {
  CertificateService,
};
