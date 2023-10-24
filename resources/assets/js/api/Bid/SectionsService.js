import Server from '@app/util/ServerV2';

Server.Init();

class ApiSectionsService {
  static getStatesList(bidId) {
    return Server.get('/bids/' + bidId + '/sections/states-list')
      .then(response => {
        return Promise.resolve(response.data.data.list);
      });
  }
}

export default ApiSectionsService;
