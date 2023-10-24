import AbstractService from "@app/service/Bid/AbstractService";
import {DocumentTypeEnum} from "@/js/api/Enums/EnumList";

/**
 * Динамические правила для полей
 */
class RulesService extends AbstractService {

  /**
   * @returns {object}
   */
  shareholderShareRules() {
    const rules = {required: true, notEmptyShare: true};

    // При превышении доли добавляем правило валидации shareholdersShareSumValid, которое всегда возвращает false
    if (this.store.getters.shareholdersShareSumTimesHundred !== 100 * 100) {
      rules.shareholdersShareSumValid = true;
    }

    return rules;
  }

  directorDocumentSeriesRule() {
    const rules = {required: true};
    const documentType = this.store.getters.bid.principal?.director?.document_type
      || DocumentTypeEnum.PASSPORT.getId();
    if (documentType === DocumentTypeEnum.PASSPORT.getId()) {
      rules['length'] = 4;
    }
    return rules;
  }

  directorDocumentNumberRule() {
    const rules = {required: true};
    const documentType = this.store.getters.bid.principal?.director?.document_type
      || DocumentTypeEnum.PASSPORT.getId();
    if (documentType === DocumentTypeEnum.PASSPORT.getId()) {
      rules['length'] = 6;
    }
    return rules;
  }

  signerDocumentSeriesRule() {
    const rules = {required: true};
    const documentType = this.store.getters.bid.principal?.signer?.document_type
      || DocumentTypeEnum.PASSPORT.getId();
    if (documentType === DocumentTypeEnum.PASSPORT.getId()) {
      rules['length'] = 4;
    }
    return rules;
  }

  signerDocumentNumberRule() {
    const rules = {required: true};
    const documentType = this.store.getters.bid.principal?.signer?.document_type
      || DocumentTypeEnum.PASSPORT.getId();
    if (documentType === DocumentTypeEnum.PASSPORT.getId()) {
      rules['length'] = 6;
    }
    return rules;
  }

  beneficiaryDocumentSeriesRule(index) {
    const rules = {required: true};
    const documentType = this.store.getters.bid.principal?.beneficiaries?.[index]?.document_type
      || DocumentTypeEnum.PASSPORT.getId();
    if (documentType === DocumentTypeEnum.PASSPORT.getId()) {
      rules['length'] = 4;
    }
    return rules;
  }

  beneficiaryDocumentNumberRule(index) {
    const rules = {required: true};
    const documentType = this.store.getters.bid.principal?.beneficiaries?.[index]?.document_type
      || DocumentTypeEnum.PASSPORT.getId();
    if (documentType === DocumentTypeEnum.PASSPORT.getId()) {
      rules['length'] = 6;
    }
    return rules;
  }

}

export default RulesService;
