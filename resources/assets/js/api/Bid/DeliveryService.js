import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiDeliveryService {

  static getDeliveryTypes(bidId) {
    return Server.get('/bids/' + bidId + '/delivery/types')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static getDeliveryInfo(bidId) {
    return Server.get('/bids/' + bidId + '/delivery')
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  static storeDeliveryInfo(bidId, data) {
    return Server.post('/bids/' + bidId + '/delivery', data)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

}
