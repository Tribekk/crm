import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiAnketaSchemaService {

  static async getQuestionnaireFields(bidId) {

    return await Server.get(`/bids/${bidId}/schema/questionnaire-fields`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async getBalancesFields(bidId) {
    return await Server.get(`/bids/${bidId}/schema/balances-fields`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

}
