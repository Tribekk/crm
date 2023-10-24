import { isQuestionnaireFieldEmpty } from "@app/util/helper";
import _ from 'lodash';

class FillingCheckService {

  /**
   * @param object bidStore - vuex storate, bid namespace
   */
  constructor(bidStore) {
    this.bidStore = bidStore;
    // debugger // eslint-disable-line
    this.fields = this.bidStore.getters.fieldList.fields;
    this.bid = this.bidStore.getters.bid;
    this.renderedQuestionnaireFields = this.bidStore.getters.renderedQuestionnaireFields;
  }

  /**
   * Отображаются ли поля учредителя по указанному индексу
   *
   * @param {number} index
   *
   * @returns {boolean}
   */
  isPrincipalShareholderDisplayed(index) {
    return this._fieldsDisplayedByPath('shareholders.' + index);
  }

  /**
   * Отображаются ли поля бенефициара по указанному индексу
   *
   * @param {number} index
   *
   * @returns {boolean}
   */
  isPrincipalBeneficiaryDisplayed(index) {
    return this._fieldsDisplayedByPath('beneficiaries.' + index);
  }

  /**
   * Отображаются ли поля для заполнение ДУЛ бенефициара
   *
   * @param {number} index
   *
   * @returns {boolean}
   */
  isPrincipalBeneficiaryDocumenInfoDisplayed(index) {
    const fieldList = this._filterBySubSection('beneficiaries.' + index, 'document-info');
    return this._fieldsDisplayed(fieldList);
  }

  /**
   * Отображаются ли поля директора
   *
   * @returns {boolean}
   */
  isPrincipalDirectorDisplayed() {
    const fieldList = this._filterBySubSection('director', 'director');
    return this._fieldsDisplayed(fieldList);
  }

  /**
   * Отображаются ли поля для заполнения ДУЛ директора
   *
   * @returns {boolean}
   */
  isPrincipalDirectorDocumentInfoDisplayed() {
    const fieldList = this._filterBySubSubSection('director', 'document-info');
    return this._fieldsDisplayed(fieldList);
  }

  /**
   * Отображаются ли поля подписанта ЕИО
   *
   * @returns {boolean}
   */
  isPrincipalSignerDisplayed() {
    const fieldList = this._filterBySubSection('director', 'signer');
    return this._fieldsDisplayed(fieldList);
  }

  /**
   * Отображаются ли поля для заполнения ДУЛ подписанта ЕИО
   *
   * @returns {boolean}
   */
  isPrincipalSignerDocumentInfoDisplayed() {
    const fieldList = this._filterBySubSubSection('director', 'signer-document-info');
    return this._fieldsDisplayed(fieldList);
  }

  /**
   * Отображаются ли поля блока 'Расчетный счет' в Данных заявителя
   *
   * @returns {boolean}
   */
  isPrincipalBankAcoountInfoDisplayed() {
    const fieldList = this._filterBySubSection('principal', 'bankInfo');
    return this._fieldsDisplayed(fieldList);
  }

  /**
   * Отображаются ли поля блока 'Прочее' в Данных заявителя
   *
   * @returns {boolean}
   */
  isPrincipalOtherInfoBlockDisplayed() {
    const fieldList = this._filterBySubSection('principal', 'otherInfo');
    return this._fieldsDisplayed(fieldList);
  }

  /**
   * Фильтрация полей по subSection
   *
   * @param {string} fieldPath
   * @param {string} subSection
   *
   * @returns {Object[]} - массив vue полей Field.vue
   */
  _filterBySubSection(fieldPath, subSection) {
    const filter = renderedField => renderedField.field.getMisc()?.subSection === subSection;
    return (_.get(this.bidStore.getters.renderedQuestionnaireFields, fieldPath) || []).filter(filter);
  }

  /**
   * Фильтрация полей по Суб-суб секции
   *
   * @param {string} fieldPath
   * @param {string} subSubSection
   *
   * @returns {Object[]} - массив vue полей Field.vue
   */
  _filterBySubSubSection(fieldPath, subSubSection) {
    const filter = renderedField => renderedField.field.getMisc()?.subSubSection === subSubSection;
    return (_.get(this.bidStore.getters.renderedQuestionnaireFields, fieldPath) || []).filter(filter);
  }

  /**
   * @param Object|Array fieldList
   * @param int index
   *
   * @returns {boolean}
   */
  _isFieldListFilled(fieldList, index = null) {

    for (const fieldName in fieldList) {
      const field = fieldList[fieldName];

      if (!field.isIncluded() || field.isDisabled(index) || field.isHidden(index)) {
        continue;
      }

      const fieldPath = field.model.replace('*', index);
      const value = this.bidStore.getters.fieldByPath(fieldPath);

      if (isQuestionnaireFieldEmpty(value)) {
        return false;
      }
    }

    return true;
  }

  /**
   * @param {string} path
   *
   * @returns {boolean}
   */
  _fieldsDisplayedByPath(path) {

    const list = _.get(this.bidStore.getters.renderedQuestionnaireFields, path);

    if (list === undefined) {
      return false;
    }

    return this._fieldsDisplayed(list);
  }

  /**
   * @param {Object[]} collection - массив vue полей Field.vue
   *
   * @returns {boolean}
   */
  _fieldsDisplayed(collection) {
    return collection.some(item => item.show);
  }

}

export default FillingCheckService;
