import Server from '@app/util/Server';

Server.Init();

export default class ApiPurchaseService {
    static async getPurchase(purchase) {
        return await Server.get('/purchase/load?purchase=' + purchase)
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch(() => {
                return null;
            })
    }
}
