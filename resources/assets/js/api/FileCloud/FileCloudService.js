import Server from '@app/util/Server';

Server.Init();

export default class FileCloudService {
  /**
   * Получить содержимое директории - корневой, подразделения, пользователя или компании
   *
   * @param departmentId
   * @param userId
   * @param companyId
   * @param folder
   * @returns {Promise<*>}
   */
  static async getList(departmentId, userId, companyId, folder) {
    let url = 'v1/cloud/company-based';
    if (departmentId) {
      url += `/${departmentId}`;
      if (userId) {
        url += `/${userId}`;
        if (companyId) {
          url += `/${companyId}`;
        }
        if (folder) {
          url += `?folder=${folder}`;
        }
      }
    }
    return await Server.get(url).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Создать директорию компании в папке пользователя
   *
   * @param departmentId
   * @param userId
   * @param companyId
   * @returns {Promise<*>}
   */
  static async createCompanyFolder(departmentId, userId, companyId) {
    return await Server.post(`v1/cloud/company-based/${departmentId}/${userId}/${companyId}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Создать папку
   *
   * @param departmentId
   * @param userId
   * @param companyId
   * @param folder
   * @returns {Promise<*>}
   */
  static async createFolder(departmentId, userId, companyId, folder) {
    return await Server.post(`v1/cloud/company-based/${departmentId}/${userId}/${companyId}/folder?folder=${folder}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Загрузить файл
   *
   * @param departmentId
   * @param userId
   * @param companyId
   * @param folder
   * @param file
   * @returns {Promise<*>}
   */
  static async upload(departmentId, userId, companyId, folder, file) {
    const formData = new FormData();
    formData.set('file', file);
    return await Server.post(`v1/cloud/company-based/${departmentId}/${userId}/${companyId}/${file.name}?folder=${folder}`, formData).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Скачать файл
   *
   * @param departmentId
   * @param userId
   * @param companyId
   * @param folder
   * @param file
   * @returns {Promise<*>}
   */
  static async download(departmentId, userId, companyId, folder, file) {
    const url = `v1/cloud/company-based/${departmentId}/${userId}/${companyId}/${file.name}?folder=${folder}&t=${Date.now()}`;
    return Server.download(url, file.name);
  }

  /**
   * Удалить файл
   *
   * @param departmentId
   * @param userId
   * @param companyId
   * @param folder
   * @param file
   * @returns {Promise<*>}
   */
  static async delete(departmentId, userId, companyId, folder, file) {
    return await Server.delete(`v1/cloud/company-based/${departmentId}/${userId}/${companyId}/${file.name}?folder=${folder}`).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Переименовать файл
   *
   * @param departmentId
   * @param userId
   * @param companyId
   * @param folder
   * @param file
   * @param name
   * @returns {Promise<*>}
   */
  static async rename(departmentId, userId, companyId, folder, file, name) {
    return await Server.patch(`v1/cloud/company-based/${departmentId}/${userId}/${companyId}/${file.name}?folder=${folder}`, {name}).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Копировать файлы в свою директорию компании
   *
   * @returns {Promise<*>}
   * @param sourceFiles
   * @param targetDirectory
   */
  static async copyFiles(sourceFiles, targetDirectory) {
    return await Server.post(`v1/cloud/company-based/copy/files`, {
      sourceFiles, targetDirectory
    }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

  /**
   * Копировать директорию компании к себе
   *
   * @returns {Promise<*>}
   * @param sourceDirectory
   * @param targetDirectory
   */
  static async copyDirectory(sourceDirectory, targetDirectory) {
    return await Server.post(`v1/cloud/company-based/copy/directory`, {
      sourceDirectory, targetDirectory
    }).then(response => {
      return Promise.resolve(response.data.data);
    })
  }

}
