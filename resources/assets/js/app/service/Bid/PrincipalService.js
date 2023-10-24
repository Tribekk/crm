class PrincipalService {


  /**
   * @property {object} principal
   */
  principal;

  /**
   * @param {object} principal
   */
  constructor(principal) {
    this.principal = principal;
  }

  /**
   * @returns {boolean}
   */
  isIp() {
    return (this.principal.inn || '').length === 12;
  }

  /**
   * @returns {boolean}
   */
  isUl() {
    return (this.principal.inn || '').length === 10;
  }

}

export default PrincipalService;
