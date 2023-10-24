import Server from '@app/util/Server';

Server.Init();

export default class ApiPartnerService {
    static async get(data) {
        return await Server.getSerializer('/partner', data).then((response) => {
            return Promise.resolve(response.data.data);
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }
}
