import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiWalletService {

  static getWallet(bidId) {
    return Server.get('/bids/' + bidId + '/commission/wallet')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static spendYoCoins(bidId, sum) {
    return Server.post('/bids/' + bidId + '/commission/spend-yo-coins', {sum})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static refundYoCoins(bidId, sum) {
    return Server.post('/bids/' + bidId + '/commission/refund-yo-coins', {sum})
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

}
