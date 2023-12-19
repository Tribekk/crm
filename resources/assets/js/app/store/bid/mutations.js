import {vueSetPath} from "@app/util/vue-helper";
import Vue from 'vue';
import _ from 'lodash';

export default {

  fillBid(state, payload) {
    state.bid = { ...payload };
  },

  fillOriginalBid(state, payload) {
    state.originalBid = payload;
  },

  fillCommission(state, payload) {
    state.commission = payload;
  },

  fillWallet(state, payload) {
    state.wallet = payload;
  },

  setBidStatus(state, status) {
    state.bid.status = status;
  },

  setBidChatMessages(state, chatMessages) {
    state.bid.chatMessages = chatMessages;
  },

  bidVerificationPassed(state) {
    state.bid.extended.verification_passed = true;
  },

  setBidProcessingStatus(state, processingStatus) {
    state.bid.processing_status = processingStatus;
  },

  setAttachedBankSlugs(state, list) {
    state.bid.attachedBankSlugs = list;
  },

  fillQuestionnairePackage(state, payload) {
    state.packages.questionnaire = payload;
  },

  fillQuestionnaireRemainingList(state, payload) {
    state.packages.questionnaireRemainingList = payload;
  },

  fillAdditionalQuestionnairePackage(state, payload) {
    state.packages.additionalQuestionnaire = payload;
  },

  fillDynamicAdditionalQuestionnairePackage(state, payload) {
    state.packages.dynamicAdditionalQuestionnaire = payload;
  },

  fillOfferPackage(state, payload) {
    state.packages.offer = payload;
  },

  fillIssuePackage(state, payload) {
    state.packages.issue = payload;
  },

  fillDeliveryTypes(state, list) {
    state.deliveryTypes = list;
  },

  fillDeliveryInfo(state, payload) {
    // Преобразуем в формат объекта, данные подставляются в компонент yo-da-data
    payload.address = {str: payload.address};
    state.delivery = payload;
  },

  fillDiscussion(state, payload) {
    state.discussion = payload;
  },

  fillDiscussionSigningInfo(state, payload) {
    state.discussionSignInfo = payload;
  },

  fillValueByPath(state, {path, value}) {
    vueSetPath(state, path, value);
  },

  /**
   * @param {object} state
   * @param {FieldList} fieldList
   *
   * TODO: rename to setQuestionnaireFieldList
   */
  setFieldList(state, fieldList) {
    state.fieldList = fieldList;
  },

  /**
   * @param state
   * @param fieldList
   */
  setBalancesFieldList(state, fieldList) {
    state.balancesFieldList = fieldList;
  },

  /**
   *
   * @param state
   * @param quarters
   */
  setQuarters(state, quarters) {
    state.quarters = quarters;
  },

  fillValidationErrors(state, errors) {
    state.validationErrors = errors;
  },

  fillBackendValidationErrors(state, errors) {
    state.backendValidationErrors = errors;
  },

  fillScoringErrors(state, errors) {
    state.bid.scoringErrors = errors;
  },

  resetBackendValidationErrors(state) {
    state.backendValidationErrors = {};
  },

  /**
   * @param state
   * @param {string} sectionName e.g. beneficiaries
   * @param {string} fieldName e.g. bid.principal.beneficiaries.159.document_date
   */
  resetBackendValidationErrorFor(state, {sectionName, fieldName}) {
    if (state.backendValidationErrors?.[sectionName]?.[fieldName] !== undefined) {
      delete state.backendValidationErrors[sectionName][fieldName];
      if (_.isEmpty(state.backendValidationErrors[sectionName])) {
        delete state.backendValidationErrors[sectionName];
      }
    }
  },

  resetValidationErrors(state) {
    state.validationErrors = {};
  },

  fillSectionsStates(state, payload) {
    const result = {};
    for (const section of payload) {
      result[section.name] = section;
    }
    state.sectionsStates = result;
  },

  toggleEditableMode(state, payload) {
    state.isEditable = payload;
  },

  fillIntegrationSettings(state, payload) {
    state.integrationSettings = payload;
  },

  fillContractRegionCode(state, payload) {
    state.bid.extended.contract_region_code = payload
  },

  bankConfig(state, payload) {
    state.bankConfig = payload;
  },

  /**
   * Скрыть заполненные поля анкеты
   */
  hideFilledFields(state, payload) {
    state.filledFieldsHidden = payload;
  },

  addRenderedField(state, {section, value, index}) {
    if (state.renderedQuestionnaireFields[section] === undefined) {
      Vue.set(state.renderedQuestionnaireFields, section, []);
    }

    if (index !== undefined) {
      if (state.renderedQuestionnaireFields[section][index] === undefined) {
        state.renderedQuestionnaireFields[section][index] = [] ;
      }
      state.renderedQuestionnaireFields[section][index].push(value);
    } else {
      state.renderedQuestionnaireFields[section].push(value);
    }
  },

  setFillingProgress(state, payload) {
    state.fillingProgress = payload;
  },

}
