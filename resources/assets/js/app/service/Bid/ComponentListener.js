import AbstractService from "@app/service/Bid/AbstractService";


class ComponentListener extends AbstractService {

  /**
   * Изменение БИК банка
   *
   * @returns {(function(*): void)|*}
   */
  listenEntityBankBik() {
    return (component) => {
      /**
       * @param {Object} payload
       * @param {string} payload.name - наименование банка
       * @param {string} payload.ks - кор. счет банка
       */
      const listener = (payload) => {
        this.bid.principal.bank_name = payload.name || null;
        this.bid.principal.bank_correspondent_account = payload.ks || null;
      }
      component.$on('update:bank', listener);
    }
  }

  /**
   * Изменение кода подразделения директора
   *
   * @returns {(function(*): void)|*}
   */
  listenDirectorDocumentCode() {
    /**
     * @param component - vue component
     */
    return (component) => {
      /**
       * @param {Object} payload
       * @param {string} payload.code - код подразделения
       * @param {string} payload.name - наименование подразделения
       */
      const listener = (payload) => {
        this.bid.principal.director.document_issued = payload.name || null;
      }
      //component.$on('update:fms', listener);
    }
  }

  /**
   * Изменение кода подразделения подписанта
   *
   * @returns {(function(*): void)|*}
   */
  listenSignerDocumentCode() {
    /**
     * @param component - vue component
     */
    return (component) => {
      /**
       * @param {Object} payload
       * @param {string} payload.code - код подразделения
       * @param {string} payload.name - наименование подразделения
       */
      const listener = (payload) => {
        this.bid.principal.signer.document_issued = payload.name || null;
      }
      //component.$on('update:fms', listener);
    }
  }

  /**
   * Изменение кода подразделения бенефициара
   *
   * @returns {(function(*): void)|*}
   */
  listenBeneficiaryDocumentCode(index) {
    /**
     * @param component - vue component
     */
    return (component) => {
      /**
       * @param {Object} payload
       * @param {string} payload.code - код подразделения
       * @param {string} payload.name - наименование подразделения
       */
      const listener = (payload) => {
        this.bid.principal.beneficiaries[index].document_issued = payload.name || null;
      }
      //component.$on('update:fms', listener);
    }
  }

}

export default ComponentListener;
