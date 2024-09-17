import Server from '@app/util/Server';

Server.Init();

export default class FileCloudService {
  static async getList(departmentId, userId, companyId) {
    let url = 'v1/cloud/company-based';
    if (departmentId) {
      url += `/${departmentId}`;
      if (userId) {
        url += `/${userId}`;
        if (companyId) {
          url += `/${companyId}`;
        }
      }
    }
    return await Server.get(url).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  static async createCompanyFolder(departmentId, userId, companyId) {
    return await Server.post(`v1/cloud/company-based/${departmentId}/${userId}/${companyId}`, {
      company: companyId
    }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

}
