import {vueSetPath} from "@app/util/vue-helper";
import Vue from 'vue';
import _ from 'lodash';

export default {

  fillBid(state, payload) {
    state.bid = { ...payload };
  },

  fillDocuments(state, payload) {
    state.packages = { ...payload };
  },

  addDocument(state, payload) {
    state.packages[payload.package].push(payload.document);
  },

  updateDocument(state, payload) {
    const index = Object.values(state.packages[payload.package]).findIndex(item => item.name === payload.name);
    if (index === -1) {
      return;
    }
    state.packages[payload.package].splice(index, 1, payload.document);
  },

  removeDocument(state, payload) {
    const index = Object.values(state.packages[payload.package]).findIndex(item => item.name === payload.name);
    if (index === -1) {
      return;
    }
    state.packages[payload.package].splice(index, 1);
  },

  fillOffers(state, payload) {
    state.offers = payload;
  },

  updateOffer(state, payload) {
    const index = state.offers.findIndex(offer => offer.id === payload.id);
    state.offers.splice(index, 1, payload);
  },

  removeOffer(state, payload) {
    const index = state.offers.findIndex(offer => offer.id === payload.id);
    state.offers.splice(index, 1);
  },

  pushOffer(state, payload) {
    state.offers.push(payload);
  },

  fillOriginalBid(state, payload) {
    state.originalBid = payload;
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

  fillDeliveryInfo(state, payload) {
    // Преобразуем в формат объекта, данные подставляются в компонент yo-da-data
    payload.address = {str: payload.address};
    state.delivery = payload;
  },

  fillDiscussion(state, payload) {
    state.discussion = payload;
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
