import Server from '@app/util/Server';

Server.Init();


export default class ApiAgentReferralService {

  /**
   * @param {int} agentId
   * @param {Blob} file
   * @param {string} theme
   * @returns {Promise<unknown>}
   */
  static async uploadLogo(agentId, file, theme) {
    const form = new FormData();
    form.set('file', file);
    form.set('theme', theme);

    return await Server.post(`/personal-domain/agent/${agentId}/logo`, form)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * @param {int} agentId
   * @param {Blob} file
   * @param {string} theme
   * @returns {Promise<unknown>}
   */
  static async uploadFavicon(agentId, file, theme) {
    const form = new FormData();
    form.set('file', file);
    form.set('theme', theme);

    return await Server.post(`/personal-domain/agent/${agentId}/favicon`, form)
      .then(response => {
        return Promise.resolve(response.data.data);
      });
  }

  /**
   * @param {int} agentId
   * @param {object} info
   * @returns {Promise<unknown>}
   */
  static async updateDomainInfo(agentId, {url, title}) {
    return await Server.post(`/personal-domain/agent/${agentId}/info`, {url, title})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async saveMailConfig(agentId, config) {
    return await Server.post(`/personal-domain/agent/${agentId}/mail-config`, config)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

  static async updateTheme(agentId, {theme}) {
    return await Server.post(`/personal-domain/agent/${agentId}/theme`, {theme})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
  }

  /**
   * @param {int} agentId
   * @returns {Promise<unknown>}
   */
  static async getPersonalDomainData(agentId) {
    return await Server.get(`/personal-domain/agent/${agentId}`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * @param {int} agentId
   * @returns {Promise<unknown>}
   */
  static async passDomainToReview(agentId) {
    return await Server.post(`/personal-domain/agent/${agentId}/review`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * @param agentId
   * @param status
   * @returns {Promise<unknown>}
   */
  static async changeDomainStatus(agentId, status) {
    return await Server.post(`/personal-domain/agent/${agentId}/status`, {status})
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  static async saveAgentDomainContactInfo(agentId, contactInfo) {
    return await Server.post(`/personal-domain/agent/${agentId}/contact-info`, contactInfo)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }

  /**
   * @param {int} agentId
   * @returns {Promise<unknown>}
   */
  static async getReferralLinkHash(agentId) {
    return await Server.get(`/referral/agent/${agentId}/link-hash`)
      .then(response => {
        return Promise.resolve(response.data.data);
      })
      .catch((error) => {
        return Promise.reject(error.response ?? null);
      })
  }



  /**
   * @param {int} agentId
   * @param {string} theme
   * @param {int} timeStamp
   *
   * @returns {string}
   */
  static agentLogoSrc(agentId, theme, timeStamp) {
    return Server.downloadUrl(`personal-domain/agent/${agentId}/logo?theme=${theme}&t=${timeStamp}`);
  }

  static agentFaviconSrc(agentId, timeStamp) {
    return Server.downloadUrl(`personal-domain/agent/${agentId}/favicon?t=${timeStamp}`);
  }

}
