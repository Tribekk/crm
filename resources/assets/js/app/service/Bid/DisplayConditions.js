import AbstractService from "@app/service/Bid/AbstractService";
import CountriesEnum from "@/js/api/Enums/ContriesEnum";
import {isIp} from "@app/util/helper";
import _ from 'lodash';
import {BiddingLawEnum} from "@/js/api/Enums/EnumList";

class DisplayConditions extends AbstractService {

  /**
   * Отображать список лицензий принципала
   *
   * @returns {boolean}
   */
  displayLicenseList() {
    return this.bid.principal.is_license_activity === true;
  }

  /**
   * Отображать поля ЕИО
   *
   * @returns {boolean}
   */
  displayDirectorInput() {
    return !isIp(this.bid.principal.inn);
  }

  displayPurchaseCodeInput() {
    return this.bid.bidding_law === BiddingLawEnum.FZ_44.getId();
  }

  /**
   * Отображать поля подписанта
   *
   * @returns {boolean}
   */
  displaySignerInput() {
    if (isIp(this.bid.principal.inn)) {
      return false;
    }
    return this.bid.principal.director?.is_signer === false;
  }

  /**
   * Отображать селект с типом документа для ЕИО
   *
   * @returns {boolean}
   */
  displayDirectorDocumentTypeSelect() {
    if (!this.displayDirectorInput()) {
      return false;
    }
    return this.bid.principal.director?.citizenship !== CountriesEnum.COUNTRY_RU.getTitle();
  }

  /**
   * Отображать поле "Совпадает с адресом регистрации" под полем "Фактический адрес – адрес местонахождения" для директора
   *
   * @returns {boolean}
   */
  displayDirectorIsRealAddressEqualsAddress() {
    if (!this.displayDirectorInput()) {
      return false;
    }
    const realAddressField = this.store.getters?.fieldList?.fields?.director?.real_address;
    if (!realAddressField) {
      return false;
    }
    return !realAddressField.isHidden() && realAddressField.isIncluded();
  }

  /**
   * Отображать селект с типом документа для подписанта
   *
   * @returns {boolean}
   */
  displaySignerDocumentTypeSelect() {
    if (!this.displaySignerInput()) {
      return false;
    }
    return this.bid.principal.signer?.citizenship !== CountriesEnum.COUNTRY_RU.getTitle();
  }

  /**
   * Отображать поле "Совпадает с адресом регистрации" под полем "Фактический адрес – адрес местонахождения" для подписанта
   *
   * @returns {boolean}
   */
  displaySignerIsRealAddressEqualsAddress() {
    if (!this.displaySignerInput()) {
      return false;
    }
    const realAddressField = this.store.getters?.fieldList?.fields?.director?.signer_real_address;
    if (!realAddressField) {
      return false;
    }
    return !realAddressField.isHidden() && realAddressField.isIncluded();
  }

  /**
   * Отображать даты полномочий БФ
   *
   * @param index
   * @returns {boolean}
   */
  displayBeneficiaryPowerDocument(index) {
    return this.bid.principal.beneficiaries[index].other_boards_of_directors === true;
  }

  /**
   * Отображать селект с типом документа для бенефициара
   *
   * @param index
   * @returns {boolean}
   */
  displayBeneficiaryDocumentTypeSelect(index) {
    return this.bid.principal.beneficiaries[index].citizenship !== CountriesEnum.COUNTRY_RU.getTitle();
  }

  /**
   * @param index
   * @returns {boolean}
   */
  displayBeneficiaryPublicRelativeInputs(index) {
    if (this.bid.principal.director?.inn && this.bid.principal.beneficiaries[index].inn === this.bid.principal.director?.inn) {
      return false;
    }
    return this.bid.principal.beneficiaries[index].is_public_person;
  }

  /**
   * @param index
   * @returns {boolean}
   */
  displayBeneficiaryPosition(index) {
    return !isIp(this.bid.principal.beneficiaries[index]?.inn);
  }

  displayBeneficiaryIsRealAddressEqualsAddress() {
    const realAddressField = this.store.getters?.fieldList?.fields?.beneficiaries?.real_address;

    if (!realAddressField) {
      return false;
    }
    return !realAddressField.isHidden() && realAddressField.isIncluded();
  }

