import {BidProcessingStatusEnum, BidStatusEnum} from "@/js/api/Enums/EnumList";
import {BankSlugsEnum} from "@/js/api/Enums/BankSlugEnum";
import SigningPageRules from "@app/service/Page/Specific/SigningPageRules";

class PageService {

  /**
   * глобальный vuex storage
   */
  store;

  signingPageRules;

  constructor(store) {
    this.store = store;

    this.signingPageRules = new SigningPageRules(this.store);
  }

  isMultiBankMasterBid() {
    return this.store.getters['bid/isMultiBankMasterBid'];
  }

  /**
   * @param {object} to
   * @param {object} from
   * @returns {boolean}
   */
  shouldPersistAsync(to, from) {
    return ['client-bid-new', 'client-bid-new-balances'].includes(from.name);
  }
  isEditable() {
    return this.store.getters['bid/isEditable'];
  }

}

export default PageService;
