import {AnketaDisplayTypeEnum} from "@/js/api/Enums/EnumList";

class BankService {

  constructor(store) {
    this.store = store;
  }

  /**
   * @param {string} bankSlug
   */
  getAnketaEntryPage(bankSlug) {
    if (this.store.getters.banksConfigs[bankSlug]?.anketaDisplayType === AnketaDisplayTypeEnum.YOFIN.id) {
      return 'client-bid-new';
    }
    return 'bid-view';
  }

  /**
   * @param {string} bankSlug
   * @param {int} bidId
   * @returns {string}
   */
  getAnketaEntryUrl(bankSlug, bidId) {
    const pageName = this.getAnketaEntryPage(bankSlug);
    if (pageName === 'client-bid-new') {
      return `/bids/new/${bidId}/questionnaire`;
    }
    return `/bids/${bidId}`;
  }
}

export default BankService;