  /**
   * Отображение поля Суммы аванса
   *
   * @returns {boolean}
   */
  displayAvansSumInput() {
    return this.bid.extended.avans === true;
  }

  /**
   * Отображать причину переобеспечения
   * @returns {boolean}
   */
  displayOversupplyReason() {
    return this.bid.extended.is_oversupply === true;
  }

  /**
   * Наименование банка лишенного лицензии (используется для МКБ)
   * @returns {boolean}
   */
  displayRevokedLicenseBankName() {
    return this.bid.extended.oversupply_reason === 'revoke';
  }

  /**
   *  Отображение селекта 'Вид залогового имущества'
   *
   * @returns {boolean}
   */
  displayPledgeTypeSelect() {
    return this.bid.principal.has_extra_pledge === true;
  }

  /**
   * @returns {boolean}
   */
  displayPrincipalKpp() {
    return !isIp(this.bid.principal.inn);
  }

  /**
   * @returns {boolean}
   */
  displayPrincipalHasSiteSelect() {
    return this.store.getters?.fieldList?.fields?.principal?.contact_site?.included;
  }

  /**
   * @returns {boolean}
   */
  displayPrincipalContactSite() {
    return this.misc.bid.principal.has_site;
  }

  /**
   * @returns {boolean}
   */
  displayPrincipalContactPosition() {
    return !isIp(this.bid.principal.inn);
  }

  hasCustomer() {
    return !_.isNil(this.originalBid.customer);
  }

  displayCustomerInn() {
    if (!this.hasCustomer()) {
      return false;
    }
    return _.isNil(this.originalBid.customer.inn)
      || String(this.originalBid.customer.inn).trim() === '';
  }

  displayCustomerKpp() {
    if (!this.hasCustomer()) {
      return false;
    }
    return _.isNil(this.originalBid.customer.kpp)
      || String(this.originalBid.customer.kpp).trim() === '';
  }

  displayCustomerOgrn() {
    if (!this.hasCustomer()) {
      return false;
    }
    return _.isNil(this.originalBid.customer.ogrn)
      || String(this.originalBid.customer.ogrn).trim() === '';
  }

  displayCustomerOktmo() {
    if (!this.hasCustomer()) {
      return false;
    }
    return _.isNil(this.originalBid.customer.oktmo)
      || String(this.originalBid.customer.oktmo).trim() === '';
  }

  displayCustomerFullName() {
    if (!this.hasCustomer()) {
      return false;
    }
    return _.isNil(this.originalBid.customer.full_name)
      || String(this.originalBid.customer.full_name).trim() === '';
  }

  displayCustomerLegalAddress() {
    if (!this.hasCustomer()) {
      return false;
    }
    const address = this.originalBid.customer.legal_address?.strOrigin
      || this.originalBid.customer.legal_address?.str;

    return _.isNil(address) || String(address).trim() === '';
  }

  displayCustomerRealAddress() {
    if (!this.hasCustomer()) {
      return false;
    }
    const address = this.originalBid.customer.real_address?.strOrigin
      || this.originalBid.customer.real_address?.str;

    return _.isNil(address) || String(address).trim() === '';
  }

  displayCustomerIsRealAddressEqualsAddress() {
    const realAddressField = this.store.getters?.fieldList?.fields?.bid?.['customer.real_address'];
    if (!realAddressField) {
      return false;
    }
    return !realAddressField.isHidden() && realAddressField.isIncluded();
  }

  displayShareholderKpp(index) {
    return this.bid.principal.shareholders[index].inn && this.bid.principal.shareholders[index].inn.length === 10;
  }

  displayShareholderOgrn(index) {
    return this.displayShareholderKpp(index)
  }

  fieldsForShareholderIp(index) {
    return isIp(this.bid.principal.shareholders[index].inn)
      && this.bid.principal.shareholders[index].share
      && this.bid.principal.shareholders[index].share.percentagePlain < 25
  }

  displayShareholderBirthDate(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderBirthPlace(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderDocumentSeries(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderDocumentNumber(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderDocumentDate(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderDocumentCode(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderDocumentIssued(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderContactPhone(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderContactEmail(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderAddress(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderRealAddress(index) {
    return this.fieldsForShareholderIp(index)
  }

  displayShareholderRealAddressEqualsAddressCheckbox(index) {
    return this.fieldsForShareholderIp(index)
  }
}

export default DisplayConditions;
