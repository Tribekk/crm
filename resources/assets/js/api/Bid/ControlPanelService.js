import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiControlPanelService {

  static async changeStatus(bidId, {status, comment}) {
    return await Server.post(`/bids/${bidId}/control-panel/change/status`, {status, comment})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async changeContractType(bidId, {contract_type, comment}) {
    return await Server.post(`/bids/${bidId}/control-panel/change/contract-type`, {contract_type, comment})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async changeBidType(bidId, {bg_type, comment}) {
    return await Server.post(`/bids/${bidId}/control-panel/change/bid-type`, {bg_type, comment})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async changeBiddingLaw(bidId, {bidding_law, comment}) {
    return await Server.post(`/bids/${bidId}/control-panel/change/bidding-law`, {bidding_law, comment})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async changeMultiBidGroup(bidId, {multibid_group, comment}) {
    return await Server.post(`/bids/${bidId}/control-panel/change/multibid-group`, {multibid_group, comment})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async changeParentBidId(bidId, {multi_bank_parent_id, comment}) {
    return await Server.post(`/bids/${bidId}/control-panel/change/multi-bank-parent-id`, {multi_bank_parent_id, comment})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async clearCache(bidId) {
    return await Server.post(`/bids/${bidId}/control-panel/clear-cache`)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async clearCacheForGroup(bidId) {
    return await Server.post(`/bids/${bidId}/control-panel/clear-cache-for-group`)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async changeIntegrationData(bidId, data) {
    return await Server.post(`/bids/${bidId}/control-panel/change/integration`, data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async resetProcessingStatus(bidId) {
    return await Server.post(`/bids/${bidId}/control-panel/reset-processing-status`)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async getIntegrationData(bidId) {
    return await Server.get(`/bids/${bidId}/control-panel/change/integration`)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static async sendDocumentsPackagesToBank(bidId, packageList, bidList) {
    return await Server.post(`/bids/${bidId}/control-panel/documents/send-packages-to-bank`, {packageList, bidList})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

}
