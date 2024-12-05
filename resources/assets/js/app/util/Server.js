import axios from "axios";
import qs from 'qs';

/**
 * Класс для работы с запросами к серверу.
 */
export default class Server {

  static axios;

  static Init() {

    this.axios = axios.create();

    this.axios.defaults.withCredentials = true;
    this.axios.defaults.baseURL = `/api`;
  }

  static post(url, data) {
    return this.axios.post(url, data);
  }

  static get(url, config) {
    return this.axios.get(url, config);
  }

  static getSerializer(url, params) {
    this.axios.defaults.paramsSerializer = params => {
      return qs.stringify(params);
    };

    return this.axios.get(url, {params: params});
  }

  static patch(url, data, config) {
    return this.axios.patch(url, data, config);
  }

  static put(url, data) {
    return this.axios.put(url, data);
  }

  static delete(url, config) {
    return this.axios.delete(url, config);
  }

  static all(values) {
    return this.axios.all(values);
  }

  /**
   * Выполняет отправку файлов на сервер
   * @param {string} url - Адрес на который посылается запрос.
   * @param {object} file - Файл для отправки.
   * @param {number} fileIndex Индекс файла для отображения статуса загрузки.
   * @param onUploadProgressCallback - Функция обработки стадии загрузки файлов на сервер.
   */
  static uploadFile(url, file, fileIndex, onUploadProgressCallback) {
    this.axios.defaults.headers.common["Content-Type"] = "multipart/form-data";
    this.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

    const requestConfig = {
      onUploadProgress: function (progressEvent) {
        let percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total);
        onUploadProgressCallback(percentCompleted, fileIndex);
        return percentCompleted;
      }
    };
    return this.axios.post(url, file, requestConfig);
  }

  static download(url, filename = null) {
    this.axios.get(url, {responseType: 'blob'})
      .then(response => {
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        const name = filename !== null ? filename : response.headers["content-disposition"].split("filename=")[1]
        link.setAttribute('download', name);
        document.body.appendChild(link);
        link.click();
      });
  }

  static downloadUrl(endpoint, params) {
    if (!params) return endpoint;
    endpoint = !/^\//.test(endpoint) ? `/${endpoint}` : endpoint
    return `${endpoint}?` + qs.stringify(params);
  }
}
