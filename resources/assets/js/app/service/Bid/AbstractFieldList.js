class AbstractFieldList {
  /**
   * @param {ConditionService} conditionService
   */
  conditionService;

  /**
   * @param {FieldListTrimmer} fieldListTrimmer
   */
  fieldListTrimmer;

  /**
   * @type {Object}
   */
  fields = {};

  /**
   * @param {ConditionService} conditionService
   * @param {FieldListTrimmer} fieldListTrimmer
   */
  constructor(conditionService, fieldListTrimmer) {
    this.conditionService = conditionService;
    this.fieldListTrimmer = fieldListTrimmer;
  }

  /**
   * Маркируем поля, которые не входят в список полей анкеты банка, чтобы они не участвовали в рендеринге
   *
   * @returns {AbstractFieldList}
   */
  applyTrimmer() {
    for (const relation in this.fields) {
      for (const fieldKeyName in this.fields[relation]) {
        const field = this.fields[relation][fieldKeyName];

        if (field.isForceIncluded()) {
          field.included = true;
          continue;
        }

        const fieldData = this.fieldListTrimmer.getFieldData(field.model);
        field.included = fieldData !== undefined;
        if (field.isIncluded()) {
          field.bankSlugs = fieldData.bankSlugs || [];
        }
      }
    }
    return this;
  }

}

export default AbstractFieldList;
