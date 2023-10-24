import Server from '@app/util/ServerV2';
import qs from 'qs';

Server.Init();

export default class ApiScoringService {

  /**
   * @param {number} bidId
   * @param {string[]} selectedBanks - если список пустой, то скоринг будет проведет только по банку заявки
   */
  static postscore(bidId, selectedBanks = []) {
    let query = '';
    if (selectedBanks.length > 0) {
      query = `?${qs.stringify({selectedBanks}, {arrayFormat: 'brackets'})}`;
    }
    return Server.get(`bids/${bidId}/postscore${query}`)
      .then(response => {
        const state = response?.data?.data;
        if (!state) {
          return Promise.reject();
        }
        return Promise.resolve(state);
      })
      .catch(error => {
        return Promise.reject(error);
      })
  }

}
