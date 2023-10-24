import AbstractService from "@app/service/Bid/AbstractService";
import {isIp} from "@app/util/helper";
import _ from 'lodash';
import {BankSlugsEnum} from "@/js/api/Enums/BankSlugEnum";
import {ContractTypesEnum} from "@/js/api/Enums/ContractTypesEnum";

class DisableConditions extends AbstractService {

  /**
   * Активность поля 'Фактический адрес'
   *
   * @returns {boolean}
   */
  realAddressDisabled() {
    return this.bid.principal.is_real_address_equals_legal === true;
  }

  /**
   * Активность поля 'Почтовый адрес'
   * @returns {boolean}
   */
  postAddressDisabled() {
    return this.bid.principal.is_post_address_equals_real === true;
  }

  beneficiaryInputDisabled(index) {
    if (!this.bid.principal.director) {
      return false;
    }
    if (isIp(this.bid.principal.inn)) {
      return false;
    }
    if (_.isNil(this.bid.principal.director.inn)) {
      return false;
    }
    return this.bid.principal.beneficiaries[index].inn === this.bid.principal.director.inn;
  }

  beneficiaryShareInputDisabled(index) {
    if (this.beneficiaryInputDisabled(index))  {
      return true;
    }

    return this.bid.principal
      .shareholders.some(shareholder => shareholder.inn === this.bid.principal.beneficiaries[index].inn)
  }

  beneficiaryRealAddressDisabled(index) {
    if (this.beneficiaryInputDisabled(index))  {
      return true;
    }
    return this.bid.principal.beneficiaries[index].is_real_address_equals_address === true;
  }

  beneficiaryIsRealAddressEqualsAddressDisabled(index) {
    return this.beneficiaryInputDisabled(index);
  }

  directorShareInputDisabled() {
    return this.bid.principal
      .shareholders.some(shareholder => shareholder.inn === this.bid.principal.director.inn);
  }


  shareholderInnDisabled(index) {
    return !this.bid.principal.shareholders[index].is_resident;
  }

  shareholderRealAddressDisabled(index) {
    return this.bid.principal.shareholders[index].is_real_address_equals_address === true;
  }

  directorRealAddressDisabled() {
    return this.bid.principal.director.is_real_address_equals_address === true;
  }

  signerRealAddressDisabled() {
    return this.bid.principal.signer.is_real_address_equals_address === true;
  }

  purchaseDisabled() {
    // для банка МКБ и типа контракта КГ номер закупки должен быть открыт для заполнения
    if (this.bid.bank_slug === BankSlugsEnum.BANK_MKB_INTEGRATION.slug && this.bid.contract_type === ContractTypesEnum.KG.id) {
      return false;
    }
    return true;
  }
}

export default DisableConditions;
