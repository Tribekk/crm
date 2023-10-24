import AbstractService from "@app/service/Bid/AbstractService";

/**
 * Описывается логика установки значений, меняющихся не напрямую, а  в зависимости от других значений
 */
class ValueConditions extends AbstractService {

  entityHasSite() {
    return this.bid.principal.contact_site !== null
      && this.bid.principal.contact_site.trim() !== ''
  }

  directorRealAddressBankSlugs() {
    const realAddressField = this.store.getters?.fieldList?.fields?.director?.real_address;
    if (!realAddressField) {
      return [];
    }
    return realAddressField.getBankSlugs() || [];
  }

  signerRealAddressBankSlugs() {
    const realAddressField = this.store.getters?.fieldList?.fields?.director?.signer_real_address;
    if (!realAddressField) {
      return [];
    }
    return realAddressField.getBankSlugs() || [];
  }

  beneficiaryRealAddressBankSlugs(index) {
    const realAddressField = this.store.getters?.fieldList?.fields?.beneficiaries?.real_address;

    if (!realAddressField) {
      return false;
    }

    return realAddressField.getBankSlugs(index) || [];
  }

  customerRealAddressBankSlugs() {
    const realAddressField = this.store.getters?.fieldList?.fields?.bid?.['customer.real_address'];
    if (!realAddressField) {
      return [];
    }
    return realAddressField.getBankSlugs() || [];
  }

}

export default ValueConditions;
