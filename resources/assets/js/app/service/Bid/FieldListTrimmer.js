import _ from 'lodash';

class FieldListTrimmer {
  /**
   * @param {object} fields
   */
  fields;

  constructor(fields) {
    this.fields = fields;
  }

  /**
   * @param {string} fieldPath
   * @returns {*}
   */
  included(fieldPath) {
    return this.getFieldData(fieldPath) !== undefined;
  }

  /**
   * @param {string} fieldPath
   */
  getFieldData(fieldPath) {
    // Если есть wildcard для массивов объектов
    if (fieldPath.includes('.*.')) {
      fieldPath = fieldPath.replace('.*.', '.');
    }
    return _.get(this.fields, fieldPath);
  }

}

export default FieldListTrimmer;
