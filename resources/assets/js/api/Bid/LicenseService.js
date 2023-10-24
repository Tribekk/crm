import Server from '@app/util/ServerV2';

Server.Init();

export default class ApiLicenseService {
  static async updateLicense(bid, license) {
    return await Server.post(`/bids/${bid.id}/licenses/${license.id}`, license);
  }
}
