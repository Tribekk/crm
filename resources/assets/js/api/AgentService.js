import Server from '@app/util/Server';

Server.Init();

export default class ApiAgentService {

    static async getAuthAgent() {
        return await Server.get('/auth/agent')
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async updateAuth(data) {
        return await Server.post('/auth/agent/update', data)
            .then((response) => {
                return response.status === 200
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async create( data) {
        return await Server.post(`/agents/`, data)
            .then((response) => {
                return Promise.resolve(response.data.data);
            }).catch((error) => {
                return Promise.reject(error.response ?? null);
            });
    }

    static async update(id, data) {
        return await Server.post(`/agents/${ id }`, data).then((response) => {
            return response.status === 200
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }

    static async delete(id) {
        return await Server.delete(`/agents/${ id }`).then((response) => {
            return Promise.resolve(response.status === 200);
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }

    static async getList(data) {
        return await Server.getSerializer('/agents', data).then((response) => {
            return Promise.resolve(response.data.data);
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }

    static async getUpcomingBirthdays(params) {
        return await Server.getSerializer('/agents/upcoming-birthdays', params).then((response) => {
            return Promise.resolve(response.data.data);
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }

    static async groupByStatus() {
        return await Server.get('/agents/group-by-status')
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async getStatistics(data) {
        return await Server.post('/agents/statistics', data)
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch(error => {
                return Promise.reject(error);
            })
    }

    static async getAgent(id) {
        return await Server.get('/agents/' + id)
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async getAgentRate(id) {
        return await Server.get(`/agents/${ id }/rate`)
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async getAgentTags(id) {
        return await Server.get(`/agents/${ id }/tags`)
            .then((response) => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async setAgentRate(id, data) {
        return await Server.post(`/agents/${ id }/rate`, data)
            .then(response => {
                return response.status === 200;
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async deleteAgentRatesForBank(id, data) {
        return await Server.delete(`/agents/${ id }/rate`, {data: data})
            .then(response => {
                return response.status === 200;
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async updateAgentStatus(id, status) {
        return await Server.post(`/agents/${ id }/status`, {
            status: status
        }).then(response => {
            return response.status === 200;
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }

    static async updateAgentActivity(id, activity) {
        return await Server.post(`/agents/${ id }/activity`, {
            activity: activity
        }).then(response => {
            return response.status === 200;
        }).catch((error) => {
            return Promise.reject(error.response ?? null);
        });
    }

    static async toggleAgentBlocked(id) {
        return await Server.post('/agents/' + id + '/blocked')
            .then((response) => {
                return response.status === 200;
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async getAgentToken(id) {
        return await Server.get(`/agents/${ id }/auth/token`)
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async agentRewardByBid(id) {
        return await Server.get(`/bids/agent/reward?id=` + id)
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async searchAgentByName(string) {
        return await Server.get(`/agents/search/by-name?string=${ string }`)
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }

    static async toggleCheckEcpWhenActSigning(id) {
        return await Server.post('/agents/' + id + '/check-act-ecp')
            .then(response => {
                return Promise.resolve(response.data.data);
            })
            .catch((error) => {
                return Promise.reject(error.response ?? null);
            })
    }
}
