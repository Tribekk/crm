class AbstractService {
    constructor(store) {
      this.store = store;
      this.bid = this.store.getters['bid/bid'];
    }
  }
  
  export default AbstractService;
  