import _ from 'lodash';
import {validate} from 'vee-validate';

class ValidationService {

  /** @property {object} bid */
  bid;

  /** @property {object} fieldList  */
  fieldList;

  /** @property {object} balancesFieldList  */
  balancesFieldList;

  /** @property {object} balanceQuarters  */
  balanceQuarters;

   /** @property {Array} balanceQuarters  */
  questionnaireDocuments;

  /** @property {function} commit Метод глобального vuex storage */
  commit;

  constructor({getters, commit}) {
    this.bid = getters['bid/bid'];
    this.fieldList = getters['bid/fieldList'];
    this.balancesFieldList = getters['bid/balancesFieldList'];
    this.balanceQuarters = getters['bid/quarters'];
    this.questionnaireDocuments = getters['bid/packages'].questionnaire;
    this.commit = commit;
  }

  /**
   * Провести валидацию по всем полям анкеты, и подготовить массив ошибок для отправки в валидатор
   * Балансы и документы сюда не входят
   *
   * @param {array|null} bankList - Набор slug банков, по которым требуется валидация.
   *                                Если передан null - валидация будет произведена по всем доступным полям
   *
   * @param {String|null} page - страница, которую требуется валидировать. Возможные значения: client-bid-new-balances, client-bid-new (из router.js)
   *                                          если передан null валидация будет произведена по всем разделам
   *
   * @returns {Object}
   */
  async validate(bankList = null, page = null) {

    const errors = {};

    const stack = {
      ...this.fieldList.fields,
      ...this.balancesFieldList.fields,
      ...{anketa_documents: this.questionnaireDocuments}
    };

    const fillingProgress = {};

    const incrementFieldsCounter = (bankSlug, type) => {
      if (!fillingProgress[bankSlug]) {
        fillingProgress[bankSlug] = {
          totalFieldsAmount: 0,
          successFieldsAmount: 0,
          totalDocumentsAmount: 0,
          failedDocumentsAmount: 0,
        };
      }
      fillingProgress[bankSlug][type]++;
    };

    // Определяем, по каким банкам не требуется добавлять ошибки валидации в общий пул
    const shouldAddFieldToPull = (field, uid = null) => {
      if (bankList === null) {
        return true;
      }
      const bankSlugs = this.#getBankSlugsForField(field, uid) ;
      return _.intersection(bankList, bankSlugs).length !== 0;
    };

    const addErrorsToPull = (section, inputName, list) => {
      if (!errors[section]) {
        errors[section] = {};
      }
      errors[section][inputName] = list;
    }

    for (const section in stack) {

      if (page !== null) {
        if (!this.isSectionOnPage(section, page)) {
          continue;
        }
      }

      const fields = stack[section];

      for (const fieldName in fields) {
        const field = fields[fieldName];

        if (field.isIncluded !== undefined && !field.isIncluded()) {
          continue;
        }

        if (section === 'anketa_documents') {
          if (field.canBeUploaded) {
            if (!field.uploaded) {
              if (shouldAddFieldToPull(field)) {
                _.set(errors, `${section}.${field.name}`, ['Необходимо загрузить файл']);
              }
              for(const bankSlug of field.bankSlugs) {
                incrementFieldsCounter(bankSlug, 'failedDocumentsAmount');
              }
            }
            for(const bankSlug of field.bankSlugs) {
              incrementFieldsCounter(bankSlug, 'totalDocumentsAmount');
            }
          }
          continue;
        }

        if (field.model.includes('*')) {
          // Получаем путь до коллекции
          // Например из bid.principal.beneficiaries.*.last_name трансформируем в bid.principal.beneficiaries
          const modelsKey = field.model.split('*')[0].slice(0, -1);

          let models = {};
          if (field.section === 'balances') {
            const rawModels = _.get(this, modelsKey);
            for (const quarter in this.balanceQuarters) {
              const quarterBankList = this.balanceQuarters[quarter].bankSlugs;
              if (bankList !== null && _.intersection(quarterBankList, bankList).length === 0) {
                continue;
              }
              models[quarter] = rawModels[quarter] || {};
            }
          } else {
            models = _.get(this, modelsKey);
          }

          if (section !== 'balances' && _.isEmpty(models) && field.isIncluded() && !field.isForceIncluded()) {
            // errors[section] = {sectionScopeErrors: ['Раздел не заполнен']};
          }

          for (const index in models) {
            const model = models[index];

            if (field.isHidden(index)) {
              continue;
            }

            // Путь до модели данных в массиве элементов
            const modelKey = field.model.replace('*', index);
            const uid = field.isInputNameById ? model.id : index;
            const inputName = field.model.replace('*', uid);
            let value = _.get(this, modelKey);
            // TODO: YF-401. Хак. Если значение value null или undefined, то валидация почему то не вызывается
            if (field.section === 'balances' && _.isNil(value)) {
              value = 0;
            }

            const rulesKey = section === 'balances' ? uid: index;
            const rules = this.prepareRules(field, rulesKey);
            if (Object.values(rules).length) {
              const bankSlugs = this.#getBankSlugsForField(field, uid);
              const result = await validate(value, rules)
              let shouldAddError = !result.valid;
              if (bankList !== null && _.intersection(bankList, bankSlugs).length === 0) {
                shouldAddError = false;
              }
              if (shouldAddError) {
                if (shouldAddFieldToPull(field, uid)) {
                  addErrorsToPull(section, inputName, result.errors);
                }
              }
              if (result.valid) {
                for (const bankSlug of bankSlugs) {
                  incrementFieldsCounter(bankSlug, 'successFieldsAmount');
                }
              }
              for(const bankSlug of bankSlugs) {
                incrementFieldsCounter(bankSlug, 'totalFieldsAmount');
              }
            }
          }

        } else {
          const modelKey = field.model;
          const value = _.get(this, modelKey);

          if (field.isHidden()) {
            continue;
          }

          const rules = this.prepareRules(field);
          if (Object.values(rules).length) {
            const bankSlugs = this.#getBankSlugsForField(field);
            const result = await validate(value, this.prepareRules(field))
            let shouldAddError = !result.valid;
            if (bankList !== null && _.intersection(bankList, bankSlugs).length === 0) {
              shouldAddError = false;
            }
            if (shouldAddError) {
              if (shouldAddFieldToPull(field)) {
                addErrorsToPull(section, modelKey, result.errors);
              }
            }
            if (result.valid) {
              for (const bankSlug of bankSlugs) {
                incrementFieldsCounter(bankSlug, 'successFieldsAmount');
              }
            }
            for(const bankSlug of bankSlugs) {
              incrementFieldsCounter(bankSlug, 'totalFieldsAmount');
            }
          }
        }
      }
    }

    this.commit('bid/setFillingProgress', fillingProgress);

    return errors;
  }

