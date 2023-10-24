class AbstractService {

  /**
   * @param {object} store - bid namespace
   */
  store;

  /**
   * @param {object} bid - заявка со всеми relations
   */
  bid;

  /**
   * @param {object} originalBid - заявка с набором данных на момент получения данных от сервера
   */
  originalBid;

  /**
   * @param {object} misc - различные данные по заявке, которые инициализируются и хранят состояние только на фронте
   */
  misc
  
  /**
   * @param {object} store
   */
  constructor(store) {
    this.store = store;
    
    this.bid = this.store.getters.bid;
    this.misc = this.store.getters.misc;
    this.originalBid = this.store.getters.originalBid;
  }
}

export default AbstractService;
