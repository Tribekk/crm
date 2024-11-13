import Server from '@app/util/Server';

Server.Init();

export default class FileCloudService {
  /**
   * Получить содержимое директории - корневой, подразделения, пользователя или компании
   *
   * @param sort
   * @param departmentId
   * @param userId
   * @param companyId
   * @param folder
   * @returns {Promise<*>}
   */
  static async getList(sort, departmentId, userId, companyId, folder) {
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
    return await Server.getSerializer(url, { folder, sortBy: sort.sortBy, direction: sort.direction }).then(response => {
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
    let url = `v1/cloud/company-based/${departmentId}/${userId}/${companyId}/folder`;
    if (folder) {
      url += `?folder=${folder}`
    }
    return await Server.post(url).then(response => {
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
    let url = `v1/cloud/company-based/${departmentId}/${userId}/${companyId}/${file.name}`;
    if (folder) {
      url += `?folder=${folder}`
    }
    return await Server.post(url, formData).then(response => {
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
    let url = `v1/cloud/company-based/${departmentId}/${userId}/${companyId}/${file.name}?t=${Date.now()}`;
    if (folder) {
      url += `&folder=${folder}`
    }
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
    let url = `v1/cloud/company-based/${departmentId}/${userId}/${companyId}/${file.name}`;
    if (folder) {
      url += `?folder=${folder}`
    }
    return await Server.delete(url).then(response => {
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
    let url = `v1/cloud/company-based/${departmentId}/${userId}/${companyId}/${file.name}`;
    if (folder) {
      url += `?folder=${folder}`
    }
    return await Server.patch(url, {name}).then(response => {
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
