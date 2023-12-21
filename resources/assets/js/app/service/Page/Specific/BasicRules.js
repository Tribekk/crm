export default class BasicRules {

  /**
   * глобальный vuex storage
   */
  store;

  constructor(store) {
    this.store = store;
  }

  getBid() {
    return this.store.getters['bid/bid'];
  }

  isMultiBankMasterBid() {
    return this.store.getters['bid/isMultiBankMasterBid'];
  }

}
