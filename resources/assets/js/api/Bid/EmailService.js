import Server from '@app/util/ServerV2';

Server.Init();


export default class ApiEmailService {
  static async sendSigningLink(bidId, data) {
    return Server.post(`/bids/${bidId}/email/signing-link`, data);
  }
}
