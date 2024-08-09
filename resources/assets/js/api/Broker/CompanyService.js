import Server from '@app/util/Server';

Server.Init();

export default class BrokerCompanyService {
  static async list(filter, perPage, cursor) {
    return await Server.post('broker/companies', {
      filter,
      per_page: perPage,
      cursor
    }).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async feaList(filter, perPage, cursor) {
    return await Server.post('broker/fea-companies', {
      filter,
      per_page: perPage,
      cursor
    }).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async borderList(filter, perPage, cursor) {
    return await Server.post('broker/border-companies', {
      filter,
      per_page: perPage,
      cursor
    }).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async find(inn, ogrn) {
    return await Server.get(`broker/company/find/${inn}` + (ogrn ? `/${ogrn}` : '')).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async get(id) {
    return await Server.get(`broker/company/${id}`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async balance(id) {
    return await Server.get(`broker/company/${id}/balance`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static downloadBalanceDocument(id, year) {
    const endpoint = `broker/company/${id}/balance/document/${year}`;
    return Server.downloadUrl(endpoint);
  }

  static async tax(id) {
    return await Server.get(`broker/company/${id}/tax`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async taxArrears(id) {
    return await Server.get(`broker/company/${id}/tax-arrears`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async founders(id) {
    return await Server.get(`broker/company/${id}/founders`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async licenses(id) {
    return await Server.get(`broker/company/${id}/licenses`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async contacts(id) {
    return await Server.get(`broker/company/${id}/contacts`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async contracts(id) {
    return await Server.get(`broker/company/${id}/contracts`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async employee(id) {
    return await Server.get(`broker/company/${id}/employee`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async directors(id) {
    return await Server.get(`broker/company/${id}/directors`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async bankRegistry(id) {
    return await Server.get(`broker/company/${id}/bank-registry`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async mspSupports(id) {
    return await Server.get(`broker/company/${id}/msp-supports`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async rnp(id) {
    return await Server.get(`broker/company/${id}/rnp`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async cbrBlackList(id) {
    return await Server.get(`broker/company/${id}/cbr-black-list`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async legalCases(id) {
    return await Server.get(`broker/company/${id}/legal-cases`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async accountSuspensions(id) {
    return await Server.get(`broker/company/${id}/account-suspensions`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async federalMessages(id) {
    return await Server.get(`broker/company/${id}/federal-messages`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static downloadFederalMessageDocument(id, messageId, documentId) {
    const endpoint = `broker/company/${id}/federal-messages/${messageId}/document/${documentId}/download`;
    return Server.downloadUrl(endpoint);
  }

  static async events(id) {
    return await Server.get(`broker/company/${id}/events`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async getSellerInfo(id) {
    return await Server.get(`broker/company/${id}/seller`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async getScoring(id) {
    return await Server.get(`broker/company/${id}/scoring`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async getAgentCount(id) {
    return await Server.get(`broker/company/${id}/agent-count`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }

  static async sanction(id) {
    return await Server.get(`broker/company/${id}/sanction`).then((response) => {
      return Promise.resolve(response.data.data);
    }).catch((error) => {
      return Promise.reject(error.response.data.errors ?? 'Не удалось получить данные');
    })
  }
}
