/**
 * Базовый enum класс
 */
class Enum {

  id;
  title;
  shortTitle;
  hidden;

  /**
   * @param {number|string|null} id
   * @param {string} title
   * @param {string} shortTitle
   * @param hidden
   */
  constructor(id, title = null, shortTitle = null, hidden = false) {
    this.id = id;
    this.title = title;
    this.shortTitle = shortTitle;
    this.hidden = hidden;
  }

  /**
   * @param {any} value
   * @returns {*}
   */
  static from(value) {
    const result = this.search(value);
    if (result === undefined) {
      throw new Error(this.toString() + '. Неподдерживаемое значение: ' + value);
    }
    return result;
  }

  /**
   * @param {any} value
   * @returns {boolean}
   */
  static isValid(value) {
    return this.search(value) !== undefined;
  }

  /**
   * @param {any} value
   * @returns {any}
   */
  static search(value) {
    const list = Object.values(this);
    return list.find(item => item.id === value);
  }

  /**
   * Ключ - slug
   * Значение - id
   * @returns {Object}
   */
  static assoc() {
    const result = {};
    for (const key in this) {
      result[key] = this[key].id;
    }
    return result;
  }

  /**
   * Ключ - slug
   * Значение - {id, enum}
   *
   * @returns {Object}
   */
  static list() {
    const result = {};
    for (const key in this) {
      result[key] = this[key];
    }
    return result;
  }

  /**
   * Ключ - id
   * Значение - title
   *
   * @returns {Object}
   */
  static array() {
    const result = [];
    for (const key in this) {
      result.push({id: this[key].id, title: this[key].title})
    }
    return result;
  }

  static forSelect() {
    const result = [];
    for (const key in this) {
      if (this[key].hidden === true) continue
      result.push({value: this[key].id, label: this[key].title})
    }
    return result;
  }

  getId() {
    return this.id;
  }

  getTitle() {
    return this.title;
  }

  getShortTitle() {
    return this.shortTitle
  }

  isHidden() {
    return this.hidden
  }

  /**
   * @returns {string}
   */
  toString() {
    return this.title || '';
  }

  /**
   * @param {Enum} otherEnum
   * @returns {boolean}
   */
  equals(otherEnum) {
    return this.id === otherEnum.id;
  }

  /**
   * @param enumList
   * @returns {boolean}
   */
  in(...enumList) {
    /** @var Enum otherEnum */
    for (const otherEnum of enumList) {
      if (this.equals(otherEnum)) {
        return true;
      }
    }
    return false;
  }

  pair() {
    return {id: this.getId(), title: this.getTitle()}
  }

  shortPair() {
    return {id: this.getId(), title: this.getShortTitle()}
  }

}

export default Enum;
