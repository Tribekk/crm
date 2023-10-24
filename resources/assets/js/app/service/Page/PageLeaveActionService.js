import ApiBidService from "@/js/api/Bid/BidService";
import {BidProcessingStatusEnum} from "@/js/api/Enums/EnumList";

/**
 * Действия, совершаемые при покидании указанной страницы
 */
class PageLeaveActionService {

  /**
   * Глобальный vuex storage
   */
  store;

  constructor(store) {
    this.store = store;
  }

  /**
   * @param {string} targetPageName
   * @param {string} sourcePageName
   *
   * @returns {Promise<void|*>|Promise<void>}
   */
  apply(targetPageName, sourcePageName) {
    if (sourcePageName === 'client-bid-new-documents' && targetPageName === 'client-bid-new-signing') {
      return this.applyDocumentsPageAction();
    }
    return Promise.resolve();
  }

  async applyDocumentsPageAction() {
    const bid = this.getBid();

    const allowedStatuses = [
      BidProcessingStatusEnum.FILLING,
      BidProcessingStatusEnum.REFILLING,
    ];

    if (!BidProcessingStatusEnum.from(bid.processing_status).in(...allowedStatuses)) {
      return Promise.resolve();
    }

    return ApiBidService.hitTheRoad(bid.id, this.getBankSlugs())
      .then(({processingStatus, attachedBankSlugs}) => {
        this.store.commit('bid/setBidProcessingStatus', processingStatus);
        this.store.commit('bid/setAttachedBankSlugs', attachedBankSlugs);
      })
  }

  /**
   * @returns {object}
   */
  getBid() {
    return this.store.getters['bid/bid'];
  }

  /**
   * Массив банков, которые выбраны для подачи в банк
   *
   * @returns {array}
   */
  getBankSlugs() {
    return this.getBid().selected_banks;
  }

}

export default PageLeaveActionService;