  /**
   * @param {object} field
   * @param {string|number|null} uid
   */
  #getBankSlugsForField(field, uid = null) {
    if (field.section === 'balances' && uid) {
      return this.balanceQuarters?.[uid]?.bankSlugs || field.getBankSlugs();
    }
    if (typeof field.bankSlugs === 'function') {
      return field.bankSlugs(uid);
    }
    return field.bankSlugs || [];
  }

  /**
   * @param {String} section
   * @param {String} page
   */
  isSectionOnPage(section, page) {
    if (page === 'client-bid-new-balances') {
      return section === 'balances';
    }
    if (page === 'client-bid-new-documents') {
      return section === 'anketa_documents';
    }
    if (page === 'client-bid-new') {
      return section !== 'balances' && section !== 'anketa_documents';
    }
    return false;
  }

  /**
   * Подготовка правил валидации
   *
   * Например при валидации данных на странице документов у нас нет доступа к полям балансов, потому что они рендерятся на другой странице
   * Здесь поля, которые указаны в правилах валидации как целевые (cross field validation), через знак '@', заменяются на значения из store,
   * дабы их можно было отвалидировать
   *
   * @param {object} field
   * @param {string|number} uid
   *
   * @returns {object}
   */
  prepareRules(field, uid = null) {
    const result = {};
    const rules = field.getRules(uid);

    for (const ruleName in rules) {
      const rule = rules[ruleName];
      if (_.isObject(rule)) {
        for (const ruleKey in rule) {
          const ruleValue = rule[ruleKey];
          if (new RegExp('^@').test(ruleValue)) {
            const path = ruleValue.replace(/^@app/, '');
            rule[ruleKey] = _.get(this, path);
          }
        }
      }
      result[ruleName] = rule;
    }
    return rules;
  }

  /**
   * Распределяем ошибки валидации с бэка по разделам фронта
   *
   * @param errorsList
   * @returns {Promise<void>}
   */
  prepareErrorsFromBidCheckResult(errorsList) {

    return new Promise(resolve => {

      const result = {};

      // Определили ли, до какого поля(Field) будем скроллить после редиректа
      let focusFieldDefined = false;

      for (const errorFieldPath in errorsList) {
        const errors = errorsList[errorFieldPath];

        if (errorFieldPath.includes('anketa_documents.')) {

          if (result.anketa_documents === undefined) {
            result.anketa_documents = {}
          }

          // Наименование документа - последний элемент в пути
          // Например: anketa_documents.doc_client_buh_report
          const documentName = errorFieldPath.split('.').pop();

          result.anketa_documents[documentName] = errors;

        } else if (errorFieldPath.includes('principal.balances')) {
          // Наименование поля - последний элемент в пути
          // Например: bid.principal.balances.2021_4.code_1600'
          const fieldName = errorFieldPath.split('.').pop();

          if (fieldName === null) {
            console.warn('Не удалось определить квартал из поля: ' + errorFieldPath);
            continue;
          }

          const field = this.balancesFieldList.fields.balances[fieldName];

          if (!focusFieldDefined) {
            field.setScrollIntoView(true);
            focusFieldDefined = true;
          }

          if (result.balances === undefined) {
            result.balances = {};
          }

          // Путь до модели совпадает с наименованием поля с ошибками
          result.balances[errorFieldPath] = errors;
        } else {
          for (const section in this.fieldList.fields) {
            const fields = this.fieldList.fields[section];

            for (const fieldName in fields) {
              const field = fields[fieldName];

              if (!focusFieldDefined) {
                field.setScrollIntoView(true);
                focusFieldDefined = true;
              }

              if (field.model.includes('*')) {
                // Получаем id модели
                const id = errorFieldPath.match(/\d+/)?.[0] || null;

                if (!id) {
                  continue;
                }
                if (field.model.replace('*', id) === errorFieldPath) {
                  if (!result[section]) {
                    result[section] = {};
                  }
                  result[section][errorFieldPath] = errors;
                }
              } else {
                if (field.model === errorFieldPath) {
                  if (!result[section]) {
                    result[section] = {};
                  }
                  result[section][errorFieldPath] = errors;
                }
              }
            }
          }
        }

      }

      return resolve(result);
    });
  }

  /**
   * Совместить 2 списка ошибок валидации
   *
   * @param {object} list1
   * @param {object} list2
   * @returns {object}
   */
  mergeValidationErrors(list1, list2) {
    for (const section in list2) {
      if (!list1[section]) {
        list1[section] = {};
      }
      list1[section] = {...list1[section], ...(list2[section] || {})};
    }
    return list1;
  }

  /**
   *
   * Определить первую страницу анкеты, на которой есть ошибки валидации
   *
   * @param {Object} errors
   *
   * @returns {string|null}
   */
  getFirstPageWithErrors(errors) {
    const pages = [];

    const errorSections = Object.keys(errors);

    if (errors.anketa_documents !== undefined) {
      pages.push('client-bid-new-documents');
      errorSections.splice(errorSections.indexOf('anketa_documents'), 1);
    }
    if (errors.balances !== undefined) {
      pages.push('client-bid-new-balances');
      errorSections.splice(errorSections.indexOf('balances'), 1);
    }

    if (errorSections.length > 0) {
      pages.push('client-bid-new');
    }

    if (pages.length === 0) {
      return null;
    }

    return pages.pop();
  }

}

export default ValidationService;
