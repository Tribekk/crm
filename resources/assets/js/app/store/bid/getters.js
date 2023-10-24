import _ from "lodash";
import {BidProcessingStatusEnum, BidStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  bid: state => state.bid,
  originalBid: state => state.originalBid,
  integrationSettings: state => state.integrationSettings,
  bankConfig: state => state.bankConfig,
  misc: state => state.misc,
  isEditable: (state, getters) => {
    const status = BidStatusEnum.from(state.bid.status);
    const processingStatus = BidProcessingStatusEnum.from(state.bid.processing_status);

    if (!status.in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
      return false;
    }

    if (getters.isMultiBankMasterBid) {
      return processingStatus.in(BidProcessingStatusEnum.FILLING);
    }
    if (!processingStatus.in(BidProcessingStatusEnum.FILLING, BidProcessingStatusEnum.REFILLING)) {
      return false;
    }
    if (status.equals(BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
      return state.isEditable;
    }
    if (getters.isMultiBankChildBid) {
      if (state.bid.is_detached_from_multi_bank) {
        return processingStatus.in(BidProcessingStatusEnum.FILLING, BidProcessingStatusEnum.REFILLING);
      }
      return processingStatus.in(BidProcessingStatusEnum.REFILLING);
    }
    return processingStatus.in(BidProcessingStatusEnum.REFILLING,  BidProcessingStatusEnum.FILLING);
  },
  canEditDocuments: (state, getters) => {
    return getters.isEditable;
  },
  fieldList: state => state.fieldList || {},
  isFieldListLoading: state => state.fieldList === null,
  balancesFieldList: state => state.balancesFieldList || {},
  renderedQuestionnaireFields: state => state.renderedQuestionnaireFields,
  isBalancesFieldListLoading: state => state.balancesFieldList === null,
  quarters: state => state.quarters,
  fieldByPath: state => (path) => _.get(state, path),
  packages: state => state.packages,
  commission: state => state.commission,
  wallet: state => state.wallet,
  delivery: state => state.delivery,
  deliveryTypes: state => state.deliveryTypes,
  discussion: state => state.discussion,
  discussionSignInfo: state => state.discussionSignInfo,
  validationErrors: state => state.validationErrors,
  hasValidationErrors: state => !_.isEmpty(state.validationErrors),
  hasValidationErrorsForPage: state => {
    return page => {
      const errorSections = Object.keys(state.validationErrors);

      if (page === 'client-bid-new-balances') {
        return errorSections.includes('balances');
      }

      if (page === 'client-bid-new-documents') {
        return errorSections.includes('anketa_documents');
      }

      return errorSections
        .filter(sectionName => sectionName !== 'balances' && sectionName !== 'anketa_documents').length > 0
    }
  },
  backendValidationErrors: state => state.backendValidationErrors,
  // Сумма долей акционеров (небезопасное сложение, лучше использовать shareholdersShareSumTimesHundred)
  shareholdersShareSum: state => {
    return Object.values(state.bid.principal.shareholders)
      .reduce((sum, shareholder) => sum + (parseFloat(shareholder?.share?.percentagePlain) || 0.0), 0.0);
  },
  // Сумма долей акционеров, где каждая доля помножена на 100 (дабы избежать проблем с плавающей точкой при сложении)
  shareholdersShareSumTimesHundred: state => {
    return Object.values(state.bid.principal.shareholders)
      .reduce((sum, shareholder) => sum + (parseFloat(shareholder?.share?.percentagePlain) || 0.0) * 100, 0.0);
  },
  // Сумма долей бенефициаров
  beneficiariesShareSum: state => {
    return Object.values(state.bid.principal.beneficiaries)
      .reduce((sum, beneficiary) => sum + (parseFloat(beneficiary.share) || 0.0), 0.0);
  },
  sectionsStates: state => state.sectionsStates,

  //  Скрывать заполненные поля анкеты
  filledFieldsHidden: state => state.filledFieldsHidden,

  // Является ли заявка мастер-заявкой в мультибанк группе
  isMultiBankMasterBid: state => state.bid.is_multi_bank_master_bid,

  // Является ли заявка дочерней, для какой-либо мастер заявки
  isMultiBankChildBid: state => state.bid.multi_bank_parent_id !== null,

  // С заявкой можно работать только через мастер заявку
  isAccessibleOnlyInMultiBankMasterBid: (state, getters) => {
    const status = BidStatusEnum.from(state.bid.status);

     if (getters.isMultiBankChildBid && status.in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
       return !state.bid.is_detached_from_multi_bank;
     }

     return false;
  },

  // Требуется ли делать запросы на бэк, для полученя статусов дочерних заявок мастер группы
  shouldCheckForPostScoreResults: state => {
    const statuses = [
      BidProcessingStatusEnum.REFILLING,
      BidProcessingStatusEnum.REJECTED,
      BidProcessingStatusEnum.READY_FOR_SIGN,
    ];
    return state.bid.attachedBankSlugs
      .filter(bid => state.bid.selected_banks.includes(bid.bankSlug))
      .some(bid => !BidProcessingStatusEnum.from(bid.processingStatus).in(...statuses))
  },

  /** Прогресс заполнения заявки по банкам */
  fillingProgress: state => state.fillingProgress,
}
