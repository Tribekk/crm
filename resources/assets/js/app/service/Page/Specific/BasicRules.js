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

  canViewPage() {
    return true;
  }

  shouldDisplayPageLink() {
    return this.canViewPage();
  }

  isMultiBankMasterBid() {
    return this.store.getters['bid/isMultiBankMasterBid'];
  }

  isMultiBanChildBid() {
    return this.store.getters['bid/isMultiBankChildBid'];
  }

}
