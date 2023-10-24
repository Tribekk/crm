import Server from '@app/util/Server';

Server.Init();

export default class WalletService {

    /**
     * Пополнение кошелька
     * @returns {Promise<unknown>}
     */
    static async refill(userId, data) {
        return await Server.post('/users/' + userId + '/wallet/refill', data).then((response) => {
            return Promise.resolve(response.data.data);
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }

    /**
     * Списание с кошелька
     * @returns {Promise<unknown>}
     */
    static async writeOff(userId, data) {
        return await Server.post('/users/' + userId + '/wallet/write-off', data).then((response) => {
            return Promise.resolve(response.data.data);
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }

    /**
     * Получение выписки по кошельку
     * @returns {Promise<unknown>}
     */
    static async getHistory(userId, filter) {
        return await Server.getSerializer('/users/' + userId + '/wallet/history', {filter})
            .then((response) => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    /**
     * Получить кошелёк текущего пользователя
     *
     * @returns {Promise<*>}
     */
    static async getWallet() {
        return await Server.get('/wallet/').then(response => {
            return response.data.data;
        });
    }

    /**
     * Получить кошелёк текущего пользователя
     *
     * @returns {Promise<*>}
     */
    static async getUserWallet(userId) {
        return await Server.getSerializer('/users/' + userId + '/wallet').then(response => {
            return response.data.data;
        });
    }

    static async getFrozenInfo(userId) {
        return await Server.getSerializer('/users/' + userId + '/wallet/frozen/info').then(response => {
            return response.data.data;
        });
    }
    static async getExpectednfo(userId) {
        return await Server.getSerializer('/users/' + userId + '/wallet/expected/info').then(response => {
            return response.data.data;
        });
    }

    /**
     * Потратить коины
     *
     * @param {int} walletId
     * @param {int} partnerId
     * @param {int} coinsAmount
     * @returns {Promise<*>}
     */
    static async spendCoins({walletId, partnerId, coinsAmount}) {
        return await Server.post(`/wallet/${walletId}/spend`, {partnerId, coinsAmount}).then(response => {
            return response.data.data;
        });
    }

}
